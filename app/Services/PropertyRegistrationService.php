<?php

namespace App\Services;

use App\Contracts\OTPInterface;
use App\Models\AuthorizedLoginRequest;
use App\Models\CurrentOwner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class PropertyRegistrationService
{
    public function eligibleOwner(string $cnic): CurrentOwner
    {
        $cnic = str_replace(['-', ' '], '', $cnic);
        if (!preg_match('/^\d{1,13}$/', $cnic)) {
            throw ValidationException::withMessages(['cnic' => 'Enter a numeric CNIC of up to 13 digits.']);
        }
        $owner = CurrentOwner::whereHas('property')->whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic])->orderBy('id')->first();
        if (!$owner) {
            throw ValidationException::withMessages(['cnic' => 'This CNIC was not found in the current owner records.']);
        }
        $existingRequest = AuthorizedLoginRequest::whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic])
            ->latest('id')->first();
        if ($existingRequest) {
            $message = match ($existingRequest->confirmation_status) {
                'Approved' => 'This CNIC is already registered. Please sign in.',
                'Pending' => 'Your registration request already exists and is awaiting front-desk approval.',
                'Rejected' => 'A registration request already exists for this CNIC and was rejected. Please contact the front desk.',
                default => 'A registration request already exists for this CNIC. Please contact the front desk.',
            };
            throw ValidationException::withMessages(['cnic' => $message]);
        }
        $user = User::whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$cnic])->first();
        if ($user && $user->roles->contains(fn ($role) => !in_array($role->name, ['user', 'one_w'], true))) {
            throw ValidationException::withMessages(['cnic' => 'This CNIC belongs to an existing staff account. Please sign in.']);
        }

        return $owner;
    }

    public function submit(Request $request): AuthorizedLoginRequest
    {
        $data = $request->validate([
            'cnic' => 'required|digits_between:1,13',
            'phone_no' => 'required|digits:11',
            'email' => 'nullable|email|max:255',
        ]);

        $data['email'] = filled($data['email'] ?? null) ? trim($data['email']) : null;

        return DB::transaction(function () use ($data, $request) {
            // Serialize registrations for this owner before checking for another pending request.
            CurrentOwner::whereHas('property')->whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$data['cnic']])
                ->orderBy('id')->lockForUpdate()->first();
            $owner = $this->eligibleOwner($data['cnic']);
            $conflict = $data['email'] !== null && User::where('email', $data['email'])
                ->whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') <> ?", [$data['cnic']])->exists();
            if ($conflict) {
                throw ValidationException::withMessages(['email' => 'This email is already registered with another account.']);
            }

            return AuthorizedLoginRequest::create([
                'cnic' => $data['cnic'],
                'phone_no' => $data['phone_no'],
                'email' => $data['email'],
                'user_name' => $owner->applicant_name ?: $data['cnic'],
                'request_datetime' => now(),
                'confirmation_status' => 'Pending',
                'registration_source' => 'otp_registration',
                'ip_address' => $request->ip(),
            ]);
        });
    }

    public function review(Request $request, int $id)
    {
        abort_unless($request->user()->hasAnyRole(['front-desk', 'QA', 'admin']), 403);
        $data = $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected',
            'remarks' => 'nullable|string|max:1000',
        ]);
        $password = DB::transaction(function () use ($id, $data) {
            $registration = AuthorizedLoginRequest::lockForUpdate()->findOrFail($id);
            if ($data['status'] === 'Approved' && $registration->confirmation_status === 'Approved') {
                $user = User::where('cnic', $registration->cnic)->first();
                return $user?->must_change_password && $registration->temporary_password
                    ? Crypt::decryptString($registration->temporary_password) : null;
            }
            $registration->update(['confirmation_status' => $data['status'], 'remarks' => $data['remarks'] ?? null]);
            if ($data['status'] !== 'Approved') {
                return null;
            }
            if ($registration->email && User::where('email', $registration->email)
                ->whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') <> ?", [$registration->cnic])->exists()) {
                throw ValidationException::withMessages(['email' => 'The registration email is already in use by another account.']);
            }
            $password = (string) random_int(10000000, 99999999);
            $hash = Hash::make($password);
            $user = User::whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?", [$registration->cnic])
                ->lockForUpdate()->first() ?? new User();
            $user->fill([
                'name' => $registration->user_name,
                'cnic' => $registration->cnic,
                'email' => $registration->email,
                'phoneno' => $registration->phone_no,
                'password' => $hash,
                'must_change_password' => true,
            ])->save();
            Role::findOrCreate('user', 'web');
            $user->assignRole('user');
            if ($user->hasRole('one_w')) {
                $user->removeRole('one_w');
            }
            $registration->update([
                'password' => $hash,
                'forced_password' => 0,
                'temporary_password' => Crypt::encryptString($password),
                'temporary_password_generated_at' => now(),
            ]);

            return $password;
        });

        if ($data['status'] !== 'Approved' || $password === null) {
            return back()->with('success', 'Registration status updated.');
        }

        $registration = AuthorizedLoginRequest::findOrFail($id);
        $smsSent = app(OTPInterface::class)->send($registration->phone_no,
            "Your MDA registration is approved. Your temporary password is: {$password}. Sign in using your CNIC and change this password.");
        $emailSent = $registration->email
            ? app(TemporaryPasswordEmailService::class)->send($registration->email, $password)
            : false;

        return back()->with($smsSent || $emailSent ? 'success' : 'error',
            $smsSent || $emailSent
                ? 'Registration approved. Temporary password sent. The user must change it on first sign-in.'
                : 'Registration approved, but password delivery failed. Retry approval to resend the same temporary password.');
    }
}

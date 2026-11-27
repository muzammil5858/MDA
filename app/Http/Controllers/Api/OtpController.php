<?php

namespace App\Http\Controllers\Api;

use App\Contracts\OTPInterface;
use App\Http\Controllers\Controller;
use App\Models\AuthorizedLoginRequest;
use App\Models\Otp;
use App\Models\User;
use App\Services\EmailOTPService;
use App\Services\TemporaryPasswordEmailService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    public function generateOtp(
        Request $request,
        OTPInterface $otpService,
        EmailOTPService $emailOTPService
    ): JsonResponse {
        $validator = Validator::make($request->all(), [
            'cnic' => 'nullable|string|max:20',
            'phone_no' => 'required_without:cnic|nullable|string|max:15',
            'email' => 'required_without:phone_no|nullable|email|max:255',
            'purpose' => 'nullable|in:account,registration',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        ['cnic' => $cnic, 'phone_no' => $phoneNo, 'email' => $requestedEmail] = $validator->validated() + [
            'cnic' => null,
            'phone_no' => null,
            'email' => null,
        ];

        $requestedEmail = blank($requestedEmail) ? null : trim($requestedEmail);

        $matches = ($cnic === null ? User::where('phoneno', $phoneNo) : User::whereRaw(
            "REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?",
            [str_replace(['-', ' '], '', $cnic)]
        ))
            ->limit(2)->get();
        $user = $matches->count() === 1 ? $matches->first() : null;
        $email = $user ? $this->registeredEmail($user) : null;

        if ($matches->count() > 1) {
            return $this->failure('Multiple accounts match these details. Please contact support.', 422);
        }

        $purpose = $request->input('purpose', $user === null && $requestedEmail !== null ? 'registration' : 'account');
        if ($purpose === 'registration' && (!$cnic || !$phoneNo)) {
            return $this->failure('CNIC and phone_no are required for registration OTP.', 422);
        }
        if ($purpose === 'registration') {
            $request->validate(['phone_no' => 'required|digits:11']);
            app(\App\Services\PropertyRegistrationService::class)->eligibleOwner($cnic);
            $email = $requestedEmail;
            $cnic = str_replace(['-', ' '], '', $cnic);
        }

        if ($requestedEmail !== null && ($email === null || strcasecmp($email, trim($requestedEmail)) !== 0)) {
            return $this->failure('The email does not match the registered email for this account.', 422);
        }

        if ($purpose !== 'registration' && $cnic !== null && $phoneNo !== null && $user !== null && $user->phoneno !== $phoneNo) {
            return $this->failure('The phone_no does not match the registered phone number for this CNIC.', 422);
        }

        $cnic = $purpose === 'registration' ? $cnic : ($user?->cnic ?? $cnic);
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpRecord = Otp::updateOrCreate(
            $cnic === null ? ['cnic' => null, 'phone_no' => $phoneNo] : ['cnic' => $cnic],
            [
                'phone_no' => $phoneNo ?? '',
                'otp' => $otpCode,
                'expires_at' => now()->addMinutes(5),
                'is_verified' => false,
                'delivery_email' => null,
                'submission_email' => $email,
                'sms_sent' => false,
                'purpose' => $purpose,
                'verification_token_hash' => null,
                'verified_at' => null,
                'consumed_at' => null,
            ]
        );

        $emailSent = $email !== null && $emailOTPService->send($email, $otpCode);
        if ($emailSent) {
            Otp::whereKey($otpRecord->id)->where('otp', $otpCode)->update(['delivery_email' => $email]);
        }

        $smsText = "Your MDA verification OTP is: {$otpCode}. It will expire in 5 minutes.";
        $smsSent = $phoneNo !== null && $otpService->send($phoneNo, $smsText);

        Otp::whereKey($otpRecord->id)->where('otp', $otpCode)->update(['sms_sent' => $smsSent]);

        if (!$smsSent && !$emailSent) {
            return $this->failure('Failed to send OTP. Please try again later.', 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully.',
            'sms_sent' => $smsSent,
            'email_sent' => $emailSent,
        ]);
    }

    public function verifyOtp(Request $request, TemporaryPasswordEmailService $passwordEmailService): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'cnic' => 'required_without:phone_no|nullable|string|max:20',
            'phone_no' => 'required_without:cnic|nullable|string|max:15',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $details = $validator->validated();

        return DB::transaction(function () use ($details, $passwordEmailService) {
            $query = Otp::query();
            if (isset($details['cnic'])) {
                $query->whereRaw(
                    "REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?",
                    [str_replace(['-', ' '], '', $details['cnic'])]
                );
            }
            if (isset($details['phone_no'])) {
                $query->where('phone_no', $details['phone_no']);
            }

            $otpRecord = $query->latest('updated_at')->latest('id')->lockForUpdate()->first();
            if (!$otpRecord || !hash_equals($otpRecord->otp, $details['otp'])) {
                return $this->failure('Invalid OTP.', 400);
            }

            if ($otpRecord->is_verified) {
                return $this->failure('OTP has already been verified.', 400);
            }

            if (now()->greaterThan(Carbon::parse($otpRecord->expires_at))) {
                return $this->failure('OTP has expired.', 400);
            }

            $passwordSent = false;
            if ($otpRecord->delivery_email !== null && $otpRecord->purpose !== 'registration') {
                $loginRequest = AuthorizedLoginRequest::where('cnic', $otpRecord->cnic)
                    ->latest('id')->lockForUpdate()->first();
                $user = User::where('cnic', $otpRecord->cnic)->lockForUpdate()->first();
                if (!$user || $this->registeredEmail($user) !== $otpRecord->delivery_email) {
                    return $this->failure('The registered email has changed. Request a new OTP.', 409);
                }

                $temporaryPassword = (string) random_int(10000000, 99999999);
                $passwordHash = Hash::make($temporaryPassword);
                $user->update(['password' => $passwordHash]);
                if ($loginRequest?->confirmation_status === 'Approved') {
                    $loginRequest->update(['password' => $passwordHash, 'forced_password' => 0]);
                }

                if (!$passwordEmailService->send($otpRecord->delivery_email, $temporaryPassword)) {
                    throw new HttpResponseException(
                        $this->failure('Temporary password email failed. Please try verifying the OTP again.', 503)
                    );
                }

                $passwordSent = true;
            }

            $verificationToken = ($otpRecord->sms_sent || $otpRecord->delivery_email !== null)
                && $otpRecord->cnic
                ? bin2hex(random_bytes(32)) : null;
            $otpRecord->update([
                'is_verified' => true,
                'verified_at' => now(),
                'verification_token_hash' => $verificationToken === null ? null : hash('sha256', $verificationToken),
            ]);

            return response()->json([
                'success' => true,
                'message' => $passwordSent
                    ? 'OTP verified. Temporary password sent via email.'
                    : 'OTP verified successfully.',
                'temporary_password_sent' => $passwordSent,
                'verification_token' => $verificationToken,
                'verification_expires_in' => $verificationToken === null ? null : 600,
            ]);
        });
    }

    private function registeredEmail(User $user): ?string
    {
        $loginRequest = AuthorizedLoginRequest::where('cnic', $user->cnic)->latest('id')->first();
        $email = trim($loginRequest?->email ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = trim($user->email ?? '');
        }

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
    }

    private function failure(string $message, int $status): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}

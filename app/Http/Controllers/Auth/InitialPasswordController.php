<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuthorizedLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class InitialPasswordController extends Controller
{
    public function show(Request $request)
    {
        return $request->user()->must_change_password
            ? view('auth.initial-password')
            : redirect()->route($request->user()->hasRole('user') ? 'one-w.home' : 'one-w.search');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['password' => ['required', 'confirmed', Password::min(8)]]);
        DB::transaction(function () use ($request, $data) {
            $registration = AuthorizedLoginRequest::where('cnic', $request->user()->cnic)->latest('id')->lockForUpdate()->first();
            abort_unless($registration?->confirmation_status === 'Approved', 403, 'Front-desk approval is required.');
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            abort_unless($user->must_change_password, 409);
            if (Hash::check($data['password'], $user->password)) {
                throw ValidationException::withMessages(['password' => 'Choose a password different from your temporary password.']);
            }
            $hash = Hash::make($data['password']);
            $user->update(['password' => $hash, 'must_change_password' => false]);
            AuthorizedLoginRequest::where('cnic', $user->cnic)
                ->where('confirmation_status', 'Approved')->update([
                    'password' => $hash, 'forced_password' => 1,
                    'temporary_password' => null, 'temporary_password_generated_at' => null,
                ]);
        });
        $request->session()->regenerate();

        return redirect()->route($request->user()->hasRole('user') ? 'one-w.home' : 'one-w.search');
    }
}

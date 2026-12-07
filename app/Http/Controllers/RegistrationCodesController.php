<?php
namespace App\Http\Controllers;
use App\Models\Otp;
use App\Models\AuthorizedLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
class RegistrationCodesController extends Controller {
public function generatedCredentials(Request $request)
{
    abort_unless($request->user()->hasRole('front-desk'), 403);

    $otps = \App\Models\Otp::where('is_verified', false)
        ->where('expires_at', '>', now())
        ->orderByDesc('updated_at')
        ->get();

    $loginRequests = \App\Models\AuthorizedLoginRequest::where('confirmation_status', 'Approved')
        ->whereNotNull('temporary_password')
        ->orderByDesc('temporary_password_generated_at')
        ->get();

    $users = User::whereIn('cnic', $loginRequests->pluck('cnic')->unique())
        ->get()
        ->keyBy('cnic');

    $temporaryPasswords = $loginRequests->filter(function ($loginRequest) use ($users) {
        $user = $users->get($loginRequest->cnic);
        if (!$user) {
            return false;
        }

        $password = \Illuminate\Support\Facades\Crypt::decryptString($loginRequest->temporary_password);
        if (!\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            return false;
        }

        $loginRequest->setAttribute('display_temporary_password', $password);
        return true;
    })->values();

    return view('desk.generated-credentials', compact('otps', 'temporaryPasswords'));
}
}

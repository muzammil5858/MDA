<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\OTPInterface;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Controller;
use App\Http\Middleware\RequireVerifiedRegistrationOtp;
use App\Services\EmailOTPService;
use App\Services\PropertyRegistrationService;
use App\Services\TemporaryPasswordEmailService;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function checkCnic(Request $request, PropertyRegistrationService $registration)
    {
        $request->validate(['cnic' => 'required|digits_between:1,13']);
        $registration->eligibleOwner($request->cnic);

        return response()->json(['success' => true, 'message' => 'CNIC verified. Enter your phone number and optional email.']);
    }

    public function sendOtp(Request $request, PropertyRegistrationService $registration, OTPInterface $sms, EmailOTPService $email)
    {
        $request->validate(['cnic' => 'required|digits_between:1,13', 'email' => 'nullable|email|max:255', 'phone_no' => 'required|digits:11']);
        $registration->eligibleOwner($request->cnic);
        $request->merge(['purpose' => 'registration']);
        $request->session()->forget('signup_verified');

        return app(OtpController::class)->generateOtp($request, $sms, $email);
    }

    public function verify(Request $request, TemporaryPasswordEmailService $passwordEmail)
    {
        $details = $request->validate([
            'cnic' => 'required|digits_between:1,13', 'email' => 'nullable|email|max:255',
            'phone_no' => 'required|digits:11', 'otp' => 'required|digits:6',
        ]);
        $details += ['email' => null];
        $proof = $request->session()->get('signup_verified');
        if (!$proof || $proof['cnic'] !== $details['cnic'] || $proof['phone_no'] !== $details['phone_no']
            || strcasecmp((string) ($proof['email'] ?? ''), (string) $details['email']) !== 0) {
            $response = app(OtpController::class)->verifyOtp($request, $passwordEmail);
            if (!$response->getData()->success) {
                return $response;
            }
            $token = $response->getData()->verification_token;
            if (!$token) {
                return response()->json(['success' => false, 'message' => 'Request a new OTP and try again.'], 422);
            }
            $proof = $details + ['verification_token' => $token];
            $request->session()->put('signup_verified', $proof);
        }
        $request->merge(['verification_token' => $proof['verification_token']]);
        $response = app(RequireVerifiedRegistrationOtp::class)->handle($request, fn ($verified) => $this->store($verified));
        if ($response->getStatusCode() < 400) {
            $request->session()->forget('signup_verified');
        }

        return $response;
    }

    public function store(Request $request)
    {
        $registration = app(PropertyRegistrationService::class)->submit($request);

        return response()->json([
            'success' => true,
            'message' => 'OTP verified. Your request has been sent to the front desk. You will receive a temporary password after approval.',
            'request_id' => $registration->id,
        ], 201);
    }
}

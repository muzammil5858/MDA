<?php

namespace App\Http\Middleware;

use App\Models\Otp;
use Closure;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequireVerifiedRegistrationOtp
{
    public function handle(Request $request, Closure $next)
    {
        $details = $request->validate([
            'cnic' => 'required|string|max:20',
            'phone_no' => 'required|string|max:11',
            'email' => 'nullable|email|max:255',
            'verification_token' => 'required|string|size:64',
        ]);
        $details += ['email' => null];
        // Keep the bearer proof out of the controller's request logs.
        $request->request->remove('verification_token');
        $request->json()->remove('verification_token');

        return DB::transaction(function () use ($request, $next, $details) {
            $otp = Otp::where('verification_token_hash', hash('sha256', $details['verification_token']))
                ->lockForUpdate()->first();
            $cnic = str_replace(['-', ' '], '', $details['cnic']);
            if (!$otp || !$otp->is_verified || (!$otp->sms_sent && !$otp->delivery_email)
                || !$otp->verified_at || $otp->consumed_at
                || now()->greaterThan(\Illuminate\Support\Carbon::parse($otp->verified_at)->addMinutes(10))
                || str_replace(['-', ' '], '', $otp->cnic ?? '') !== $cnic
                || $otp->phone_no !== $details['phone_no']
                || strcasecmp((string) $otp->submission_email, trim((string) $details['email'])) !== 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Verify the OTP for these registration details before submitting the request.',
                ], 403);
            }

            $request->merge(['cnic' => $otp->cnic]);
            $response = $next($request);
            if ($response->getStatusCode() >= 400) {
                // Roll back partial account changes and preserve the proof for a retry.
                throw new HttpResponseException($response);
            }
            $otp->update(['consumed_at' => now()]);

            return $response;
        });
    }
}

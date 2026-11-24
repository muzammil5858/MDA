<?php

namespace App\Services;

use App\Mail\OtpCodeMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailOTPService
{
    public function send(string $recipient, string $otp): bool
    {
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            return Mail::to($recipient)->send(new OtpCodeMail($otp)) !== null;
        } catch (Throwable $exception) {
            Log::error('Failed to send OTP via email.', ['exception_type' => get_class($exception)]);

            return false;
        }
    }
}

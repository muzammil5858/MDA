<?php

namespace App\Services;

use App\Mail\TemporaryPasswordMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TemporaryPasswordEmailService
{
    public function send(string $recipient, string $temporaryPassword): bool
    {
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            return Mail::to($recipient)->send(new TemporaryPasswordMail($temporaryPassword)) !== null;
        } catch (Throwable $exception) {
            Log::error('Failed to send temporary password via email.', ['exception_type' => get_class($exception)]);

            return false;
        }
    }
}

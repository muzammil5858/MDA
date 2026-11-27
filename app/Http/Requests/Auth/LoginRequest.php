<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:254', function ($attribute, $value, $fail) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)
                    && !preg_match('/^(?:[0-9]{1,13}|[0-9]{5}-[0-9]{7}-[0-9])$/', $value)) {
                    $fail('Enter a valid email address or CNIC of up to 13 digits.');
                }
            }],
            'password' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('login'))) {
            $this->merge(['login' => trim($this->input('login'))]);
        }
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
       
        $this->ensureIsNotRateLimited();
        
        $loginField = $this->login;
    $credentials = ['password' => $this->password];

    // Check if login is an email or CNIC (assuming CNIC is numeric and 13 digits)
    if (filter_var($loginField, FILTER_VALIDATE_EMAIL)) {
        $credentials['email'] = $loginField;
    } elseif (preg_match('/^\d{1,13}$/', str_replace(['-', ' '], '', $loginField))) {
        $credentials['cnic'] = str_replace(['-', ' '], '', $loginField);
    } else {
        throw ValidationException::withMessages([
            'login' => ['The login field must be a valid email or numeric CNIC of up to 13 digits.'],
        ]);
    }

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => trans('auth.failed'),
            ]);
        }

        $registration = \App\Models\AuthorizedLoginRequest::where('cnic', Auth::user()->cnic)->latest('id')->first();
        if ($registration?->registration_source === 'otp_registration'
            && $registration->confirmation_status !== 'Approved') {
            Auth::logout();
            throw ValidationException::withMessages(['login' => 'Your registration is awaiting front-desk approval.']);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('login')).'|'.$this->ip());
    }
}

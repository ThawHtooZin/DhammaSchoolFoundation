<?php

namespace App\Services;

use App\Jobs\SendRegistrationCode;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class RegistrationCodeService
{
    private const EXPIRY_SECONDS = 600;

    public function requestCode(string $email, string $locale): void
    {
        $email = Str::lower(trim($email));
        $key = $this->key($email);

        Cache::lock($key.':lock', 60)->get(function () use ($email, $locale, $key): void {
            if (RateLimiter::tooManyAttempts($key.':send', 1)) {
                return;
            }

            if (RateLimiter::tooManyAttempts($key.':send-window', 5)) {
                abort(429, 'Too many requests. Please wait and try again.');
            }

            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            Cache::put($key.':code', $this->digest($email, $code), self::EXPIRY_SECONDS);
            RateLimiter::hit($key.':send', 60);
            RateLimiter::hit($key.':send-window', self::EXPIRY_SECONDS);

            try {
                SendRegistrationCode::dispatch($email, $code, $locale);
            } catch (Throwable $error) {
                Cache::forget($key.':code');
                RateLimiter::clear($key.':send');
                throw $error;
            }
        });
    }

    public function isCurrentCode(string $email, string $code): bool
    {
        $email = Str::lower(trim($email));
        $digest = Cache::get($this->key($email).':code');

        return is_string($digest) && hash_equals($digest, $this->digest($email, $code));
    }

    /** @return array{user: User, created: bool} */
    public function complete(string $name, string $email, string $password, string $code): array
    {
        $email = Str::lower(trim($email));
        $key = $this->key($email);

        $result = Cache::lock($key.':lock', 60)->get(function () use ($name, $email, $password, $code, $key): array {
            if (RateLimiter::tooManyAttempts($key.':verify', 5)) {
                throw ValidationException::withMessages(['code' => 'Too many attempts. Please try again later.']);
            }

            if (! $this->isCurrentCode($email, $code)) {
                RateLimiter::hit($key.':verify', self::EXPIRY_SECONDS);
                throw ValidationException::withMessages(['code' => 'The code is invalid or expired.']);
            }

            try {
                $account = DB::transaction(function () use ($name, $email, $password): array {
                    $users = User::whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->limit(2)->get();
                    $user = $users->first();

                    if ($users->count() > 1 || ($user !== null && ($user->password || ! $user->firebase_uid))) {
                        throw ValidationException::withMessages(['email' => 'This email is already registered.']);
                    }

                    if ($user !== null) {
                        $user->forceFill(['password' => $password, 'email_verified_at' => now()])->save();

                        return ['user' => $user, 'created' => false];
                    }

                    $user = User::create(['name' => $name, 'email' => $email, 'password' => $password]);
                    $user->forceFill(['email_verified_at' => now()])->save();

                    return ['user' => $user, 'created' => true];
                });
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['email' => 'This email is already registered.']);
            }

            Cache::forget($key.':code');
            RateLimiter::clear($key.':verify');

            return $account;
        });

        if ($result === false) {
            abort(429, 'Please try again.');
        }

        return $result;
    }

    private function key(string $email): string
    {
        return 'registration:'.hash('sha256', $email);
    }

    private function digest(string $email, string $code): string
    {
        $key = config('app.key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('The application key is required for registration.');
        }

        return hash_hmac('sha256', 'registration|'.$email.'|'.$code, $key);
    }
}

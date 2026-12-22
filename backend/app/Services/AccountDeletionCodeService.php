<?php

namespace App\Services;

use App\Jobs\SendAccountDeletionCode;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use RuntimeException;

class AccountDeletionCodeService
{
    private const LIFETIME = 600;

    public function requestCode(string $email, string $locale): void
    {
        $email = Str::lower(trim($email));
        $key = $this->key($email);

        $result = Cache::lock($key.':lock', 30)->get(function () use ($email, $locale, $key): void {
            if (RateLimiter::tooManyAttempts($key.':send', 1) ||
                RateLimiter::tooManyAttempts($key.':send-window', 5)) {
                return;
            }

            RateLimiter::hit($key.':send', 60);
            RateLimiter::hit($key.':send-window', self::LIFETIME);

            $users = User::whereRaw('LOWER(email) = ?', [$email])->limit(2)->get();
            if ($users->count() !== 1) {
                return;
            }

            $user = $users->first();
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            Cache::put($key.':code', [
                'user_id' => $user->id,
                'digest' => $this->digest($email, $code),
            ], self::LIFETIME);

            SendAccountDeletionCode::dispatch($user->email, $code, $locale);
        });

        if ($result === false) {
            abort(429, 'Please try again later.');
        }
    }

    public function isCurrentCode(string $email, string $code): bool
    {
        $email = Str::lower(trim($email));
        $record = Cache::get($this->key($email).':code');

        return is_array($record) && hash_equals($record['digest'], $this->digest($email, $code));
    }

    public function verify(string $email, string $code): ?string
    {
        $email = Str::lower(trim($email));
        $key = $this->key($email);

        $result = Cache::lock($key.':lock', 30)->get(function () use ($email, $code, $key): ?string {
            if (RateLimiter::tooManyAttempts($key.':verify', 5)) {
                abort(429, 'Too many attempts. Please try again later.');
            }

            RateLimiter::hit($key.':verify', self::LIFETIME);
            $record = Cache::get($key.':code');
            if (! is_array($record) || ! hash_equals($record['digest'], $this->digest($email, $code))) {
                return null;
            }

            $user = User::whereKey($record['user_id'])->whereRaw('LOWER(email) = ?', [$email])->first();
            if (! $user) {
                Cache::forget($key.':code');

                return null;
            }

            $token = Str::random(64);
            Cache::put($this->grantKey($token), [
                'user_id' => $user->id,
                'email' => $email,
            ], self::LIFETIME);
            Cache::forget($key.':code');
            RateLimiter::clear($key.':verify');

            return $token;
        });

        if ($result === false) {
            abort(429, 'Please try again later.');
        }

        return $result;
    }

    public function confirm(string $token, AccountDeletionService $deletion): ?int
    {
        $key = $this->grantKey($token);

        $result = Cache::lock($key.':lock', 120)->get(function () use ($key, $deletion): ?int {
            $grant = Cache::get($key);
            if (! is_array($grant)) {
                return null;
            }

            $deleted = $deletion->delete($grant['user_id'], $grant['email']);
            if ($deleted) {
                Cache::forget($key);

                return (int) $grant['user_id'];
            }

            return null;
        });

        if ($result === false) {
            abort(429, 'Please try again later.');
        }

        return $result;
    }

    private function key(string $email): string
    {
        return 'account-deletion:'.hash('sha256', $email);
    }

    private function grantKey(string $token): string
    {
        return 'account-deletion:grant:'.hash('sha256', $token);
    }

    private function digest(string $email, string $code): string
    {
        $key = config('app.key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('The application key is required.');
        }

        return hash_hmac('sha256', 'account-deletion|'.$email.'|'.$code, $key);
    }
}

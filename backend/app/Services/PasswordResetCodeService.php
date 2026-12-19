<?php

namespace App\Services;

use App\Jobs\SendPasswordResetCode;
use App\Models\User;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PasswordResetCodeService
{
    private const EXPIRY_MINUTES = 10;

    public function requestCode(string $email, string $locale): void
    {
        $email = Str::lower(trim($email));
        $key = $this->rateKey('send', $email);

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return;
        }

        RateLimiter::hit($key, 60);
        SendPasswordResetCode::dispatch($email, $locale);
    }

    public function sendCode(string $email, string $locale): void
    {
        $users = User::whereRaw('LOWER(email) = ?', [$email])->limit(2)->get();

        if ($users->count() !== 1) {
            return;
        }

        $user = $users->first();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $digest = $this->digest($email, $code);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => $digest, 'created_at' => now()],
        );

        $subject = $locale === 'my' ? 'စကားဝှက် ပြန်သတ်မှတ်ရန် ကုဒ်' : 'Your password reset code';
        $body = $locale === 'my'
            ? "သင့်စကားဝှက် ပြန်သတ်မှတ်ရန် ကုဒ်မှာ {$code} ဖြစ်ပါသည်။\nဤကုဒ်သည် ၁၀ မိနစ်အတွင်း သက်တမ်းကုန်ပါမည်။ သင်မတောင်းဆိုခဲ့ပါက ဤအီးမေးလ်ကို လျစ်လျူရှုပါ။"
            : "Your password reset code is {$code}.\nIt expires in 10 minutes. If you did not request this, ignore this email.";

        try {
            Mail::mailer('resend_smtp')->raw($body, function (Message $message) use ($user, $subject): void {
                $message->from('no-reply@dhammaschoolfoundation.org', 'Dhamma School Foundation')
                    ->to($user->email)
                    ->subject($subject);
            });
        } catch (Throwable $error) {
            DB::table('password_reset_tokens')->where('email', $email)->where('token', $digest)->delete();
            throw $error;
        }
    }

    public function reset(string $email, string $code, string $password): bool
    {
        $email = Str::lower(trim($email));
        $key = $this->rateKey('verify', $email);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return false;
        }

        RateLimiter::hit($key, self::EXPIRY_MINUTES * 60);
        $reset = DB::transaction(function () use ($email, $code, $password): bool {
            $record = DB::table('password_reset_tokens')->where('email', $email)->lockForUpdate()->first();

            if (! $record || ! $record->created_at ||
                now()->subMinutes(self::EXPIRY_MINUTES)->gte($record->created_at) ||
                ! hash_equals($record->token, $this->digest($email, $code))) {
                return false;
            }

            $users = User::whereRaw('LOWER(email) = ?', [$email])->limit(2)->lockForUpdate()->get();

            if ($users->count() !== 1) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();

                return false;
            }

            $user = $users->first();
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
            $user->tokens()->delete();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }

            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return true;
        });

        if ($reset) {
            RateLimiter::clear($key);
        }

        return $reset;
    }

    private function digest(string $email, string $code): string
    {
        $key = config('app.key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException('The application key is required for password resets.');
        }

        return hash_hmac('sha256', $email.'|'.$code, $key);
    }

    private function rateKey(string $purpose, string $email): string
    {
        return 'password-reset:'.$purpose.':'.hash('sha256', $email);
    }
}

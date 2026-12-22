<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class AccountDeletionService
{
    public function __construct(
        private readonly FirebaseAccountDeleter $firebase,
        private readonly AccountDeletionFileCleanup $files,
    ) {}

    public function delete(int $userId, string $email): bool
    {
        $deleted = DB::transaction(function () use ($userId, $email): bool {
            $user = User::whereKey($userId)->whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->first();
            if (! $user) {
                return false;
            }

            DB::table('orders')->where('user_id', $userId)->lockForUpdate()->get(['id']);
            DB::table('donations')->where('user_id', $userId)->lockForUpdate()->get(['id']);
            DB::table('school_register_submissions')->where('user_id', $userId)->lockForUpdate()->get(['id']);

            $orderIds = fn ($query) => $query->select('id')->from('orders')->where('user_id', $userId);
            $donationIds = fn ($query) => $query->select('id')->from('donations')->where('user_id', $userId);
            $paths = DB::table('payments')->whereIn('order_id', $orderIds)->pluck('slip_image')
                ->merge(DB::table('donations')->where('user_id', $userId)->pluck('slip_image'))
                ->merge(DB::table('school_register_submissions')->where('user_id', $userId)->pluck('signature_path'))
                ->filter()->unique();

            foreach ($paths as $path) {
                if (! is_string($path) || ! preg_match('~^((payment|donation)-slips|school-register-signatures)/[a-zA-Z0-9][a-zA-Z0-9._-]*$~D', $path)) {
                    throw new RuntimeException('An account file could not be safely removed.');
                }
            }

            if ($user->firebase_uid) {
                $this->firebase->delete($user->firebase_uid);
            }

            foreach ($paths as $path) {
                DB::table('account_deletion_files')->insertOrIgnore([
                    'path' => $path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('payments')->whereIn('order_id', $orderIds)->delete();
            DB::table('order_items')->whereIn('order_id', $orderIds)->delete();
            DB::table('orders')->where('user_id', $userId)->delete();
            DB::table('donation_certificates')->whereIn('donation_id', $donationIds)->delete();
            DB::table('donations')->where('user_id', $userId)->delete();
            DB::table('school_register_submissions')->where('user_id', $userId)->delete();
            DB::table('notifications')->where('notifiable_type', $user->getMorphClass())->where('notifiable_id', $userId)->delete();
            DB::table('password_reset_tokens')->whereRaw('LOWER(email) = ?', [$email])->delete();
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table', 'sessions'))
                    ->where('user_id', $userId)->delete();
            }
            $user->tokens()->delete();
            $user->delete();

            return true;
        });

        if ($deleted) {
            try {
                $this->files->run();
            } catch (Throwable $error) {
                report($error);
            }
        }

        return $deleted;
    }
}

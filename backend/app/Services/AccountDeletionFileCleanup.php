<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AccountDeletionFileCleanup
{
    public function run(): void
    {
        $files = DB::table('account_deletion_files')->orderBy('updated_at')->orderBy('id')->limit(100)->get();
        foreach ($files as $file) {
            try {
                $referenced = DB::table('payments')->where('slip_image', $file->path)->exists()
                    || DB::table('donations')->where('slip_image', $file->path)->exists()
                    || DB::table('school_register_submissions')->where('signature_path', $file->path)->exists();

                if ($referenced || Storage::disk('local')->delete($file->path)) {
                    DB::table('account_deletion_files')->where('id', $file->id)->delete();
                } else {
                    DB::table('account_deletion_files')->where('id', $file->id)->update(['updated_at' => now()]);
                }
            } catch (Throwable $error) {
                report($error);
                DB::table('account_deletion_files')->where('id', $file->id)->update(['updated_at' => now()]);
            }
        }
    }
}

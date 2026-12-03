<?php

namespace App\Console\Commands;

use App\Models\ManagementAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateManagementAdmin extends Command
{
    protected $signature = 'management:create-admin';

    protected $description = 'Create a new dashboard administrator account';

    public function handle(): int
    {
        $administratorRole = Role::query()
            ->where('name', 'Administrator')
            ->where('guard_name', 'management')
            ->first();

        if ($administratorRole === null) {
            $this->error('Run AdminAccessSeeder before creating the first management administrator.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Name'));
        $email = strtolower(trim((string) $this->ask('Email')));
        $password = (string) $this->secret('Password');
        $passwordConfirmation = (string) $this->secret('Confirm password');

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('A name and valid email address are required.');

            return self::FAILURE;
        }

        if (ManagementAccount::query()->where('email', $email)->exists()) {
            $this->error('A management account with that email already exists.');

            return self::FAILURE;
        }

        if (strlen($password) < 12 || $password !== $passwordConfirmation) {
            $this->error('The password must be at least 12 characters and match its confirmation.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password, $administratorRole): void {
            $account = ManagementAccount::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);

            $account->assignRole($administratorRole);
        });

        $this->info("Management administrator created: {$email}");

        return self::SUCCESS;
    }
}

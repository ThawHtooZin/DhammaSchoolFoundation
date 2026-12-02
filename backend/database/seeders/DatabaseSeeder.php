<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (range(1, 3) as $number) {
            User::updateOrCreate(
                ['email' => "user{$number}@gmail.com"],
                [
                    'name' => "User {$number}",
                    'password' => 'password',
                ],
            );
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'analytics.view' => 'View website analytics',
            'traffic-ips.view' => 'View website IP logs',
        ] as $name => $description) {
            DB::table('permissions')->insertOrIgnore([
                'name' => $name,
                'guard_name' => 'management',
                'module' => 'Analytics',
                'description' => $description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Permissions may have existed before this migration or be assigned to roles.
    }
};

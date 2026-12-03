<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('staff', 'management_accounts');
    }

    public function down(): void
    {
        Schema::rename('management_accounts', 'staff');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->string('category', 100)->nullable()->after('name');
        });

        DB::table('items')
            ->whereNull('category')
            ->orWhere('category', '')
            ->update(['category' => 'Uncategorized']);

        Schema::table('items', function (Blueprint $table): void {
            $table->string('category', 100)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->dropColumn('category');
        });
    }
};

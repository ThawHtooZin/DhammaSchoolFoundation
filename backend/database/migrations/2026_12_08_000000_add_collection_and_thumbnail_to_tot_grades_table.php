<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->string('collection')->default('student')->after('id');
            $table->string('thumbnail_path')->nullable()->after('description');
        });

        DB::table('tot_grades')->whereNull('collection')->update(['collection' => 'student']);

        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->index(['collection', 'section', 'is_published', 'sort_order'], 'tot_grades_collection_listing_index');
        });
    }

    public function down(): void
    {
        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->dropIndex('tot_grades_collection_listing_index');
            $table->dropColumn(['collection', 'thumbnail_path']);
        });
    }
};

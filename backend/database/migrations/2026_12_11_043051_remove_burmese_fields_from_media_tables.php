<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table): void {
            $table->dropUnique('school_classes_name_my_unique');
            $table->dropColumn('name_my');
        });

        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->dropColumn(['title_my', 'description_my']);
        });

        Schema::table('magazine_issues', function (Blueprint $table): void {
            $table->dropColumn(['title_my', 'summary_my']);
        });
    }

    public function down(): void
    {
        Schema::table('school_classes', function (Blueprint $table): void {
            $table->string('name_my', 80)->nullable();
            $table->unique('name_my');
        });

        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->string('title_my', 255)->nullable();
            $table->text('description_my')->nullable();
        });

        Schema::table('magazine_issues', function (Blueprint $table): void {
            $table->string('title_my', 255)->nullable();
            $table->text('summary_my')->nullable();
        });
    }
};

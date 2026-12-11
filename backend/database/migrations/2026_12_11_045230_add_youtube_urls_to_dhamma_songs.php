<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->string('youtube_url')->nullable()->after('audio_size');
            $table->string('audio_path')->nullable()->change();
            $table->string('audio_mime_type', 100)->nullable()->change();
            $table->unsignedBigInteger('audio_size')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->dropColumn('youtube_url');
        });
    }
};

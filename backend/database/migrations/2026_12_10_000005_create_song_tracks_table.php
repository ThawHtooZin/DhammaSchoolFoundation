<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('song_tracks', function (Blueprint $table): void {
            $table->id();
            $table->enum('collection', ['grade', 'dhamma']);
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->restrictOnDelete();
            $table->string('title_en', 255);
            $table->string('title_my', 255);
            $table->text('description_en')->nullable();
            $table->text('description_my')->nullable();
            $table->string('audio_path');
            $table->string('audio_mime_type', 100);
            $table->unsignedBigInteger('audio_size');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['collection', 'school_class_id', 'is_published', 'sort_order'], 'song_tracks_public_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('song_tracks');
    }
};

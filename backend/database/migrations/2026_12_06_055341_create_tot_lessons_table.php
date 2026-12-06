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
        Schema::create('tot_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tot_grade_id')->constrained('tot_grades')->restrictOnDelete();
            $table->unsignedInteger('lesson_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('media_type');
            $table->string('video_path')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->unique(['tot_grade_id', 'lesson_number']);
            $table->index(['tot_grade_id', 'sort_order']);
            $table->index(['media_type', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tot_lessons');
    }
};

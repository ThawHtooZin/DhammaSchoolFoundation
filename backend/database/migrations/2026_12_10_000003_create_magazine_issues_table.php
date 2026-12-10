<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magazine_issues', function (Blueprint $table): void {
            $table->id();
            $table->string('title_en', 255);
            $table->string('title_my', 255);
            $table->text('summary_en')->nullable();
            $table->text('summary_my')->nullable();
            $table->date('publication_date');
            $table->string('cover_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->unsignedBigInteger('pdf_size')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'sort_order']);
            $table->index('publication_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magazine_issues');
    }
};

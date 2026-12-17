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
        Schema::create('product_image_optimizations', function (Blueprint $table): void {
            $table->id();
            $table->string('source_path')->unique();
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedSmallInteger('recipe_version')->nullable();
            $table->char('source_hash', 64)->nullable();
            $table->json('variants')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
            $table->index(['source_hash', 'recipe_version', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_image_optimizations');
    }
};

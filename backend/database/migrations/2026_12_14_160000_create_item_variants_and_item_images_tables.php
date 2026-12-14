<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->json('options')->nullable();
        });
        Schema::create('item_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->json('option_values');
            $table->char('option_signature', 64);
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['item_id', 'option_signature']);
            $table->index(['item_id', 'is_active', 'is_default']);
        });
        Schema::create('item_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('variant_id')->constrained('item_variants')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->timestamps();
            $table->index(['variant_id', 'id']);
        });
        Schema::table('cart_items', function (Blueprint $table): void {
            $table->foreignId('variant_id')->nullable()->after('item_id')->constrained('item_variants')->restrictOnDelete();
        });
        Schema::table('order_items', function (Blueprint $table): void {
            $table->foreignId('variant_id')->nullable()->after('item_id')->constrained('item_variants')->nullOnDelete();
            $table->json('option_values')->nullable()->after('variant_id');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('variant_id');
            $table->dropColumn('option_values');
        });
        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('variant_id');
        });
        Schema::dropIfExists('item_images');
        Schema::dropIfExists('item_variants');
        Schema::table('items', function (Blueprint $table): void {
            $table->dropColumn('options');
        });
    }
};

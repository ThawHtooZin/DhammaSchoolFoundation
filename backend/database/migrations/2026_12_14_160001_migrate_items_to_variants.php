<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (DB::table('items')->orderBy('id')->cursor() as $item) {
            $variantId = DB::table('item_variants')->insertGetId([
                'item_id' => $item->id,
                'option_values' => json_encode(new stdClass),
                'option_signature' => hash('sha256', '{}'),
                'price' => $item->price,
                'stock_quantity' => $item->stock_quantity ?? 0,
                'is_default' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! empty($item->image)) {
                DB::table('item_images')->insert([
                    'variant_id' => $variantId,
                    'image_path' => $item->image,
                    'alt_text' => $item->name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('cart_items')->where('item_id', $item->id)->update(['variant_id' => $variantId]);
            DB::table('order_items')->where('item_id', $item->id)->update([
                'variant_id' => $variantId,
                'option_values' => json_encode(new stdClass),
            ]);
        }

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropUnique(['cart_id', 'item_id']);
            $table->dropConstrainedForeignId('item_id');
            $table->foreignId('variant_id')->nullable(false)->change();
            $table->unique(['cart_id', 'variant_id']);
        });

        Schema::table('items', function (Blueprint $table): void {
            $table->dropColumn(['description', 'price', 'stock_quantity', 'image']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price')->default(0);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->string('image')->nullable();
        });

        foreach (DB::table('items')->orderBy('id')->get() as $item) {
            $variant = DB::table('item_variants')->where('item_id', $item->id)->where('is_default', true)->first();
            if ($variant) {
                $image = DB::table('item_images')->where('variant_id', $variant->id)->orderBy('id')->first();
                DB::table('items')->where('id', $item->id)->update([
                    'price' => $variant->price,
                    'stock_quantity' => $variant->stock_quantity,
                    'image' => $image?->image_path,
                ]);
            }
        }

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropUnique(['cart_id', 'variant_id']);
            $table->foreignId('item_id')->nullable()->after('cart_id');
        });
        foreach (DB::table('cart_items')->orderBy('id')->cursor() as $line) {
            $itemId = DB::table('item_variants')->where('id', $line->variant_id)->value('item_id');
            DB::table('cart_items')->where('id', $line->id)->update(['item_id' => $itemId]);
        }
        $cartItemGroups = DB::table('cart_items')
            ->select('cart_id', 'item_id')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('cart_id', 'item_id')
            ->get();
        foreach ($cartItemGroups as $group) {
            $lineIds = DB::table('cart_items')->where('cart_id', $group->cart_id)->where('item_id', $group->item_id)->orderBy('id')->pluck('id');
            $firstId = $lineIds->first();
            DB::table('cart_items')->whereIn('id', $lineIds->skip(1))->delete();
            DB::table('cart_items')->where('id', $firstId)->update(['quantity' => $group->total_quantity]);
        }
        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('variant_id');
            $table->foreign('item_id')->references('id')->on('items')->restrictOnDelete();
            $table->unique(['cart_id', 'item_id']);
        });
    }
};

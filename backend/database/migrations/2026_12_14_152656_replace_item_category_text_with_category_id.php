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
        Schema::table('items', function (Blueprint $table): void {
            $table->foreignId('category_id')->nullable()->after('name')->constrained()->restrictOnDelete();
        });

        $now = now();
        $categoryNames = DB::table('items')->select('category')->distinct()->orderBy('category')->pluck('category');
        foreach ($categoryNames as $categoryName) {
            $categoryId = DB::table('categories')->where('name', $categoryName)->value('id');
            if (! $categoryId) {
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => $categoryName,
                    'sort_order' => 0,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            DB::table('items')->where('category', $categoryName)->update(['category_id' => $categoryId]);
        }

        Schema::table('items', function (Blueprint $table): void {
            $table->unsignedBigInteger('category_id')->nullable(false)->change();
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->string('category', 100)->nullable();
        });

        DB::table('items')->orderBy('id')->get(['id', 'category_id'])->each(function (object $item): void {
            DB::table('items')->where('id', $item->id)->update([
                'category' => DB::table('categories')->where('id', $item->category_id)->value('name') ?? 'Uncategorized',
            ]);
        });

        Schema::table('items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('category_id');
            $table->string('category', 100)->nullable(false)->change();
        });
    }
};

<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemVariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::query()->each(function (Item $item): void {
            if (! $item->variants()->exists()) {
                $item->variants()->create([
                    'option_values' => (object) [],
                    'option_signature' => hash('sha256', '{}'),
                    'price' => 1000,
                    'stock_quantity' => 0,
                    'is_default' => true,
                    'is_active' => true,
                ]);
            }
        });
    }
}

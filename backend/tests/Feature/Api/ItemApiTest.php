<?php

namespace Tests\Feature\Api;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_api_returns_only_active_items_and_hides_inactive_item_details(): void
    {
        $active = Item::factory()->create(['name' => 'Visible Item']);
        $inactive = Item::factory()->inactive()->create(['name' => 'Hidden Item']);

        $this->getJson('/api/items')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Visible Item'])
            ->assertJsonMissing(['name' => 'Hidden Item']);

        $this->getJson("/api/items/{$active->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $active->id);

        $this->getJson("/api/items/{$inactive->id}")->assertNotFound();
    }

    public function test_item_api_exposes_only_active_items_with_positive_stock_and_current_max_stock(): void
    {
        $available = Item::factory()->create();
        $available->defaultVariant()->update(['stock_quantity' => 3]);
        $zeroStock = Item::factory()->create();
        $zeroStock->defaultVariant()->update(['stock_quantity' => 0]);
        $inactive = Item::factory()->inactive()->create();
        $inactive->defaultVariant()->update(['stock_quantity' => 5]);

        $this->getJson('/api/items')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $available->id)
            ->assertJsonPath('data.0.max_stock', 3);

        $this->getJson("/api/items/{$available->id}")
            ->assertOk()
            ->assertJsonPath('data.max_stock', 3);
        $this->getJson("/api/items/{$zeroStock->id}")->assertNotFound();
        $this->getJson("/api/items/{$inactive->id}")->assertNotFound();
    }

    public function test_item_resources_include_absolute_image_urls_fallback_and_pagination_metadata(): void
    {
        config(['filesystems.disks.public.url' => 'http://localhost:8000/storage']);
        Storage::fake('public');
        Storage::disk('public')->put('items/available.jpg', 'image-content');

        $withImage = Item::factory()->create(['name' => 'Available image']);
        $withImage->defaultVariant()->firstOrFail()->images()->create(['image_path' => 'items/available.jpg']);
        $withoutImage = Item::factory()->create(['name' => 'No image']);
        $missingImage = Item::factory()->create(['name' => 'Unavailable image']);
        $missingImage->defaultVariant()->firstOrFail()->images()->create(['image_path' => 'items/missing.jpg']);

        $response = $this->getJson('/api/items?per_page=10')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'category',
                    'description',
                    'price',
                    'image_url',
                    'is_active',
                ]],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'per_page', 'last_page', 'total'],
            ])
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.last_page', 1)
            ->assertJsonPath('meta.total', 3);

        $items = collect($response->json('data'))->keyBy('id');
        $placeholder = asset('images/item-placeholder.svg');
        $this->assertFileExists(public_path('images/item-placeholder.svg'));

        $this->assertSame(
            'http://localhost:8000/storage/items/available.jpg',
            $items[$withImage->id]['image_url'],
        );
        $this->assertSame($placeholder, $items[$withoutImage->id]['image_url']);
        $this->assertSame($placeholder, $items[$missingImage->id]['image_url']);
        foreach ($items as $item) {
            $this->assertIsString($item['category']);
            $this->assertLessThanOrEqual(100, strlen($item['category']));
        }

        $this->getJson("/api/items/{$withoutImage->id}")
            ->assertOk()
            ->assertJsonPath('data.image_url', $placeholder);
    }
}

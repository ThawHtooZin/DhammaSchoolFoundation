<?php

namespace Tests\Feature\Admin;

use App\Models\Item;
use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_is_required_and_limited_to_100_characters(): void
    {
        $admin = $this->managementAccountWith([
            'items.view',
            'items.create',
            'items.update',
        ]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.items.store'), [
            'name' => 'Missing category',
            'category' => '',
            'description' => 'Description',
            'price' => 1000,
        ])->assertSessionHasErrors('category');

        $this->post(route('admin.items.store'), [
            'name' => 'Long category',
            'category' => str_repeat('A', 101),
            'description' => 'Description',
            'price' => 1000,
        ])->assertSessionHasErrors('category');
    }

    public function test_management_account_can_create_view_update_activate_and_deactivate_items(): void
    {
        $admin = $this->managementAccountWith([
            'items.view',
            'items.create',
            'items.update',
            'items.activate',
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.items.index'))->assertOk();
        $this->get(route('admin.items.create'))
            ->assertOk()
            ->assertSee('name="stock_quantity"', false)
            ->assertSee('value="0"', false);
        $response = $this->post(route('admin.items.store'), [
            'name' => 'Foundation Book',
            'category' => 'Clothing',
            'description' => 'A printed learning book.',
            'price' => 9500,
        ])->assertRedirect();
        $item = Item::query()->where('name', 'Foundation Book')->firstOrFail();
        $this->assertTrue($item->is_active);
        $this->assertSame('Clothing', $item->category);
        $this->assertSame(0, $item->stock_quantity);

        $this->get(route('admin.items.show', $item))
            ->assertOk()
            ->assertSee('Clothing')
            ->assertSee('<strong>Available stock:</strong> 0', false)
            ->assertSee('9,500 MMK');
        $this->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('name="stock_quantity"', false)
            ->assertSee('value="0"', false);

        $this->patch(route('admin.items.update', $item), [
            'name' => 'Updated Foundation Book',
            'category' => 'Towels',
            'description' => 'Updated description.',
            'price' => 10000,
            'stock_quantity' => 12,
        ])->assertRedirect(route('admin.items.show', $item));
        $this->assertSame('Updated Foundation Book', $item->fresh()->name);
        $this->assertSame('Towels', $item->fresh()->category);
        $this->assertSame(12, $item->fresh()->stock_quantity);
        $this->get(route('admin.items.index'))
            ->assertOk()
            ->assertSee('<th>Stock</th>', false)
            ->assertSee('12');
        $this->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('value="12"', false);

        $this->post(route('admin.items.activation', $item), ['is_active' => false])
            ->assertRedirect(route('admin.items.show', $item));
        $this->assertFalse($item->fresh()->is_active);
        $this->post(route('admin.items.activation', $item), ['is_active' => true])
            ->assertRedirect(route('admin.items.show', $item));
        $this->assertTrue($item->fresh()->is_active);
    }

    public function test_stock_quantity_must_be_a_non_negative_integer_within_column_range(): void
    {
        $admin = $this->managementAccountWith(['items.create']);
        $this->actingAs($admin, 'management');

        foreach ([-1, 1.5, 4294967296] as $stockQuantity) {
            $this->post(route('admin.items.store'), [
                'name' => 'Invalid stock item',
                'category' => 'Materials',
                'description' => 'Description',
                'price' => 1000,
                'stock_quantity' => $stockQuantity,
            ])->assertSessionHasErrors('stock_quantity');
        }
    }

    public function test_item_mutations_are_hidden_and_denied_without_permissions(): void
    {
        $admin = $this->managementAccountWith(['items.view']);
        $item = Item::factory()->create();
        $this->actingAs($admin, 'management');

        $this->get(route('admin.items.index'))
            ->assertOk()
            ->assertDontSee('Add item');
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Items')
            ->assertDontSee('Payment Methods');
        $this->get(route('admin.items.create'))->assertForbidden();
        $this->post(route('admin.items.activation', $item), ['is_active' => false])->assertForbidden();
    }

    public function test_item_search_and_image_upload_are_supported_with_image_validation(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith([
            'items.view',
            'items.create',
            'items.update',
            'items.activate',
        ]);
        Item::factory()->create(['name' => 'Searchable School Book']);
        Item::factory()->create(['name' => 'Other Material']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.items.index', ['search' => 'School Book']))
            ->assertOk()
            ->assertSee('Searchable School Book')
            ->assertDontSee('Other Material');

        $this->post(route('admin.items.store'), [
            'name' => 'Illustrated Book',
            'category' => 'Clothing',
            'description' => 'A book with a cover image.',
            'price' => 14500,
            'image' => UploadedFile::fake()->image('cover.jpg')->size(5120),
        ])->assertRedirect();

        $item = Item::query()->where('name', 'Illustrated Book')->firstOrFail();
        Storage::disk('public')->assertExists($item->image);

        $this->post(route('admin.items.store'), [
            'name' => 'Oversized Image Item',
            'category' => 'Clothing',
            'description' => 'This image exceeds the upload limit.',
            'price' => 14500,
            'image' => UploadedFile::fake()->image('oversized.jpg')->size(5121),
        ])->assertSessionHasErrors([
            'image' => 'Image must be 5 MB or smaller.',
        ]);

        $this->post(route('admin.items.store'), [
            'name' => 'Invalid Image Item',
            'category' => 'Clothing',
            'description' => 'This upload is not an image.',
            'price' => 1000,
            'image' => UploadedFile::fake()->create('not-image.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('image');
    }

    public function test_item_pages_use_public_image_urls_and_placeholder_for_missing_images(): void
    {
        config(['filesystems.disks.public.url' => 'http://localhost:8000/storage']);
        Storage::fake('public');
        Storage::disk('public')->put('items/available.jpg', 'image-content');

        $available = Item::factory()->create([
            'name' => 'Available image',
            'image' => 'items/available.jpg',
        ]);
        $unavailable = Item::factory()->create([
            'name' => 'Unavailable image',
            'image' => 'items/missing.jpg',
        ]);
        $withoutImage = Item::factory()->create([
            'name' => 'No image',
            'image' => null,
        ]);
        $admin = $this->managementAccountWith(['items.view', 'items.update']);
        $this->actingAs($admin, 'management');

        $placeholder = asset('images/item-placeholder.svg');

        $this->get(route('admin.items.index'))
            ->assertOk()
            ->assertSee('http://localhost:8000/storage/items/available.jpg', false)
            ->assertSee($placeholder, false);

        $this->get(route('admin.items.show', $unavailable))
            ->assertOk()
            ->assertSee($placeholder, false);

        $this->get(route('admin.items.edit', $withoutImage))
            ->assertOk()
            ->assertSee($placeholder, false);

        $this->assertSame('Available image', $available->fresh()->name);
    }

    public function test_item_update_without_replacement_preserves_image_and_invalid_replacements_are_rejected(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/current.jpg', 'existing-image');
        $item = Item::factory()->create(['image' => 'items/current.jpg']);
        $admin = $this->managementAccountWith(['items.view', 'items.create', 'items.update']);
        $this->actingAs($admin, 'management');

        $attributes = [
            'name' => $item->name,
            'category' => $item->category,
            'description' => $item->description,
            'price' => $item->price,
        ];

        $this->patch(route('admin.items.update', $item), $attributes)
            ->assertRedirect(route('admin.items.show', $item));
        $this->assertSame('items/current.jpg', $item->fresh()->image);
        Storage::disk('public')->assertExists('items/current.jpg');

        $this->patch(route('admin.items.update', $item), [
            ...$attributes,
            'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('image');
        $this->assertSame('items/current.jpg', $item->fresh()->image);

        $this->patch(route('admin.items.update', $item), [
            ...$attributes,
            'image' => UploadedFile::fake()->image('replacement.jpg')->size(5120),
        ])->assertRedirect(route('admin.items.show', $item));
        $acceptedImage = $item->fresh()->image;
        $this->assertNotSame('items/current.jpg', $acceptedImage);
        Storage::disk('public')->assertExists($acceptedImage);

        $this->patch(route('admin.items.update', $item), [
            ...$attributes,
            'image' => UploadedFile::fake()->image('oversized.jpg')->size(5121),
        ])->assertSessionHasErrors([
            'image' => 'Image must be 5 MB or smaller.',
        ]);
        $this->assertSame($acceptedImage, $item->fresh()->image);
        Storage::disk('public')->assertExists($acceptedImage);
    }

    /**
     * @param  list<string>  $permissions
     */
    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Item Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'Item Manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}

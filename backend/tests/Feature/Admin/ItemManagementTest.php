<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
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

    public function test_gallery_upload_failure_is_reported_and_keeps_existing_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('items', 'blocked directory');
        Storage::disk('public')->put('existing.jpg', 'existing image');
        $item = Item::factory()->create();
        $image = $item->defaultVariant->images()->create(['image_path' => 'existing.jpg']);
        $admin = $this->managementAccountWith(['items.update']);

        $this->actingAs($admin, 'management')
            ->patch(route('admin.items.update', $item), $this->payload($item->name, $item->category_id, [
                'replace_images' => true,
                'images' => [UploadedFile::fake()->image('back.webp')],
            ]))->assertSessionHasErrors('variants.0.images.0');

        $this->assertModelExists($image);
        Storage::disk('public')->assertExists('existing.jpg');
    }

    public function test_variant_gallery_order_is_saved_for_existing_and_uploaded_images(): void
    {
        Storage::fake('public');
        $item = Item::factory()->create();
        $variant = $item->defaultVariant;
        $first = $variant->images()->create(['image_path' => 'items/first.jpg']);
        $second = $variant->images()->create(['image_path' => 'items/second.jpg']);
        $admin = $this->managementAccountWith(['items.update']);

        $this->actingAs($admin, 'management')
            ->patch(route('admin.items.update', $item), $this->payload($item->name, $item->category_id, [
                'replace_images' => true,
                'keep_image_ids' => [$first->id, $second->id],
                'images' => [UploadedFile::fake()->image('new.jpg')],
                'image_order' => ['upload:0', 'existing:'.$second->id, 'existing:'.$first->id],
            ]))->assertRedirect(route('admin.items.show', $item));

        $images = $variant->images()->get();
        $this->assertCount(3, $images);
        $this->assertSame([$second->id, $first->id], $images->skip(1)->pluck('id')->all());
        $this->assertSame([0, 1, 2], $images->pluck('sort_order')->all());
    }

    public function test_invalid_gallery_order_leaves_existing_images_untouched(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/first.jpg', 'image');
        $item = Item::factory()->create();
        $image = $item->defaultVariant->images()->create(['image_path' => 'items/first.jpg']);
        $admin = $this->managementAccountWith(['items.update']);

        $this->actingAs($admin, 'management')
            ->patch(route('admin.items.update', $item), $this->payload($item->name, $item->category_id, [
                'replace_images' => true,
                'keep_image_ids' => [$image->id],
                'image_order' => ['existing:999999'],
            ]))->assertSessionHasErrors('variants.0.image_order');

        $this->assertModelExists($image);
        Storage::disk('public')->assertExists('items/first.jpg');
    }

    public function test_edit_page_renders_saved_default_variant_and_gallery_without_javascript(): void
    {
        $admin = $this->managementAccountWith(['items.update']);
        $item = Item::factory()->create();
        $variant = $item->variants()->firstOrFail();
        $variant->update(['price' => 3000, 'stock_quantity' => 44]);
        $image = $variant->images()->create(['image_path' => 'items/variants/cover.jpg']);

        $this->actingAs($admin, 'management')
            ->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('Default variant')
            ->assertSee('name="variants[0][price]"', false)
            ->assertSee('value="3000"', false)
            ->assertSee('value="44"', false)
            ->assertSee('name="variants[0][keep_image_ids][]" value="'.$image->id.'"', false)
            ->assertSee('items/variants/cover.jpg', false);
    }

    public function test_edit_page_renders_saved_option_group_fields_without_javascript(): void
    {
        $admin = $this->managementAccountWith(['items.update']);
        $item = Item::factory()->create();
        $item->update(['options' => ['Size' => ['Small' => ['thumbnail_path' => null]]]]);
        $item->defaultVariant->update([
            'option_values' => ['Size' => 'Small'],
            'option_signature' => hash('sha256', '{"Size":"Small"}'),
        ]);

        $this->actingAs($admin, 'management')
            ->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('name="option_groups[0][name]" value="Size"', false)
            ->assertSee('name="option_groups[0][values][0][name]" value="Small"', false)
            ->assertSee('name="variants[0][option_values][Size]" value="Small"', false);
    }

    public function test_category_must_reference_an_existing_record(): void
    {
        $this->actingAs($this->managementAccountWith(['items.create']), 'management');

        $this->post(route('admin.items.store'), $this->payload('Missing category', null))
            ->assertSessionHasErrors('category_id');
        $this->post(route('admin.items.store'), $this->payload('Invalid category', 999))
            ->assertSessionHasErrors('category_id');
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
            ->assertSee('data-variant-builder', false);
        $category = Category::factory()->create(['name' => 'Clothing']);
        $this->post(route('admin.items.store'), $this->payload('Foundation Book', $category->id, ['price' => 9500]))
            ->assertRedirect();
        $item = Item::query()->where('name', 'Foundation Book')->firstOrFail();
        $this->assertTrue($item->is_active);
        $this->assertSame('Clothing', $item->category);
        $this->assertSame(0, $item->stock_quantity);

        $this->get(route('admin.items.show', $item))
            ->assertOk()
            ->assertSee('Clothing')
            ->assertSee('<td>0</td>', false)
            ->assertSee('9,500 MMK');
        $this->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('data-variant-builder', false);

        $newCategory = Category::factory()->create(['name' => 'Towels']);
        $this->patch(route('admin.items.update', $item), $this->payload('Updated Foundation Book', $newCategory->id, [
            'price' => 10000,
            'stock_quantity' => 12,
        ]))->assertRedirect(route('admin.items.show', $item));
        $this->assertSame('Updated Foundation Book', $item->fresh()->name);
        $this->assertSame('Towels', $item->fresh()->category);
        $this->assertSame(12, $item->fresh()->stock_quantity);
        $this->get(route('admin.items.index'))
            ->assertOk()
            ->assertSee('<th>Stock</th>', false)
            ->assertSee('12');
        $this->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertSee('data-variant-builder', false)
            ->assertSee('&quot;stock_quantity&quot;:12', false);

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

        $category = Category::factory()->create();
        foreach ([-1, 1.5, 4294967296] as $stockQuantity) {
            $this->post(route('admin.items.store'), $this->payload('Invalid stock item', $category->id, [
                'stock_quantity' => $stockQuantity,
            ]))->assertSessionHasErrors('variants.0.stock_quantity');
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

        $category = Category::factory()->create();
        $this->post(route('admin.items.store'), $this->payload('Illustrated Book', $category->id, [
            'images' => [UploadedFile::fake()->image('cover.jpg')->size(5120)],
        ]))->assertRedirect();
        $item = Item::query()->where('name', 'Illustrated Book')->firstOrFail();
        Storage::disk('public')->assertExists($item->image);

        $this->post(route('admin.items.store'), $this->payload('Oversized Image Item', $category->id, [
            'images' => [UploadedFile::fake()->image('oversized.jpg')->size(5121)],
        ]))->assertSessionHasErrors([
            'variants.0.images.0' => 'Variant images must be 5 MB or smaller.',
        ]);
        $this->post(route('admin.items.store'), $this->payload('Invalid Image Item', $category->id, [
            'images' => [UploadedFile::fake()->create('not-image.txt', 10, 'text/plain')],
        ]))->assertSessionHasErrors('variants.0.images.0');
    }

    public function test_item_pages_use_public_image_urls_and_placeholder_for_missing_images(): void
    {
        config(['filesystems.disks.public.url' => 'http://localhost:8000/storage']);
        Storage::fake('public');
        Storage::disk('public')->put('items/available.jpg', 'image-content');

        $available = Item::factory()->create(['name' => 'Available image']);
        $available->defaultVariant->images()->create(['image_path' => 'items/available.jpg']);
        $unavailable = Item::factory()->create(['name' => 'Unavailable image']);
        $unavailable->defaultVariant->images()->create(['image_path' => 'items/missing.jpg']);
        $withoutImage = Item::factory()->create(['name' => 'No image']);
        $admin = $this->managementAccountWith(['items.view', 'items.update']);
        $this->actingAs($admin, 'management');

        $placeholder = asset('images/item-placeholder.svg');

        $this->get(route('admin.items.index'))
            ->assertOk()
            ->assertSee('http://localhost:8000/storage/items/available.jpg', false)
            ->assertSee($placeholder, false);

        $this->get(route('admin.items.show', $available))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url('items/available.jpg'), false);
        $this->assertSame($placeholder, $unavailable->imageUrl());
        $this->assertSame($placeholder, $withoutImage->imageUrl());

        $this->assertSame('Available image', $available->fresh()->name);
    }

    public function test_item_update_without_replacement_preserves_image_and_invalid_replacements_are_rejected(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('items/current.jpg', 'existing-image');
        $item = Item::factory()->create();
        $item->defaultVariant->images()->create(['image_path' => 'items/current.jpg']);
        $admin = $this->managementAccountWith(['items.view', 'items.create', 'items.update']);
        $this->actingAs($admin, 'management');

        $uri = route('admin.items.update', $item);
        $payload = fn (array $variant = []): array => $this->payload($item->name, $item->category_id, [
            'price' => $item->price,
            'stock_quantity' => $item->stock_quantity,
            ...$variant,
        ]);
        $this->patch($uri, $payload())->assertRedirect(route('admin.items.show', $item));
        $this->assertSame('items/current.jpg', $item->fresh()->image);
        Storage::disk('public')->assertExists('items/current.jpg');

        $this->patch($uri, $payload([
            'replace_images' => true,
            'images' => [UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain')],
        ]))->assertSessionHasErrors('variants.0.images.0');
        $this->assertSame('items/current.jpg', $item->fresh()->image);

        $this->patch($uri, $payload([
            'replace_images' => true,
            'images' => [UploadedFile::fake()->image('replacement.jpg')->size(5120)],
        ]))->assertRedirect(route('admin.items.show', $item));
        $acceptedImage = $item->fresh()->image;
        $this->assertNotSame('items/current.jpg', $acceptedImage);
        Storage::disk('public')->assertExists($acceptedImage);

        $this->patch($uri, $payload([
            'replace_images' => true,
            'images' => [UploadedFile::fake()->image('oversized.jpg')->size(5121)],
        ]))->assertSessionHasErrors([
            'variants.0.images.0' => 'Variant images must be 5 MB or smaller.',
        ]);
        $this->assertSame($acceptedImage, $item->fresh()->image);
        Storage::disk('public')->assertExists($acceptedImage);
    }

    private function payload(string $name, ?int $categoryId, array $variant = []): array
    {
        return [
            'name' => $name,
            'category_id' => $categoryId,
            'variants' => [[
                'price' => 1000,
                'stock_quantity' => 0,
                'is_default' => true,
                ...$variant,
            ]],
        ];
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

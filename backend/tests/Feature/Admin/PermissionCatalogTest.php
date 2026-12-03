<?php

namespace Tests\Feature\Admin;

use App\Support\PermissionCatalog;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PermissionCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_commerce_permissions_are_valid_and_synchronized_for_management_guard(): void
    {
        PermissionCatalog::validate();
        $this->seed(AdminAccessSeeder::class);

        foreach ([
            'items.view',
            'items.create',
            'items.update',
            'items.activate',
            'orders.view',
            'orders.filter',
            'orders.approve-payment',
            'orders.reject-payment',
            'orders.update-status',
            'payment-methods.view',
            'payment-methods.create',
            'payment-methods.update',
            'payment-methods.activate',
        ] as $permission) {
            $this->assertDatabaseHas('permissions', [
                'name' => $permission,
                'guard_name' => 'management',
            ]);
        }

        $this->assertSame(
            'Items',
            Permission::query()->where('name', 'items.view')->value('module'),
        );
    }
}

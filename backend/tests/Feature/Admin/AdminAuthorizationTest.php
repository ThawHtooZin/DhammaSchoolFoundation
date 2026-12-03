<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_friendly_account_area_labels_without_changing_named_routes(): void
    {
        $role = Role::findOrCreate('Account Area Reviewer', 'management');
        $role->syncPermissions([
            Permission::findOrCreate('users.view', 'management'),
            Permission::findOrCreate('management-accounts.view', 'management'),
        ]);
        $account = ManagementAccount::create([
            'name' => 'Account Area Reviewer',
            'email' => 'account-area-reviewer@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);
        $this->actingAs($account, 'management');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('User Management')
            ->assertSee(route('admin.users.index'))
            ->assertSee('Admin Management')
            ->assertSee(route('admin.management-accounts.index'));

        $this->assertSame('/admin/users', route('admin.users.index', [], false));
        $this->assertSame('/admin/management-accounts', route('admin.management-accounts.index', [], false));
    }

    public function test_missing_permission_hides_sidebar_links_and_actions_and_denies_direct_routes(): void
    {
        $role = Role::findOrCreate('Read Only Role Manager', 'management');
        $permission = Permission::findOrCreate('roles.view', 'management');
        $role->givePermissionTo($permission);
        $account = ManagementAccount::create([
            'name' => 'Read Only Manager',
            'email' => 'read-only@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);
        $this->actingAs($account, 'management');

        $this->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Roles')
            ->assertDontSee('Add role');

        $this->get('/admin/permissions')->assertNotFound();
        $this->post('/admin/permissions', ['name' => 'reports.view'])->assertNotFound();
        $this->patch('/admin/permissions/1', ['name' => 'reports.edit'])->assertNotFound();
        $this->delete('/admin/permissions/1')->assertNotFound();
        $this->post(route('admin.roles.store'), ['name' => 'Unauthorized Role'])
            ->assertForbidden();
    }

    public function test_changed_role_permissions_apply_to_subsequent_requests(): void
    {
        $role = Role::findOrCreate('Changing Role', 'management');
        $account = ManagementAccount::create([
            'name' => 'Changing Manager',
            'email' => 'changing-role@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);
        $this->actingAs($account, 'management');

        $this->get(route('admin.roles.index'))->assertForbidden();

        $role->givePermissionTo(Permission::findOrCreate('roles.view', 'management'));
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $this->get(route('admin.roles.index'))->assertOk();
    }
}

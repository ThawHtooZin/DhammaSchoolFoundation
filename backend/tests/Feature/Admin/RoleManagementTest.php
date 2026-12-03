<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Support\PermissionCatalog;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_can_be_created_updated_and_assigned_permissions(): void
    {
        $this->signInWithPermissions(
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.assign-permissions',
        );
        $permission = Permission::findOrCreate('users.view', 'management');
        Permission::findOrCreate('management-accounts.view', 'management');

        $this->get(route('admin.roles.index'))->assertOk()->assertSee('Roles');
        $this->get(route('admin.roles.create'))->assertOk();
        $this->get(route('admin.roles.create'))
            ->assertSee('selected')
            ->assertSee('Select all')
            ->assertSee('View normal users')
            ->assertSee('User Management')
            ->assertSee('Admin Management')
            ->assertDontSee('users.view');

        $this->post(route('admin.roles.store'), [
            'name' => 'Regional Viewer',
            'permissions' => [$permission->id],
        ])->assertRedirect(route('admin.roles.index'));

        $role = Role::query()->where('name', 'Regional Viewer')->where('guard_name', 'management')->firstOrFail();
        $this->patch(route('admin.roles.update', $role), [
            'name' => 'Regional Manager',
        ])->assertRedirect(route('admin.roles.index'));

        $this->get(route('admin.roles.edit', $role))
            ->assertOk()
            ->assertSee('Assign permissions');

        $this->put(route('admin.roles.permissions.update', $role), [
            'permissions' => [$permission->id],
        ])->assertRedirect(route('admin.roles.edit', $role));

        $this->assertSame('Regional Manager', $role->fresh()->name);
        $this->assertTrue($role->fresh()->hasPermissionTo($permission));
    }

    public function test_permission_catalog_synchronizes_predefined_permissions_and_removes_stale_choices(): void
    {
        PermissionCatalog::validate();
        Permission::findOrCreate('obsolete.permission', 'management');

        (new AdminAccessSeeder())->run();

        $this->assertDatabaseMissing('permissions', [
            'name' => 'obsolete.permission',
            'guard_name' => 'management',
        ]);
        foreach (PermissionCatalog::technicalNames() as $technicalName) {
            $this->assertDatabaseHas('permissions', [
                'name' => $technicalName,
                'guard_name' => 'management',
            ]);
        }
    }

    public function test_role_list_reports_management_account_count_and_assigned_roles_cannot_be_deleted(): void
    {
        $this->signInWithPermissions('roles.view', 'roles.delete');
        $role = Role::findOrCreate('Assigned Role', 'management');
        $account = ManagementAccount::create([
            'name' => 'Assigned Dashboard Account',
            'email' => 'assigned-role@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);

        $this->get(route('admin.roles.index'))
            ->assertOk()
            ->assertViewHas('roles', function ($roles) use ($role): bool {
                return $roles->firstWhere('id', $role->id)?->management_accounts_count === 1;
            });

        $this->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $role->id]);

        $account->removeRole($role);
        $this->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    private function signInWithPermissions(string ...$permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Role Manager', 'management');
        $permissionModels = collect($permissions)
            ->map(fn (string $name) => Permission::findOrCreate($name, 'management'));
        $role->syncPermissions($permissionModels);

        $account = ManagementAccount::create([
            'name' => 'Dashboard Manager',
            'email' => 'role-manager@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);
        $this->actingAs($account, 'management');

        return $account;
    }
}

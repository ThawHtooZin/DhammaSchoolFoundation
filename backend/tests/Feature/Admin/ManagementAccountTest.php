<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManagementAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_manager_can_list_create_and_update_management_accounts(): void
    {
        $this->signInWithPermissions(
            'management-accounts.view',
            'management-accounts.create',
            'management-accounts.update',
            'management-accounts.assign-roles',
        );
        $role = Role::findOrCreate('Content Manager', 'management');

        $this->get(route('admin.management-accounts.index'))
            ->assertOk()
            ->assertSee('Admin Management')
            ->assertSee('Add admin account');
        $this->get(route('admin.management-accounts.create'))
            ->assertOk()
            ->assertSee('Admin Management')
            ->assertSee('Add an admin account');

        $response = $this->post(route('admin.management-accounts.store'), [
            'name' => 'New Manager',
            'email' => 'new-manager@example.com',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ]);

        $account = ManagementAccount::query()->where('email', 'new-manager@example.com')->firstOrFail();
        $response->assertRedirect(route('admin.management-accounts.show', $account));
        $this->assertDatabaseMissing('model_has_roles', [
            'model_id' => $account->id,
            'model_type' => ManagementAccount::class,
        ]);

        $this->put(route('admin.management-accounts.roles.update', $account), [
            'roles' => [$role->id],
        ])->assertRedirect(route('admin.management-accounts.show', $account));

        $this->assertDatabaseHas('model_has_roles', [
            'role_id' => $role->id,
            'model_id' => $account->id,
            'model_type' => ManagementAccount::class,
        ]);
        $this->get(route('admin.management-accounts.show', $account))
            ->assertOk()
            ->assertSee('New Manager');
        $this->get(route('admin.management-accounts.edit', $account))
            ->assertOk()
            ->assertSee('Admin Management');

        $this->patch(route('admin.management-accounts.update', $account), [
            'name' => 'Updated Manager',
            'email' => 'updated-manager@example.com',
        ])->assertRedirect(route('admin.management-accounts.show', $account));

        $this->assertDatabaseHas('management_accounts', [
            'id' => $account->id,
            'name' => 'Updated Manager',
            'email' => 'updated-manager@example.com',
        ]);
    }

    public function test_roles_are_assigned_to_management_accounts_not_normal_users(): void
    {
        $this->signInWithPermissions('management-accounts.assign-roles');
        $role = Role::findOrCreate('Account Editor', 'management');
        $account = ManagementAccount::create([
            'name' => 'Managed Account',
            'email' => 'managed@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $normalUser = User::factory()->create();

        $this->put(route('admin.management-accounts.roles.update', $account), [
            'roles' => [$role->id],
        ])->assertRedirect(route('admin.management-accounts.show', $account));

        $this->assertDatabaseHas('model_has_roles', [
            'role_id' => $role->id,
            'model_id' => $account->id,
            'model_type' => ManagementAccount::class,
        ]);
        $this->assertDatabaseMissing('model_has_roles', [
            'role_id' => $role->id,
            'model_id' => $normalUser->id,
            'model_type' => User::class,
        ]);
    }

    private function signInWithPermissions(string ...$permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Management Account Manager', 'management');
        $permissionModels = collect($permissions)
            ->map(fn (string $name) => Permission::findOrCreate($name, 'management'));
        $role->syncPermissions($permissionModels);

        $account = ManagementAccount::create([
            'name' => 'Dashboard Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);

        $this->actingAs($account, 'management');

        return $account;
    }
}

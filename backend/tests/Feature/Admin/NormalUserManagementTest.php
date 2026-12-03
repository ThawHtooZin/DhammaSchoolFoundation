<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NormalUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_users_can_be_searched_and_filtered_by_registration_date(): void
    {
        $this->signInWithPermissions('users.view');

        User::factory()->create([
            'name' => 'Mya Match',
            'email' => 'mya.match@example.com',
            'created_at' => '2026-01-15 10:00:00',
            'updated_at' => '2026-01-15 10:00:00',
        ]);
        User::factory()->create([
            'name' => 'Mya Outside Range',
            'email' => 'mya.outside@example.com',
            'created_at' => '2026-02-15 10:00:00',
            'updated_at' => '2026-02-15 10:00:00',
        ]);
        User::factory()->create([
            'name' => 'Another Match',
            'email' => 'another@example.com',
            'created_at' => '2026-01-20 10:00:00',
            'updated_at' => '2026-01-20 10:00:00',
        ]);

        $this->get(route('admin.users.index', [
            'search' => 'Mya',
            'registered_from' => '2026-01-01',
            'registered_to' => '2026-01-31',
        ]))
            ->assertOk()
            ->assertSee('User Management')
            ->assertSee('Mya Match')
            ->assertDontSee('Mya Outside Range')
            ->assertDontSee('Another Match');
    }

    public function test_normal_user_can_be_viewed_and_edited_without_role_assignment(): void
    {
        $this->signInWithPermissions('users.view', 'users.update');
        $user = User::factory()->create([
            'name' => 'Before Edit',
            'email' => 'before@example.com',
        ]);

        $this->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee('Before Edit');

        $this->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Before Edit')
            ->assertDontSee('Assign role');

        $this->patch(route('admin.users.update', $user), [
            'name' => 'After Edit',
            'email' => 'after@example.com',
        ])->assertRedirect(route('admin.users.show', $user));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'After Edit',
            'email' => 'after@example.com',
        ]);
        $this->assertDatabaseMissing('model_has_roles', [
            'model_id' => $user->id,
            'model_type' => User::class,
        ]);
    }

    private function signInWithPermissions(string ...$permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Normal User Manager', 'management');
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

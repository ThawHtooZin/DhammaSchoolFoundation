<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\User;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManagementAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_credentials_cannot_authenticate_the_management_guard(): void
    {
        $user = User::factory()->create([
            'email' => 'public@example.com',
            'password' => 'a-correct-password',
        ]);

        $this->post(route('admin.login'), [
            'email' => $user->email,
            'password' => 'a-correct-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('management');
        $this->assertGuest('web');
    }

    public function test_management_accounts_can_sign_in_and_access_permitted_routes(): void
    {
        $permission = Permission::findOrCreate('users.view', 'management');
        $role = Role::findOrCreate('User Viewer', 'management');
        $role->givePermissionTo($permission);

        $account = ManagementAccount::create([
            'name' => 'Dashboard Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $account->assignRole($role);

        $this->post(route('admin.login'), [
            'email' => $account->email,
            'password' => 'a-correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($account, 'management');
        $this->get(route('admin.users.index'))->assertOk();
    }

    public function test_management_accounts_can_sign_out(): void
    {
        $account = ManagementAccount::create([
            'name' => 'Dashboard Admin',
            'email' => 'logout@example.com',
            'password' => Hash::make('a-correct-password'),
        ]);
        $this->actingAs($account, 'management');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('management');
    }

    public function test_normal_user_session_is_redirected_from_dashboard_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->get(route('admin.users.index'))
            ->assertRedirect(route('admin.login'));

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertGuest('management');
    }

    public function test_published_migrations_create_a_separate_management_account_table(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('management_accounts'));
        $this->assertFalse(Schema::hasTable('staff'));
        $this->assertFalse(Schema::hasColumn('users', 'role'));
        $this->assertTrue(Schema::hasTable('permissions'));
        $this->assertTrue(Schema::hasColumn('permissions', 'module'));
        $this->assertTrue(Schema::hasColumn('permissions', 'description'));
    }

    public function test_admin_access_seeder_creates_authorization_data_without_accounts(): void
    {
        Artisan::call('db:seed', ['--class' => AdminAccessSeeder::class]);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('management_accounts', 0);
        $this->assertDatabaseHas('roles', [
            'name' => 'Administrator',
            'guard_name' => 'management',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'users.view',
            'guard_name' => 'management',
            'module' => 'User Management',
        ]);
    }

    public function test_staff_table_rename_preserves_existing_account_records(): void
    {
        $migration = require database_path('migrations/2026_12_03_000000_rename_staff_to_management_accounts.php');

        $migration->down();

        \Illuminate\Support\Facades\DB::table('staff')->insert([
            'name' => 'Legacy Staff',
            'email' => 'legacy@example.com',
            'password' => 'existing-hash',
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration->up();

        $this->assertDatabaseHas('management_accounts', [
            'name' => 'Legacy Staff',
            'email' => 'legacy@example.com',
            'password' => 'existing-hash',
        ]);
        $this->assertFalse(Schema::hasTable('staff'));
    }
}

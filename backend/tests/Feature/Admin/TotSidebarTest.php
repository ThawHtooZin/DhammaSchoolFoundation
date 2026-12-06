<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TotSidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_tot_sidebar_group_shows_only_the_grade_link_for_grade_view_permission(): void
    {
        $admin = $this->managementAccountWith(['tot-grades.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.tot.grades.index'))
            ->assertOk()
            ->assertSee('ToT Management')
            ->assertSee('ToT Grades')
            ->assertDontSee('ToT Lessons')
            ->assertSee('class="active"', false);
    }

    public function test_tot_sidebar_group_shows_only_the_lesson_link_for_lesson_view_permission(): void
    {
        $admin = $this->managementAccountWith(['tot-lessons.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.tot.lessons.index'))
            ->assertOk()
            ->assertSee('ToT Management')
            ->assertSee('ToT Lessons')
            ->assertDontSee('ToT Grades')
            ->assertSee('class="active"', false);
    }

    public function test_tot_sidebar_group_is_hidden_without_either_view_permission(): void
    {
        $admin = $this->managementAccountWith(['users.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee('ToT Management')
            ->assertDontSee('ToT Grades')
            ->assertDontSee('ToT Lessons');
    }

    public function test_tot_sidebar_group_shows_both_links_when_both_view_permissions_are_granted(): void
    {
        $admin = $this->managementAccountWith(['tot-grades.view', 'tot-lessons.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.tot.lessons.index'))
            ->assertOk()
            ->assertSee('ToT Management')
            ->assertSee('ToT Grades')
            ->assertSee('ToT Lessons');
    }

    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('ToT Sidebar '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'ToT Sidebar',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}

<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\TotGrade;
use App\Models\TotLesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TotAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_permission_cannot_publish_or_reorder_grades_or_lessons(): void
    {
        $admin = $this->managementAccountWith([
            'tot-grades.update',
            'tot-lessons.update',
        ]);
        $this->actingAs($admin, 'management');
        [$grade, $lesson] = $this->createGradeAndLesson();

        $this->patch(route('admin.tot.grades.update', $grade), [
            'section' => 'primary',
            'title' => 'Updated grade',
            'sort_order' => 42,
            'is_published' => false,
        ])->assertRedirect();
        $this->assertDatabaseHas('tot_grades', [
            'id' => $grade->id,
            'title' => 'Updated grade',
            'sort_order' => 0,
            'is_published' => true,
        ]);
        $this->post(route('admin.tot.grades.publication', $grade), ['is_published' => false])->assertForbidden();
        $this->post(route('admin.tot.grades.reorder', $grade), ['sort_order' => 42])->assertForbidden();

        $this->patch(route('admin.tot.lessons.update', $lesson), [
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Updated lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'sort_order' => 42,
            'is_published' => false,
        ])->assertRedirect();
        $this->assertDatabaseHas('tot_lessons', [
            'id' => $lesson->id,
            'title' => 'Updated lesson',
            'sort_order' => 0,
            'is_published' => true,
        ]);
        $this->post(route('admin.tot.lessons.publication', $lesson), ['is_published' => false])->assertForbidden();
        $this->post(route('admin.tot.lessons.reorder', $lesson), ['sort_order' => 42])->assertForbidden();
    }

    public function test_publish_and_reorder_controls_are_hidden_without_their_permissions(): void
    {
        $admin = $this->managementAccountWith(['tot-grades.view', 'tot-lessons.view']);
        $this->actingAs($admin, 'management');
        [$grade, $lesson] = $this->createGradeAndLesson();

        $this->get(route('admin.tot.grades.show', $grade))
            ->assertOk()
            ->assertDontSee(route('admin.tot.grades.publication', $grade), false)
            ->assertDontSee(route('admin.tot.grades.reorder', $grade), false)
            ->assertDontSee('Update order');
        $this->get(route('admin.tot.lessons.show', $lesson))
            ->assertOk()
            ->assertDontSee(route('admin.tot.lessons.publication', $lesson), false)
            ->assertDontSee(route('admin.tot.lessons.reorder', $lesson), false)
            ->assertDontSee('Update order');
    }

    public function test_publish_and_reorder_permissions_authorize_only_their_actions(): void
    {
        $admin = $this->managementAccountWith([
            'tot-grades.publish',
            'tot-grades.reorder',
            'tot-lessons.publish',
            'tot-lessons.reorder',
        ]);
        $this->actingAs($admin, 'management');
        [$grade, $lesson] = $this->createGradeAndLesson();

        $this->post(route('admin.tot.grades.publication', $grade), ['is_published' => false])->assertRedirect();
        $this->post(route('admin.tot.grades.reorder', $grade), ['sort_order' => 7])->assertRedirect();
        $this->post(route('admin.tot.lessons.publication', $lesson), ['is_published' => false])->assertRedirect();
        $this->post(route('admin.tot.lessons.reorder', $lesson), ['sort_order' => 7])->assertRedirect();
        $this->assertDatabaseHas('tot_grades', ['id' => $grade->id, 'is_published' => false, 'sort_order' => 7]);
        $this->assertDatabaseHas('tot_lessons', ['id' => $lesson->id, 'is_published' => false, 'sort_order' => 7]);
        $this->patch(route('admin.tot.grades.update', $grade), [])->assertForbidden();
        $this->patch(route('admin.tot.lessons.update', $lesson), [])->assertForbidden();
    }

    private function createGradeAndLesson(): array
    {
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'Grade 1',
            'is_published' => true,
        ]);
        $lesson = TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Lesson 1',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => true,
        ]);

        return [$grade, $lesson];
    }

    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('ToT Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'ToT Manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}

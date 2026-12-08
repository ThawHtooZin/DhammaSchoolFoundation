<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\TotGrade;
use App\Models\TotLesson;
use App\Support\TotMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TotManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_manage_grades_and_uses_permission_checks(): void
    {
        $admin = $this->managementAccountWith([
            'tot-grades.view', 'tot-grades.create', 'tot-grades.update',
            'tot-grades.publish', 'tot-grades.delete', 'tot-grades.reorder',
        ]);
        Storage::fake('public');
        $this->actingAs($admin, 'management');

        $this->get(route('admin.tot.grades.index'))->assertOk();
        $this->post(route('admin.tot.grades.store'), [
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Primary lessons',
            'sort_order' => 1,
            'is_published' => '1',
            'thumbnail_file' => UploadedFile::fake()->image('course.jpg'),
        ])->assertRedirect();

        $grade = TotGrade::query()->where('title', 'KG')->firstOrFail();
        $this->get(route('admin.tot.grades.show', $grade))->assertOk();
        $this->patch(route('admin.tot.grades.update', $grade), [
            'section' => 'primary',
            'title' => 'Updated KG',
            'description' => 'Updated',
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect();

        $grade->refresh();
        $this->assertSame('Updated KG', $grade->title);

        TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Lesson 1',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => true,
        ]);
        $this->delete(route('admin.tot.grades.destroy', $grade))
            ->assertRedirect()
            ->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('tot_grades', ['id' => $grade->id]);
    }

    public function test_grade_and_lesson_fields_are_validated(): void
    {
        $admin = $this->managementAccountWith([
            'tot-grades.create', 'tot-lessons.create',
        ]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.tot.grades.store'), [
            'section' => 'unknown',
            'title' => '',
        ])->assertSessionHasErrors(['section', 'title']);

        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'is_published' => true,
        ]);
        $this->post(route('admin.tot.lessons.store'), [
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Invalid lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://evil.example/watch?v=abcd1234',
        ])->assertSessionHasErrors(['youtube_url']);
    }

    public function test_kg_grade_can_be_created_without_a_grade_number_and_lesson_numbers_remain_unique(): void
    {
        $admin = $this->managementAccountWith([
            'tot-grades.create', 'tot-lessons.create',
        ]);
        $this->actingAs($admin, 'management');

        $this->assertFalse(Schema::hasColumn('tot_grades', 'grade_number'));
        $this->get(route('admin.tot.grades.create'))
            ->assertOk()
            ->assertSee('for="title"', false)
            ->assertDontSee('grade_number');
        $this->post(route('admin.tot.grades.store'), [
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Kindergarten',
            'thumbnail_file' => UploadedFile::fake()->image('kg.jpg'),
        ])->assertRedirect();
        $grade = TotGrade::query()->where('title', 'KG')->firstOrFail();
        $this->assertSame('Kindergarten', $grade->description);

        TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Lesson 1',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => true,
        ]);
        $this->post(route('admin.tot.lessons.store'), [
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Duplicate lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/efgh5678',
        ])->assertSessionHasErrors(['lesson_number']);
    }

    public function test_grade_search_uses_title_and_listing_orders_by_section_then_sort_order(): void
    {
        $admin = $this->managementAccountWith(['tot-grades.view']);
        $this->actingAs($admin, 'management');
        TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'sort_order' => 2,
            'is_published' => true,
        ]);
        TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'Early Learning',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        TotGrade::query()->create([
            'section' => 'middle',
            'title' => 'Middle One',
            'sort_order' => 0,
            'is_published' => true,
        ]);

        $this->get(route('admin.tot.grades.index'))
            ->assertOk()
            ->assertSeeInOrder(['Early Learning', 'KG', 'Middle One'])
            ->assertDontSee('Grade number');
        $this->get(route('admin.tot.grades.index', ['search' => 'KG']))
            ->assertOk()
            ->assertSee('KG')
            ->assertDontSee('Early Learning')
            ->assertDontSee('Middle One');
    }

    public function test_collection_entry_pages_and_course_queries_are_scoped(): void
    {
        $admin = $this->managementAccountWith(['tot-grades.view', 'tot-grades.create', 'tot-grades.update', 'tot-lessons.view', 'tot-lessons.create']);
        $this->actingAs($admin, 'management');
        $student = TotGrade::query()->create(['collection' => 'student', 'section' => 'primary', 'title' => 'Student Course']);
        $teacher = TotGrade::query()->create(['collection' => 'teacher', 'section' => 'primary', 'title' => 'Teacher Course']);

        $this->get(route('admin.tot.student.index'))->assertOk()->assertSee('Student Course')->assertDontSee('Teacher Course');
        $this->get(route('admin.tot.teacher.index'))->assertOk()->assertSee('Teacher Course')->assertDontSee('Student Course');
        $this->get(route('admin.tot.grades.index', ['collection' => 'student']))->assertOk()->assertSee('Student Course')->assertDontSee('Teacher Course');
        $this->get(route('admin.tot.grades.show', ['grade' => $teacher, 'collection' => 'student']))->assertNotFound();
        $this->post(route('admin.tot.lessons.store', ['collection' => 'student']), [
            'tot_grade_id' => $teacher->id,
            'lesson_number' => 1,
            'title' => 'Wrong collection lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
        ])->assertSessionHasErrors('tot_grade_id');
        $this->assertDatabaseMissing('tot_lessons', ['title' => 'Wrong collection lesson']);
        $this->assertDatabaseHas('tot_grades', ['id' => $student->id, 'collection' => 'student']);
    }

    public function test_course_thumbnail_is_uploaded_and_preserved_when_edit_has_no_replacement(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith(['tot-grades.create', 'tot-grades.update']);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.tot.grades.store'), [
            'section' => 'primary',
            'title' => 'Thumbnail Course',
            'thumbnail_file' => UploadedFile::fake()->image('course.jpg'),
        ])->assertRedirect();
        $course = TotGrade::query()->where('title', 'Thumbnail Course')->firstOrFail();
        $this->assertNotNull($course->thumbnail_path);
        Storage::disk('public')->assertExists($course->thumbnail_path);

        $path = $course->thumbnail_path;
        $this->patch(route('admin.tot.grades.update', $course), [
            'section' => 'primary',
            'title' => 'Thumbnail Course Updated',
        ])->assertRedirect();
        $this->assertSame($path, $course->fresh()->thumbnail_path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_grade_number_migration_preserves_existing_grade_content(): void
    {
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Kindergarten',
            'sort_order' => 8,
            'is_published' => false,
        ]);
        $migration = require database_path('migrations/2026_12_06_130200_remove_grade_number_from_tot_grades_table.php');

        $migration->down();
        $this->assertTrue(Schema::hasColumn('tot_grades', 'grade_number'));
        $this->assertDatabaseHas('tot_grades', [
            'id' => $grade->id,
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Kindergarten',
            'sort_order' => 8,
            'is_published' => false,
        ]);

        $migration->up();
        $this->assertFalse(Schema::hasColumn('tot_grades', 'grade_number'));
        $this->assertDatabaseHas('tot_grades', [
            'id' => $grade->id,
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Kindergarten',
            'sort_order' => 8,
            'is_published' => false,
        ]);
    }

    public function test_video_upload_validation_and_media_preservation_and_replacement(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith(['tot-lessons.create', 'tot-lessons.update']);
        $this->actingAs($admin, 'management');
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'is_published' => true,
        ]);

        $base = [
            'tot_grade_id' => $grade->id,
            'title' => 'Uploaded lesson',
            'media_type' => 'video_upload',
        ];
        $this->post(route('admin.tot.lessons.store'), $base + [
            'lesson_number' => 1,
            'video_file' => UploadedFile::fake()->create('invalid.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors(['video_file']);
        $this->post(route('admin.tot.lessons.store'), $base + [
            'lesson_number' => 2,
            'video_file' => UploadedFile::fake()->create(
                'oversized.mp4',
                TotMedia::maximumUploadKilobytes() + 1,
                'video/mp4',
            ),
        ])->assertSessionHasErrors(['video_file']);

        $this->post(route('admin.tot.lessons.store'), $base + [
            'lesson_number' => 3,
            'video_file' => UploadedFile::fake()->create('lesson.mp4', 10, 'video/mp4'),
        ])->assertRedirect();
        $lesson = TotLesson::query()->where('lesson_number', 3)->firstOrFail();
        $originalPath = $lesson->video_path;
        Storage::disk('public')->assertExists($originalPath);

        $update = [
            'tot_grade_id' => $grade->id,
            'lesson_number' => 3,
            'title' => 'Uploaded lesson',
            'media_type' => 'video_upload',
        ];
        $this->patch(route('admin.tot.lessons.update', $lesson), $update)->assertRedirect();
        $this->assertSame($originalPath, $lesson->fresh()->video_path);
        Storage::disk('public')->assertExists($originalPath);

        $this->patch(route('admin.tot.lessons.update', $lesson), $update + [
            'video_file' => UploadedFile::fake()->create('replacement.webm', 10, 'video/webm'),
        ])->assertRedirect();
        $replacementPath = $lesson->fresh()->video_path;
        $this->assertNotSame($originalPath, $replacementPath);
        Storage::disk('public')->assertMissing($originalPath);
        Storage::disk('public')->assertExists($replacementPath);
    }

    public function test_lesson_index_uses_dashboard_styles_and_controls_in_the_rendered_page(): void
    {
        $admin = $this->managementAccountWith(['tot-lessons.view', 'tot-lessons.create']);
        $this->actingAs($admin, 'management');

        $response = $this->get(route('admin.tot.lessons.index'))
            ->assertOk()
            ->assertSee('--dsf-green: #126B36', false)
            ->assertSee('class="page-heading"', false)
            ->assertSee('Manage lesson content and media.')
            ->assertSee('class="button button-primary"', false)
            ->assertSee('class="filter-row"', false)
            ->assertSee('class="form-control"', false)
            ->assertSee('class="table-wrap"', false)
            ->assertSee('id="lesson-search"', false);
    }

    public function test_lesson_forms_show_only_the_selected_media_source(): void
    {
        $admin = $this->managementAccountWith(['tot-lessons.create', 'tot-lessons.update']);
        $this->actingAs($admin, 'management');
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'is_published' => true,
        ]);
        $lesson = TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'YouTube lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://www.youtube.com/embed/abcd1234',
            'is_published' => true,
        ]);

        $createResponse = $this->get(route('admin.tot.lessons.create'))->assertOk();
        $createResponse->assertSee('data-media-field="video_upload" data-requires-video="true"', false);
        $this->assertMatchesRegularExpression(
            '/data-media-field="youtube"\s+hidden\s*>/',
            $createResponse->getContent(),
        );

        $editResponse = $this->get(route('admin.tot.lessons.edit', $lesson))->assertOk();
        $this->assertMatchesRegularExpression(
            '/data-media-field="video_upload" data-requires-video="true"\s+hidden\s*>/',
            $editResponse->getContent(),
        );
        $editResponse->assertSee('data-media-field="youtube"', false)
            ->assertSee('value="https://www.youtube.com/embed/abcd1234"', false);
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

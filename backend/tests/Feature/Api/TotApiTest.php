<?php

namespace Tests\Feature\Api;

use App\Models\TotGrade;
use App\Models\TotLesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TotApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sections_and_published_grade_listing(): void
    {
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'description' => 'Primary lessons',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        TotGrade::query()->create([
            'section' => 'high',
            'title' => 'Hidden Grade',
            'sort_order' => 1,
            'is_published' => false,
        ]);
        TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Lesson 1',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->getJson('/api/tot/sections')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonPath('0.value', 'primary');

        $this->getJson('/api/tot/grades')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonMissing(['title' => 'Hidden Grade'])
            ->assertJsonPath('data.0.title', 'KG')
            ->assertJsonPath('data.0.lesson_count', 1)
            ->assertJsonMissingPath('data.0.grade_number');

        $this->getJson("/api/tot/grades/{$grade->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'KG')
            ->assertJsonMissingPath('data.grade_number')
            ->assertJsonPath('data.lessons.0.title', 'Lesson 1');
    }

    public function test_grade_collection_searches_by_title_and_orders_by_sort_order(): void
    {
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

        $this->getJson('/api/tot/grades')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Early Learning')
            ->assertJsonPath('data.1.title', 'KG')
            ->assertJsonPath('data.2.title', 'Middle One')
            ->assertJsonMissingPath('data.0.grade_number');
        $this->getJson('/api/tot/grades?search=KG')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'KG');
    }

    public function test_unpublished_and_missing_content_is_not_public(): void
    {
        $hiddenGrade = TotGrade::query()->create([
            'section' => 'middle',
            'title' => 'Hidden',
            'is_published' => false,
        ]);
        $hiddenLesson = TotLesson::query()->create([
            'tot_grade_id' => $hiddenGrade->id,
            'lesson_number' => 1,
            'title' => 'Hidden lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => true,
        ]);

        $this->getJson("/api/tot/grades/{$hiddenGrade->id}")->assertNotFound();
        $this->getJson("/api/tot/lessons/{$hiddenLesson->id}")->assertNotFound();
        $this->getJson('/api/tot/grades/999999')->assertNotFound();
    }

    public function test_unpublished_lessons_are_excluded_from_public_grade_and_lesson_routes(): void
    {
        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'is_published' => true,
        ]);
        $lesson = TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'Unpublished lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => false,
        ]);

        $this->getJson("/api/tot/grades/{$grade->id}")
            ->assertOk()
            ->assertJsonCount(0, 'data.lessons');
        $this->getJson("/api/tot/lessons/{$lesson->id}")->assertNotFound();
    }

    public function test_lesson_detail_normalizes_youtube_and_uploaded_video_url_is_safe(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tot-lessons/sample.mp4', 'video');

        $grade = TotGrade::query()->create([
            'section' => 'primary',
            'title' => 'KG',
            'is_published' => true,
        ]);
        $youtube = TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 1,
            'title' => 'YouTube lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://www.youtube.com/watch?v=abcd1234',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        $uploaded = TotLesson::query()->create([
            'tot_grade_id' => $grade->id,
            'lesson_number' => 2,
            'title' => 'Uploaded lesson',
            'media_type' => 'video_upload',
            'video_path' => 'tot-lessons/sample.mp4',
            'sort_order' => 2,
            'is_published' => true,
        ]);

        $this->getJson("/api/tot/lessons/{$youtube->id}")
            ->assertOk()
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube.com/embed/abcd1234')
            ->assertJsonPath('data.next_lesson.id', $uploaded->id)
            ->assertJsonPath('data.position', 1);

        $this->getJson("/api/tot/lessons/{$uploaded->id}")
            ->assertOk()
            ->assertJsonPath('data.video_url', url('/storage/tot-lessons/sample.mp4'))
            ->assertJsonPath('data.previous_lesson.id', $youtube->id);
    }

    public function test_student_and_teacher_collections_are_isolated_on_lists_and_details(): void
    {
        $student = TotGrade::query()->create(['collection' => 'student', 'section' => 'primary', 'title' => 'Student course', 'is_published' => true]);
        $teacher = TotGrade::query()->create(['collection' => 'teacher', 'section' => 'primary', 'title' => 'Teacher course', 'is_published' => true]);
        $lesson = TotLesson::query()->create([
            'tot_grade_id' => $teacher->id,
            'lesson_number' => 1,
            'title' => 'Teacher lesson',
            'media_type' => 'youtube',
            'youtube_url' => 'https://youtu.be/abcd1234',
            'is_published' => true,
        ]);

        $this->getJson('/api/tot/grades')->assertOk()->assertJsonFragment(['title' => 'Student course'])->assertJsonMissing(['title' => 'Teacher course']);
        $this->getJson('/api/tot/grades?collection=teacher')->assertOk()->assertJsonFragment(['title' => 'Teacher course'])->assertJsonMissing(['title' => 'Student course']);
        $this->getJson("/api/tot/grades/{$teacher->id}")->assertNotFound();
        $this->getJson("/api/tot/grades/{$student->id}?collection=teacher")->assertNotFound();
        $this->getJson("/api/tot/lessons/{$lesson->id}")->assertNotFound();
        $this->getJson("/api/tot/lessons/{$lesson->id}?collection=teacher")->assertOk()->assertJsonPath('data.title', 'Teacher lesson');
    }
}

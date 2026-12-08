<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TotGradeDetailResource;
use App\Http\Resources\TotGradeResource;
use App\Http\Resources\TotLessonDetailResource;
use App\Http\Resources\TotLessonResource;
use App\Models\TotGrade;
use App\Models\TotLesson;
use App\Support\TotSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TotController extends Controller
{
    public function sections()
    {
        return response()->json(TotSection::all());
    }

    public function grades(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'collection' => ['nullable', 'in:student,teacher'],
            'section' => ['nullable', 'in:primary,middle,high'],
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $collection = $request->input('collection', 'student');
        $grades = TotGrade::query()
            ->where('collection', $collection)
            ->where('is_published', true)
            ->when($request->filled('section'), fn ($query) => $query->where('section', $request->string('section')->toString()))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where('title', 'like', "%{$search}%");
            })
            ->orderByRaw("CASE section WHEN 'primary' THEN 1 WHEN 'middle' THEN 2 WHEN 'high' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate((int) $request->input('per_page', 15))
            ->withQueryString();

        return TotGradeResource::collection($grades);
    }

    public function grade(Request $request, TotGrade $grade): TotGradeDetailResource
    {
        abort_unless((bool) $grade->is_published && $grade->collection === $this->collection($request), 404);

        return new TotGradeDetailResource($grade);
    }

    public function gradeLessons(Request $request, TotGrade $grade): AnonymousResourceCollection
    {
        abort_unless((bool) $grade->is_published && $grade->collection === $this->collection($request), 404);

        $lessons = $grade->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('lesson_number')
            ->paginate(50);

        return TotLessonResource::collection($lessons);
    }

    public function lesson(Request $request, TotLesson $lesson): TotLessonDetailResource
    {
        abort_unless((bool) $lesson->is_published, 404);
        $lesson->load('grade');
        abort_unless((bool) $lesson->grade?->is_published && $lesson->grade?->collection === $this->collection($request), 404);

        return new TotLessonDetailResource($lesson);
    }

    private function collection(Request $request): string
    {
        $collection = $request->query('collection', 'student');
        abort_unless(in_array($collection, ['student', 'teacher'], true), 404);

        return $collection;
    }
}

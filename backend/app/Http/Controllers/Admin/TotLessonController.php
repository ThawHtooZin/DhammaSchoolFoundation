<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTotLessonRequest;
use App\Http\Requests\Admin\UpdateTotLessonRequest;
use App\Models\TotGrade;
use App\Models\TotLesson;
use App\Support\YouTubeUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class TotLessonController extends Controller
{
    public function index(Request $request): View
    {
        $collection = $this->collection($request);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tot_grade_id' => ['nullable', 'integer', 'exists:tot_grades,id'],
        ]);
        $lessons = TotLesson::query()->whereHas('grade', fn ($query) => $query->where('collection', $collection))
            ->with('grade')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($filters['tot_grade_id'] ?? null, fn ($query, int $gradeId) => $query->where('tot_grade_id', $gradeId))
            ->orderBy('tot_grade_id')
            ->orderBy('sort_order')
            ->orderBy('lesson_number')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tot.lessons.index', [
            'lessons' => $lessons,
            'filters' => $filters,
            'grades' => TotGrade::query()->where('collection', $collection)->orderBy('title')->get(),
            'collection' => $collection,
        ]);
    }

    public function create(Request $request): View
    {
        $collection = $this->collection($request);
        $selectedGrade = $request->integer('tot_grade_id');

        return view('admin.tot.lessons.create', [
            'grades' => TotGrade::query()->where('collection', $collection)->orderBy('title')->get(),
            'selectedGrade' => $selectedGrade ?: null,
            'collection' => $collection,
        ]);
    }

    public function store(StoreTotLessonRequest $request): RedirectResponse
    {
        $collection = $this->collection($request);
        $attributes = $request->safe()->except(['video_file']);
        if ($request->input('media_type') === 'video_upload') {
            $attributes['video_path'] = $this->storeVideo($request);
            $attributes['youtube_url'] = null;
        } else {
            $attributes['youtube_url'] = YouTubeUrl::normalize((string) $request->input('youtube_url'));
            $attributes['video_path'] = null;
        }

        $lesson = TotLesson::query()->create($attributes);

        return redirect()->route('admin.tot.lessons.show', ['lesson' => $lesson, 'collection' => $collection])->with('success', 'ToT lesson created.');
    }

    public function show(TotLesson $lesson, Request $request): View
    {
        $collection = $this->collection($request);
        abort_unless($lesson->grade()->where('collection', $collection)->exists(), 404);
        $lesson->load('grade');

        return view('admin.tot.lessons.show', compact('lesson', 'collection'));
    }

    public function edit(TotLesson $lesson, Request $request): View
    {
        $collection = $this->collection($request);
        abort_unless($lesson->grade()->where('collection', $collection)->exists(), 404);
        $lesson->load('grade');

        return view('admin.tot.lessons.edit', [
            'lesson' => $lesson,
            'grades' => TotGrade::query()->where('collection', $collection)->orderBy('title')->get(),
            'collection' => $collection,
        ]);
    }

    public function update(UpdateTotLessonRequest $request, TotLesson $lesson): RedirectResponse
    {
        $collection = $this->collection($request);
        abort_unless($lesson->grade()->where('collection', $collection)->exists(), 404);
        $attributes = $request->safe()->except(['video_file']);
        $oldPath = $lesson->video_path;

        if ($request->input('media_type') === 'video_upload') {
            $attributes['video_path'] = $request->hasFile('video_file') ? $this->storeVideo($request) : $oldPath;
            $attributes['youtube_url'] = null;
        } else {
            $attributes['youtube_url'] = YouTubeUrl::normalize((string) $request->input('youtube_url'));
            $attributes['video_path'] = null;
        }

        $lesson->update($attributes);

        if ($oldPath && $oldPath !== $lesson->video_path
            && Storage::disk('public')->exists($oldPath)
            && ! Storage::disk('public')->delete($oldPath)) {
            throw new RuntimeException('The replaced ToT video could not be removed.');
        }

        return redirect()->route('admin.tot.lessons.show', ['lesson' => $lesson, 'collection' => $collection])->with('success', 'ToT lesson updated.');
    }

    public function updateStatus(Request $request, TotLesson $lesson): RedirectResponse
    {
        abort_unless($lesson->grade()->where('collection', $this->collection($request))->exists(), 404);
        $request->validate(['is_published' => ['required', 'boolean']]);
        $lesson->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', 'ToT lesson publication updated.');
    }

    public function reorder(Request $request, TotLesson $lesson): RedirectResponse
    {
        abort_unless($lesson->grade()->where('collection', $this->collection($request))->exists(), 404);
        $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $lesson->update(['sort_order' => (int) $request->input('sort_order')]);

        return back()->with('success', 'ToT lesson reordered.');
    }

    public function destroy(TotLesson $lesson, Request $request): RedirectResponse
    {
        $collection = $this->collection($request);
        abort_unless($lesson->grade()->where('collection', $collection)->exists(), 404);
        $oldPath = $lesson->video_path;
        if ($oldPath
            && Storage::disk('public')->exists($oldPath)
            && ! Storage::disk('public')->delete($oldPath)) {
            throw new RuntimeException('The ToT video could not be removed.');
        }
        $lesson->delete();

        return redirect()->route('admin.tot.lessons.index', ['collection' => $collection])->with('success', 'ToT lesson deleted.');
    }

    private function storeVideo(StoreTotLessonRequest|UpdateTotLessonRequest $request): string
    {
        $path = $request->file('video_file')->store('tot-lessons', 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The ToT video could not be stored.');
        }

        return $path;
    }

    private function collection(Request $request): string
    {
        $collection = $request->route('collection') ?? $request->query('collection', 'student');
        abort_unless(in_array($collection, ['student', 'teacher'], true), 404);
        return $collection;
    }
}

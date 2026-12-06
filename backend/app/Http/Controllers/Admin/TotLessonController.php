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
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tot_grade_id' => ['nullable', 'integer', 'exists:tot_grades,id'],
        ]);
        $lessons = TotLesson::query()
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
            'grades' => TotGrade::query()->orderBy('title')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $selectedGrade = $request->integer('tot_grade_id');

        return view('admin.tot.lessons.create', [
            'grades' => TotGrade::query()->orderBy('title')->get(),
            'selectedGrade' => $selectedGrade ?: null,
        ]);
    }

    public function store(StoreTotLessonRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except(['video_file']);
        if ($request->input('media_type') === 'video_upload') {
            $attributes['video_path'] = $this->storeVideo($request);
            $attributes['youtube_url'] = null;
        } else {
            $attributes['youtube_url'] = YouTubeUrl::normalize((string) $request->input('youtube_url'));
            $attributes['video_path'] = null;
        }

        $lesson = TotLesson::query()->create($attributes);

        return redirect()->route('admin.tot.lessons.show', $lesson)->with('success', 'ToT lesson created.');
    }

    public function show(TotLesson $lesson): View
    {
        $lesson->load('grade');

        return view('admin.tot.lessons.show', compact('lesson'));
    }

    public function edit(TotLesson $lesson): View
    {
        $lesson->load('grade');

        return view('admin.tot.lessons.edit', [
            'lesson' => $lesson,
            'grades' => TotGrade::query()->orderBy('title')->get(),
        ]);
    }

    public function update(UpdateTotLessonRequest $request, TotLesson $lesson): RedirectResponse
    {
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

        return redirect()->route('admin.tot.lessons.show', $lesson)->with('success', 'ToT lesson updated.');
    }

    public function updateStatus(Request $request, TotLesson $lesson): RedirectResponse
    {
        $request->validate(['is_published' => ['required', 'boolean']]);
        $lesson->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', 'ToT lesson publication updated.');
    }

    public function reorder(Request $request, TotLesson $lesson): RedirectResponse
    {
        $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $lesson->update(['sort_order' => (int) $request->input('sort_order')]);

        return back()->with('success', 'ToT lesson reordered.');
    }

    public function destroy(TotLesson $lesson): RedirectResponse
    {
        $oldPath = $lesson->video_path;
        if ($oldPath
            && Storage::disk('public')->exists($oldPath)
            && ! Storage::disk('public')->delete($oldPath)) {
            throw new RuntimeException('The ToT video could not be removed.');
        }
        $lesson->delete();

        return redirect()->route('admin.tot.lessons.index')->with('success', 'ToT lesson deleted.');
    }

    private function storeVideo(StoreTotLessonRequest|UpdateTotLessonRequest $request): string
    {
        $path = $request->file('video_file')->store('tot-lessons', 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The ToT video could not be stored.');
        }

        return $path;
    }
}

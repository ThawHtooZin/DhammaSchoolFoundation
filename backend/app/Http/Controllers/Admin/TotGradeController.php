<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTotGradeRequest;
use App\Http\Requests\Admin\UpdateTotGradeRequest;
use App\Models\TotGrade;
use App\Support\TotSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class TotGradeController extends Controller
{
    public function index(Request $request): View
    {
        $collection = $this->collection($request);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'section' => ['nullable', 'in:primary,middle,high'],
        ]);
        $grades = TotGrade::query()->where('collection', $collection)
            ->withCount('lessons')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query
                ->where('title', 'like', "%{$search}%"))
            ->when($filters['section'] ?? null, fn ($query, string $section) => $query->where('section', $section))
            ->orderByRaw("CASE section WHEN 'primary' THEN 1 WHEN 'middle' THEN 2 WHEN 'high' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tot.grades.index', compact('grades', 'filters', 'collection'));
    }

    public function create(Request $request): View
    {
        $collection = $this->collection($request);
        return view('admin.tot.grades.create', ['sections' => TotSection::all(), 'collection' => $collection]);
    }

    public function store(StoreTotGradeRequest $request): RedirectResponse
    {
        $collection = $this->collection($request);
        $attributes = $request->safe()->except(['thumbnail_file']);
        $attributes['collection'] = $collection;
        if ($request->hasFile('thumbnail_file')) $attributes['thumbnail_path'] = $request->file('thumbnail_file')->store('tot-course-thumbnails', 'public');
        $grade = TotGrade::query()->create($attributes);

        return redirect()->route('admin.tot.grades.show', ['grade' => $grade, 'collection' => $collection])->with('success', 'ToT course created.');
    }

    public function show(TotGrade $grade): View
    {
        $collection = $this->collection(request());
        abort_unless($grade->collection === $collection, 404);
        $grade->load(['lessons' => fn ($query) => $query->orderBy('sort_order')->orderBy('lesson_number')]);

        return view('admin.tot.grades.show', compact('grade', 'collection'));
    }

    public function edit(TotGrade $grade, Request $request): View
    {
        $collection = $this->collection($request);
        abort_unless($grade->collection === $collection, 404);
        return view('admin.tot.grades.edit', [
            'grade' => $grade,
            'sections' => TotSection::all(),
            'collection' => $collection,
        ]);
    }

    public function update(UpdateTotGradeRequest $request, TotGrade $grade): RedirectResponse
    {
        $collection = $this->collection($request);
        abort_unless($grade->collection === $collection, 404);
        $attributes = $request->safe()->except(['thumbnail_file']);
        if ($request->hasFile('thumbnail_file')) {
            $oldPath = $grade->thumbnail_path;
            $attributes['thumbnail_path'] = $request->file('thumbnail_file')->store('tot-course-thumbnails', 'public');
            if ($oldPath && Storage::disk('public')->exists($oldPath) && ! Storage::disk('public')->delete($oldPath)) throw new RuntimeException('The replaced course thumbnail could not be removed.');
        }
        $grade->update($attributes);

        return redirect()->route('admin.tot.grades.show', ['grade' => $grade, 'collection' => $collection])->with('success', 'ToT course updated.');
    }

    public function updateStatus(Request $request, TotGrade $grade): RedirectResponse
    {
        abort_unless($grade->collection === $this->collection($request), 404);
        $request->validate(['is_published' => ['required', 'boolean']]);
        $grade->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', 'ToT grade publication updated.');
    }

    public function reorder(Request $request, TotGrade $grade): RedirectResponse
    {
        abort_unless($grade->collection === $this->collection($request), 404);
        $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $grade->update(['sort_order' => (int) $request->input('sort_order')]);

        return back()->with('success', 'ToT grade reordered.');
    }

    public function destroy(TotGrade $grade, Request $request): RedirectResponse
    {
        $collection = $this->collection($request);
        abort_unless($grade->collection === $collection, 404);
        if ($grade->lessons()->exists()) {
            return back()->withErrors(['delete' => 'A grade with lessons cannot be deleted. Reassign or remove its lessons first.']);
        }

        $grade->delete();

        if ($grade->thumbnail_path && Storage::disk('public')->exists($grade->thumbnail_path)) Storage::disk('public')->delete($grade->thumbnail_path);
        return redirect()->route('admin.tot.grades.index', ['collection' => $collection])->with('success', 'ToT course deleted.');
    }

    private function collection(Request $request): string
    {
        $collection = $request->route('collection') ?? $request->query('collection', 'student');
        abort_unless(in_array($collection, ['student', 'teacher'], true), 404);
        return $collection;
    }
}

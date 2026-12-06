<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTotGradeRequest;
use App\Http\Requests\Admin\UpdateTotGradeRequest;
use App\Models\TotGrade;
use App\Support\TotSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TotGradeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'section' => ['nullable', 'in:primary,middle,high'],
        ]);
        $grades = TotGrade::query()
            ->withCount('lessons')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query
                ->where('title', 'like', "%{$search}%"))
            ->when($filters['section'] ?? null, fn ($query, string $section) => $query->where('section', $section))
            ->orderByRaw("CASE section WHEN 'primary' THEN 1 WHEN 'middle' THEN 2 WHEN 'high' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tot.grades.index', compact('grades', 'filters'));
    }

    public function create(): View
    {
        return view('admin.tot.grades.create', ['sections' => TotSection::all()]);
    }

    public function store(StoreTotGradeRequest $request): RedirectResponse
    {
        $grade = TotGrade::query()->create($request->safe()->all());

        return redirect()->route('admin.tot.grades.show', $grade)->with('success', 'ToT grade created.');
    }

    public function show(TotGrade $grade): View
    {
        $grade->load(['lessons' => fn ($query) => $query->orderBy('sort_order')->orderBy('lesson_number')]);

        return view('admin.tot.grades.show', compact('grade'));
    }

    public function edit(TotGrade $grade): View
    {
        return view('admin.tot.grades.edit', [
            'grade' => $grade,
            'sections' => TotSection::all(),
        ]);
    }

    public function update(UpdateTotGradeRequest $request, TotGrade $grade): RedirectResponse
    {
        $grade->update($request->safe()->all());

        return redirect()->route('admin.tot.grades.show', $grade)->with('success', 'ToT grade updated.');
    }

    public function updateStatus(Request $request, TotGrade $grade): RedirectResponse
    {
        $request->validate(['is_published' => ['required', 'boolean']]);
        $grade->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', 'ToT grade publication updated.');
    }

    public function reorder(Request $request, TotGrade $grade): RedirectResponse
    {
        $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $grade->update(['sort_order' => (int) $request->input('sort_order')]);

        return back()->with('success', 'ToT grade reordered.');
    }

    public function destroy(TotGrade $grade): RedirectResponse
    {
        if ($grade->lessons()->exists()) {
            return back()->withErrors(['delete' => 'A grade with lessons cannot be deleted. Reassign or remove its lessons first.']);
        }

        $grade->delete();

        return redirect()->route('admin.tot.grades.index')->with('success', 'ToT grade deleted.');
    }
}

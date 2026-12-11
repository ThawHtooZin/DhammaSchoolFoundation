<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGradeRequest;
use App\Http\Requests\Admin\UpdateGradeRequest;
use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function store(StoreGradeRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->all();
        $attributes['is_active'] = $request->boolean('is_active');
        $grade = Grade::query()->create($attributes);

        return redirect()->route('admin.media.grades.index')->with('selected_grade_id', $grade->id)->with('success', 'Grade created.');
    }

    public function update(UpdateGradeRequest $request, Grade $grade): RedirectResponse
    {
        $attributes = $request->safe()->all();
        $attributes['is_active'] = $request->boolean('is_active');
        $grade->update($attributes);

        return redirect()->route('admin.media.grades.index')->with('selected_grade_id', $grade->id)->with('success', 'Grade updated.');
    }

    public function updateStatus(Request $request, Grade $grade): RedirectResponse
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $grade->update(['is_active' => (bool) $data['is_active']]);

        return redirect()->route('admin.media.grades.index')->with('selected_grade_id', $grade->id)->with('success', 'Grade status updated.');
    }

    public function reorder(Request $request, Grade $grade): RedirectResponse
    {
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $grade->update(['sort_order' => (int) $data['sort_order']]);

        return redirect()->route('admin.media.grades.index')->with('selected_grade_id', $grade->id)->with('success', 'Grade order updated.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        if ($grade->songs()->exists()) {
            return back()->withErrors(['grade' => 'Reassign or remove its songs before deleting this grade.']);
        }
        $grade->delete();

        return redirect()->route('admin.media.grades.index')->with('success', 'Grade deleted.');
    }
}

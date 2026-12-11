<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSchoolClassRequest;
use App\Http\Requests\Admin\UpdateSchoolClassRequest;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::query()->withCount('songs')->orderBy('sort_order')->orderBy('name_en')->paginate(30);
        return view('admin.media.classes.index', compact('classes'));
    }

    public function create(): View { return view('admin.media.classes.create'); }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->all();
        $attributes['is_active'] = $request->boolean('is_active');
        SchoolClass::query()->create($attributes);
        return redirect()->route('admin.media.classes.index')->with('success', 'Song class created.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('admin.media.classes.edit', compact('schoolClass'));
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $attributes = $request->safe()->all();
        $attributes['is_active'] = $request->boolean('is_active');
        $schoolClass->update($attributes);
        return redirect()->route('admin.media.classes.index')->with('success', 'Song class updated.');
    }

    public function updateStatus(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $schoolClass->update(['is_active' => (bool) $data['is_active']]);
        return back()->with('success', 'Song class status updated.');
    }

    public function reorder(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $schoolClass->update(['sort_order' => (int) $data['sort_order']]);
        return back()->with('success', 'Song class order updated.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        if ($schoolClass->songs()->exists()) {
            return back()->withErrors(['school_class' => 'Reassign or remove its songs before deleting this class.']);
        }
        $schoolClass->delete();
        return redirect()->route('admin.media.classes.index')->with('success', 'Song class deleted.');
    }
}

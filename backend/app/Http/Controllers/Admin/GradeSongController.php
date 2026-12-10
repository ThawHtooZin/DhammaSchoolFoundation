<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGradeSongRequest;
use App\Http\Requests\Admin\UpdateGradeSongRequest;
use App\Models\SchoolClass;
use App\Models\SongTrack;
use App\Services\SongTrackManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeSongController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['school_class_id' => ['nullable', 'integer', 'exists:school_classes,id']]);
        $classes = SchoolClass::query()->orderBy('sort_order')->orderBy('name_en')->get();
        $songs = SongTrack::query()->where('collection', 'grade')->with('schoolClass')
            ->when($filters['school_class_id'] ?? null, fn ($query, $id) => $query->where('school_class_id', $id))
            ->orderBy('school_class_id')->orderBy('sort_order')->orderBy('title_en')->paginate(30)->withQueryString();
        return view('admin.media.grade-songs.index', compact('songs', 'classes', 'filters'));
    }

    public function create(): View
    {
        $classes = SchoolClass::query()->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.media.grade-songs.create', compact('classes'));
    }

    public function store(StoreGradeSongRequest $request, SongTrackManager $manager): RedirectResponse
    {
        $attributes = $request->safe()->except(['audio', 'is_published']);
        $attributes['is_published'] = $request->boolean('is_published');
        $track = $manager->create($attributes, $request->file('audio'), 'grade');
        return redirect()->route('admin.media.grade-songs.index')->with('success', 'Grade song created.');
    }

    public function edit(SongTrack $songTrack): View
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $classes = SchoolClass::query()->orderBy('sort_order')->get();
        return view('admin.media.grade-songs.edit', compact('songTrack', 'classes'));
    }

    public function update(UpdateGradeSongRequest $request, SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $attributes = $request->safe()->except(['audio', 'is_published']);
        $attributes['is_published'] = $request->boolean('is_published');
        $manager->update($songTrack, $attributes, $request->file('audio'));
        return redirect()->route('admin.media.grade-songs.index')->with('success', 'Grade song updated.');
    }

    public function updateStatus(Request $request, SongTrack $songTrack): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $data = $request->validate(['is_published' => ['required', 'boolean']]);
        $songTrack->update(['is_published' => (bool) $data['is_published']]);
        return back()->with('success', 'Song publication updated.');
    }

    public function reorder(Request $request, SongTrack $songTrack): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $songTrack->update(['sort_order' => (int) $data['sort_order']]);
        return back()->with('success', 'Song order updated.');
    }

    public function destroy(SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $manager->delete($songTrack);
        return redirect()->route('admin.media.grade-songs.index')->with('success', 'Grade song deleted.');
    }
}

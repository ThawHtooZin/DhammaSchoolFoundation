<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDhammaSongRequest;
use App\Http\Requests\Admin\UpdateDhammaSongRequest;
use App\Models\SongTrack;
use App\Services\SongTrackManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DhammaSongController extends Controller
{
    public function index(): View
    {
        $songs = SongTrack::query()->where('collection', 'dhamma')->orderBy('sort_order')->orderBy('title_en')->paginate(30);
        return view('admin.media.dhamma-songs.index', compact('songs'));
    }

    public function create(): View { return view('admin.media.dhamma-songs.create'); }

    public function store(StoreDhammaSongRequest $request, SongTrackManager $manager): RedirectResponse
    {
        $attributes = $request->safe()->except(['audio', 'is_published']);
        $attributes['school_class_id'] = null;
        $attributes['is_published'] = $request->boolean('is_published');
        $manager->create($attributes, $request->file('audio'), 'dhamma');
        return redirect()->route('admin.media.dhamma-songs.index')->with('success', 'Dhamma School song created.');
    }

    public function edit(SongTrack $songTrack): View
    {
        abort_unless($songTrack->collection === 'dhamma' && $songTrack->school_class_id === null, 404);
        return view('admin.media.dhamma-songs.edit', compact('songTrack'));
    }

    public function update(UpdateDhammaSongRequest $request, SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'dhamma' && $songTrack->school_class_id === null, 404);
        $attributes = $request->safe()->except(['audio', 'is_published']);
        $attributes['school_class_id'] = null;
        $attributes['is_published'] = $request->boolean('is_published');
        $manager->update($songTrack, $attributes, $request->file('audio'));
        return redirect()->route('admin.media.dhamma-songs.index')->with('success', 'Dhamma School song updated.');
    }

    public function updateStatus(Request $request, SongTrack $songTrack): RedirectResponse
    {
        abort_unless($songTrack->collection === 'dhamma', 404);
        $data = $request->validate(['is_published' => ['required', 'boolean']]);
        $songTrack->update(['is_published' => (bool) $data['is_published']]);
        return back()->with('success', 'Song publication updated.');
    }

    public function reorder(Request $request, SongTrack $songTrack): RedirectResponse
    {
        abort_unless($songTrack->collection === 'dhamma', 404);
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $songTrack->update(['sort_order' => (int) $data['sort_order']]);
        return back()->with('success', 'Song order updated.');
    }

    public function destroy(SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'dhamma', 404);
        $manager->delete($songTrack);
        return redirect()->route('admin.media.dhamma-songs.index')->with('success', 'Dhamma School song deleted.');
    }
}

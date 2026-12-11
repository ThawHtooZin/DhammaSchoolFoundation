<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGradeSongRequest;
use App\Http\Requests\Admin\UpdateGradeSongRequest;
use App\Models\Grade;
use App\Models\SongTrack;
use App\Services\SongTrackManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeSongController extends Controller
{
    public function index(Request $request): View
    {
        $canViewSongs = $request->user('management')?->can('media-grade-songs.view') ?? false;
        $gradesQuery = Grade::query()->withCount('songs')->orderBy('sort_order')->orderBy('name_en');

        if ($canViewSongs) {
            $gradesQuery->with(['songs' => fn ($query) => $query->orderBy('id')]);
        }

        $grades = $gradesQuery->get();
        $selectedGradeId = $request->integer('grade_id') ?: (int) $request->session()->get('selected_grade_id');

        if (! $grades->contains('id', $selectedGradeId)) {
            $selectedGradeId = $grades->first()?->id;
        }

        return view('admin.media.grade-songs.index', compact('grades', 'selectedGradeId', 'canViewSongs'));
    }

    public function store(StoreGradeSongRequest $request, SongTrackManager $manager): RedirectResponse
    {
        $attributes = $request->safe()->except('audio');
        $attributes['description_en'] = null;
        $attributes['is_published'] = true;
        $track = $manager->create($attributes, $request->file('audio'), 'grade');

        return redirect()->route('admin.media.grade-songs.index')->with('selected_grade_id', $track->grade_id)->with('success', 'Grade song created.');
    }

    public function update(UpdateGradeSongRequest $request, SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $attributes = $request->safe()->except('audio');
        $attributes['description_en'] = null;
        $attributes['is_published'] = true;
        $manager->update($songTrack, $attributes, $request->file('audio'));

        return redirect()->route('admin.media.grade-songs.index')->with('selected_grade_id', $songTrack->grade_id)->with('success', 'Grade song updated.');
    }

    public function destroy(SongTrack $songTrack, SongTrackManager $manager): RedirectResponse
    {
        abort_unless($songTrack->collection === 'grade', 404);
        $gradeId = $songTrack->grade_id;
        $manager->delete($songTrack);

        return redirect()->route('admin.media.grade-songs.index')->with('selected_grade_id', $gradeId)->with('success', 'Grade song deleted.');
    }
}

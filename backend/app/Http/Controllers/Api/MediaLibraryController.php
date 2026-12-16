<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Media\GradeResource;
use App\Http\Resources\Media\SongTrackResource;
use App\Models\Grade;
use App\Models\SongTrack;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaLibraryController extends Controller
{
    public function grades(): AnonymousResourceCollection
    {
        $grades = Grade::query()->where('is_active', true)
            ->withCount(['songs' => fn ($query) => $query->where('is_published', true)])
            ->orderBy('sort_order')->orderBy('name_en')->paginate(50);

        return GradeResource::collection($grades);
    }

    public function gradeSongs(Grade $grade): AnonymousResourceCollection
    {
        abort_unless((bool) $grade->is_active, 404);

        return SongTrackResource::collection(
            SongTrack::query()->where('collection', 'grade')->where('grade_id', $grade->id)
                ->where('is_published', true)
                ->orderBy('id')->paginate(100)
        );
    }

    public function dhammaSongs(): AnonymousResourceCollection
    {
        return SongTrackResource::collection(
            SongTrack::query()->where('collection', 'dhamma')->whereNull('grade_id')
                ->where('is_published', true)->whereNotNull('youtube_url')
                ->orderBy('sort_order')->orderBy('title_en')->paginate(100)
        );
    }
}

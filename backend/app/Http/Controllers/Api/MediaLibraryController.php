<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Media\SchoolClassResource;
use App\Http\Resources\Media\SongTrackResource;
use App\Models\SchoolClass;
use App\Models\SongTrack;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaLibraryController extends Controller
{
    public function songGrades(): AnonymousResourceCollection
    {
        $classes = SchoolClass::query()->where('is_active', true)
            ->withCount(['songs' => fn ($query) => $query->where('is_published', true)])
            ->orderBy('sort_order')->orderBy('name_en')->paginate(50);

        return SchoolClassResource::collection($classes);
    }

    public function gradeSongs(SchoolClass $grade): AnonymousResourceCollection
    {
        abort_unless((bool) $grade->is_active, 404);

        return SongTrackResource::collection(
            SongTrack::query()->where('collection', 'grade')->where('school_class_id', $grade->id)
                ->where('is_published', true)->orderBy('sort_order')->orderBy('title_en')->paginate(100)
        );
    }

    public function dhammaSongs(): AnonymousResourceCollection
    {
        return SongTrackResource::collection(
            SongTrack::query()->where('collection', 'dhamma')->whereNull('school_class_id')
                ->where('is_published', true)->orderBy('sort_order')->orderBy('title_en')->paginate(100)
        );
    }
}

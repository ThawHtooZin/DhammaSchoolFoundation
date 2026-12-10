<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Media\GalleryAlbumResource;
use App\Models\GalleryAlbum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GalleryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $albums = GalleryAlbum::query()
            ->where('is_published', true)
            ->withCount('photos')
            ->with(['photos' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')->orderByDesc('id')
            ->paginate(min(50, max(1, (int) $request->query('per_page', 18))));

        return GalleryAlbumResource::collection($albums);
    }

    public function show(GalleryAlbum $album): GalleryAlbumResource
    {
        abort_unless((bool) $album->is_published, 404);
        $album->load(['photos' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return new GalleryAlbumResource($album);
    }
}

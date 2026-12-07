<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PublicContentIndexRequest;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index(PublicContentIndexRequest $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $search = trim((string) $request->input('search', ''));

        $announcements = Announcement::query()
            ->where('status', true)
            ->when($search !== '', fn ($query) => $query
                ->where('title', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return AnnouncementResource::collection($announcements);
    }

    public function show(Announcement $announcement): AnnouncementResource
    {
        abort_unless((bool) $announcement->status, 404);

        $announcement->load('media');

        return new AnnouncementResource($announcement);
    }
}

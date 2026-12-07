<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PublicContentIndexRequest;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function index(PublicContentIndexRequest $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $search = trim((string) $request->input('search', ''));

        $activities = Activity::query()
            ->where('status', true)
            ->when($search !== '', fn ($query) => $query
                ->where('title', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return ActivityResource::collection($activities);
    }

    public function show(Activity $activity): ActivityResource
    {
        abort_unless((bool) $activity->status, 404);

        $activity->load('media');

        return new ActivityResource($activity);
    }
}

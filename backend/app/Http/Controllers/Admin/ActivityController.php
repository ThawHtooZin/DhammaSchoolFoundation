<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreActivityRequest;
use App\Http\Requests\Admin\UpdateActivityRequest;
use App\Http\Requests\Admin\UpdateActivityStatusRequest;
use App\Models\Activity;
use App\Services\ContentMediaManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $activities = Activity::query()
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query
                ->where(fn ($query) => $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.activities.index', compact('activities', 'filters'));
    }

    public function create(): View
    {
        return view('admin.activities.create');
    }

    public function store(
        StoreActivityRequest $request,
        ContentMediaManager $mediaManager,
    ): RedirectResponse
    {
        $attributes = $request->safe()->except([
            'media_files',
            'media_order',
            'thumbnail_selection',
            'remove_media_ids',
            'file_url',
            'type',
        ]);
        $attributes['status'] = true;
        $attributes['type'] = $request->input('type', 'image');
        $activity = new Activity();
        $mediaManager->create($activity, $attributes, $request);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Activity created.');
    }

    public function show(Activity $activity): View
    {
        $activity->load('media');

        return view('admin.activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        $activity->load('media');

        return view('admin.activities.edit', compact('activity'));
    }

    public function update(
        UpdateActivityRequest $request,
        Activity $activity,
        ContentMediaManager $mediaManager,
    ): RedirectResponse
    {
        $attributes = $request->safe()->except([
            'media_files',
            'media_order',
            'thumbnail_selection',
            'remove_media_ids',
            'file_url',
            'type',
        ]);
        $mediaManager->update($activity, $attributes, $request);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Activity updated.');
    }

    public function updateStatus(
        UpdateActivityStatusRequest $request,
        Activity $activity,
    ): RedirectResponse {
        $activity->update(['status' => $request->boolean('status')]);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Activity status updated.');
    }

    public function destroy(Activity $activity, ContentMediaManager $mediaManager): RedirectResponse
    {
        $mediaManager->deletePost($activity);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity deleted.');
    }

}

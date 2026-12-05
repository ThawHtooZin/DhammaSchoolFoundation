<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreActivityRequest;
use App\Http\Requests\Admin\UpdateActivityRequest;
use App\Http\Requests\Admin\UpdateActivityStatusRequest;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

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

    public function store(StoreActivityRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except(['image_file', 'file_url']);
        $attributes['status'] = true;

        if ($request->input('type') === 'image' && $request->hasFile('image_file')) {
            $attributes['file_url'] = $this->storeImage($request);
        } elseif ($request->input('type') === 'video') {
            $attributes['file_url'] = $request->validated()['file_url'] ?? null;
        }

        $activity = Activity::query()->create($attributes);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Activity created.');
    }

    public function show(Activity $activity): View
    {
        return view('admin.activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        $attributes = $request->safe()->except(['image_file', 'file_url', 'remove_image']);
        $oldType = $activity->type;
        $oldFileUrl = $activity->file_url;

        if ($request->input('type') === 'image') {
            if ($request->hasFile('image_file')) {
                $attributes['file_url'] = $this->storeImage($request);
            } elseif ($oldType !== 'image' || $request->boolean('remove_image')) {
                $attributes['file_url'] = null;
            }
        } else {
            $attributes['file_url'] = $request->validated()['file_url'] ?? null;
        }

        $activity->update($attributes);

        if ($oldType === 'image'
            && $oldFileUrl
            && array_key_exists('file_url', $attributes)
            && $attributes['file_url'] !== $oldFileUrl) {
            $this->deleteImage($oldFileUrl);
        }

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

    public function destroy(Activity $activity): RedirectResponse
    {
        if ($activity->type === 'image' && $activity->file_url) {
            $this->deleteImage($activity->file_url);
        }

        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity deleted.');
    }

    private function storeImage(StoreActivityRequest|UpdateActivityRequest $request): string
    {
        $path = $request->file('image_file')->store('activities', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The activity image could not be stored.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (Storage::disk('public')->exists($path) && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('The activity image could not be removed.');
        }
    }
}

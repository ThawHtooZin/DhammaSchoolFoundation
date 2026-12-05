<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $announcements = Announcement::query()
            ->with('createdBy')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query
                ->where(fn ($query) => $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements', 'filters'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except('image');
        $attributes['created_by'] = $request->user('management')->getAuthIdentifier();

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeImage($request);
        }

        $announcement = Announcement::query()->create($attributes);

        return redirect()->route('admin.announcements.show', $announcement)
            ->with('success', 'Announcement created.');
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load('createdBy');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(
        UpdateAnnouncementRequest $request,
        Announcement $announcement,
    ): RedirectResponse {
        $attributes = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $announcement->image;

        if ($request->hasFile('image')) {
            $attributes['image'] = $this->storeImage($request);
        } elseif ($request->boolean('remove_image')) {
            $attributes['image'] = null;
        }

        $announcement->update($attributes);

        if ($oldImage && array_key_exists('image', $attributes) && ! Storage::disk('public')->delete($oldImage)) {
            throw new RuntimeException('The replaced announcement image could not be removed.');
        }

        return redirect()->route('admin.announcements.show', $announcement)
            ->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        if ($announcement->image && Storage::disk('public')->exists($announcement->image)
            && ! Storage::disk('public')->delete($announcement->image)) {
            throw new RuntimeException('The announcement image could not be removed.');
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted.');
    }

    private function storeImage(StoreAnnouncementRequest|UpdateAnnouncementRequest $request): string
    {
        $path = $request->file('image')->store('announcements', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The announcement image could not be stored.');
        }

        return $path;
    }
}

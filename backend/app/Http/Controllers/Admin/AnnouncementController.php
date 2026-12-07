<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Services\ContentMediaManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    public function store(
        StoreAnnouncementRequest $request,
        ContentMediaManager $mediaManager,
    ): RedirectResponse
    {
        $attributes = $request->safe()->except([
            'media_files',
            'media_order',
            'thumbnail_selection',
            'remove_media_ids',
        ]);
        $attributes['created_by'] = $request->user('management')->getAuthIdentifier();
        $announcement = new Announcement();
        $mediaManager->create($announcement, $attributes, $request);

        return redirect()->route('admin.announcements.show', $announcement)
            ->with('success', 'Announcement created.');
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load('createdBy', 'media');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        $announcement->load('media');

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(
        UpdateAnnouncementRequest $request,
        Announcement $announcement,
        ContentMediaManager $mediaManager,
    ): RedirectResponse {
        $attributes = $request->safe()->except([
            'media_files',
            'media_order',
            'thumbnail_selection',
            'remove_media_ids',
        ]);
        $mediaManager->update($announcement, $attributes, $request);

        return redirect()->route('admin.announcements.show', $announcement)
            ->with('success', 'Announcement updated.');
    }

    public function destroy(
        Announcement $announcement,
        ContentMediaManager $mediaManager,
    ): RedirectResponse
    {
        $mediaManager->deletePost($announcement);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted.');
    }
}

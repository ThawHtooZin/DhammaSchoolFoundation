<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryAlbumRequest;
use App\Http\Requests\Admin\UpdateGalleryAlbumRequest;
use App\Models\GalleryAlbum;
use App\Services\MediaAssetManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class GalleryAlbumController extends Controller
{
    public function index(): View
    {
        $albums = GalleryAlbum::query()->withCount('photos')->orderBy('sort_order')->orderByDesc('id')->paginate(20);
        return view('admin.media.gallery.index', compact('albums'));
    }

    public function create(): View
    {
        return view('admin.media.gallery.create');
    }

    public function store(StoreGalleryAlbumRequest $request, MediaAssetManager $assets): RedirectResponse
    {
        $newPaths = [];
        try {
            $album = DB::transaction(function () use ($request, $assets, &$newPaths): GalleryAlbum {
                $attributes = $request->safe()->except(['photos', 'captions_en', 'captions_my']);
                $attributes['is_published'] = false;
                $album = GalleryAlbum::query()->create($attributes);
                $this->savePhotos($album, $request, $assets, $newPaths);
                $album->update(['is_published' => $request->boolean('is_published')]);
                return $album;
            });
        } catch (Throwable $error) {
            $assets->deleteIfUnreferenced($newPaths);
            throw $error;
        }

        return redirect()->route('admin.media.gallery.show', $album)->with('success', 'Album created.');
    }

    public function show(GalleryAlbum $galleryAlbum): View
    {
        $galleryAlbum->load('photos');
        return view('admin.media.gallery.show', ['album' => $galleryAlbum]);
    }

    public function edit(GalleryAlbum $galleryAlbum): View
    {
        $galleryAlbum->load('photos');
        return view('admin.media.gallery.edit', ['album' => $galleryAlbum]);
    }

    public function update(UpdateGalleryAlbumRequest $request, GalleryAlbum $galleryAlbum, MediaAssetManager $assets): RedirectResponse
    {
        $newPaths = [];
        try {
            DB::transaction(function () use ($request, $galleryAlbum, $assets, &$newPaths): void {
                $attributes = $request->safe()->except(['photos', 'captions_en', 'captions_my', 'existing_caption_en', 'existing_caption_my', 'existing_order']);
                $galleryAlbum->update($attributes);
                $this->savePhotos($galleryAlbum, $request, $assets, $newPaths);
                foreach ((array) $request->input('existing_caption_en', []) as $id => $caption) {
                    $galleryAlbum->photos()->whereKey($id)->update([
                        'caption_en' => $caption,
                        'caption_my' => $request->input("existing_caption_my.{$id}"),
                    ]);
                }
                foreach ((array) $request->input('existing_order', []) as $id => $order) {
                    $galleryAlbum->photos()->whereKey($id)->update(['sort_order' => (int) $order]);
                }
            });
        } catch (Throwable $error) {
            $assets->deleteIfUnreferenced($newPaths);
            throw $error;
        }

        return redirect()->route('admin.media.gallery.show', $galleryAlbum)->with('success', 'Album updated.');
    }

    public function updateStatus(Request $request, GalleryAlbum $galleryAlbum): RedirectResponse
    {
        $data = $request->validate(['is_published' => ['required', 'boolean']]);
        if ((bool) $data['is_published'] && ! $galleryAlbum->photos()->exists()) {
            return back()->withErrors(['is_published' => 'Add at least one photo before publishing this album.']);
        }
        $galleryAlbum->update(['is_published' => (bool) $data['is_published']]);
        return back()->with('success', 'Album publication updated.');
    }

    public function reorder(Request $request, GalleryAlbum $galleryAlbum): RedirectResponse
    {
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $galleryAlbum->update(['sort_order' => (int) $data['sort_order']]);
        return back()->with('success', 'Album order updated.');
    }

    public function reorderPhotos(Request $request, GalleryAlbum $galleryAlbum): RedirectResponse
    {
        $data = $request->validate(['photo_order' => ['required', 'array'], 'photo_order.*' => ['required', 'integer', 'min:0']]);
        foreach ($data['photo_order'] as $photoId => $order) {
            $galleryAlbum->photos()->whereKey($photoId)->update(['sort_order' => (int) $order]);
        }
        return back()->with('success', 'Photo order updated.');
    }

    public function destroy(GalleryAlbum $galleryAlbum, MediaAssetManager $assets): RedirectResponse
    {
        $paths = $galleryAlbum->photos()->pluck('storage_path')->all();
        DB::transaction(fn () => $galleryAlbum->delete());
        $assets->deleteIfUnreferenced($paths);
        return redirect()->route('admin.media.gallery.index')->with('success', 'Album deleted.');
    }

    private function savePhotos(GalleryAlbum $album, Request $request, MediaAssetManager $assets, array &$newPaths): void
    {
        foreach ((array) $request->file('photos', []) as $index => $file) {
            $asset = $assets->store($file, 'media/gallery');
            $newPaths[] = $asset['path'];
            $album->photos()->create([
                'storage_path' => $asset['path'],
                'mime_type' => $asset['mime'],
                'file_size' => $asset['size'],
                'caption_en' => $request->input("captions_en.{$index}"),
                'caption_my' => $request->input("captions_my.{$index}"),
                'sort_order' => $album->photos()->count(),
            ]);
        }
    }
}

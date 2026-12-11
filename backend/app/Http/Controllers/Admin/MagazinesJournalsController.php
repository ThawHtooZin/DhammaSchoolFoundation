<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMagazineIssueRequest;
use App\Http\Requests\Admin\UpdateMagazineIssueRequest;
use App\Models\MagazineIssue;
use App\Services\MediaAssetManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class MagazinesJournalsController extends Controller
{
    public function index(): View
    {
        $issues = MagazineIssue::query()->orderBy('sort_order')->orderByDesc('publication_date')->paginate(20);

        return view('admin.media.magazines-journals.index', compact('issues'));
    }

    public function create(Request $request): View
    {
        return view('admin.media.magazines-journals.create', [
            'isJournal' => $request->query('type') === 'journal',
        ]);
    }

    public function store(StoreMagazineIssueRequest $request, MediaAssetManager $assets): RedirectResponse
    {
        $newPaths = [];
        try {
            $issue = DB::transaction(function () use ($request, $assets, &$newPaths): MagazineIssue {
                $data = $request->safe()->except(['pdf', 'cover']);
                $data['is_journal'] = $request->boolean('is_journal');
                $data['is_published'] = false;
                $storageFolder = $data['is_journal'] ? 'journals' : 'magazines';
                if ($request->hasFile('pdf')) {
                    $file = $assets->store($request->file('pdf'), 'media/'.$storageFolder);
                    $newPaths[] = $file['path'];
                    $data['pdf_path'] = $file['path'];
                    $data['pdf_size'] = $file['size'];
                }
                if ($request->hasFile('cover')) {
                    $file = $assets->store($request->file('cover'), 'media/'.$storageFolder.'-covers');
                    $newPaths[] = $file['path'];
                    $data['cover_path'] = $file['path'];
                }
                $issue = MagazineIssue::query()->create($data);
                $issue->update(['is_published' => $request->boolean('is_published')]);

                return $issue;
            });
        } catch (Throwable $error) {
            $assets->deleteIfUnreferenced($newPaths);
            throw $error;
        }

        return redirect()->route('admin.media.magazines.show', $issue)->with('success', 'Publication created.');
    }

    public function show(MagazineIssue $magazineIssue): View
    {
        return view('admin.media.magazines-journals.show', ['issue' => $magazineIssue]);
    }

    public function edit(MagazineIssue $magazineIssue): View
    {
        return view('admin.media.magazines-journals.edit', ['issue' => $magazineIssue, 'isJournal' => $magazineIssue->is_journal]);
    }

    public function update(UpdateMagazineIssueRequest $request, MagazineIssue $magazineIssue, MediaAssetManager $assets): RedirectResponse
    {
        $newPaths = [];
        $oldPaths = [];
        try {
            DB::transaction(function () use ($request, $magazineIssue, $assets, &$newPaths, &$oldPaths): void {
                $data = $request->safe()->except(['pdf', 'cover']);
                $isJournal = $request->has('is_journal')
                    ? $request->boolean('is_journal')
                    : $magazineIssue->is_journal;
                $storageFolder = $isJournal ? 'journals' : 'magazines';
                if ($request->hasFile('pdf')) {
                    $file = $assets->store($request->file('pdf'), 'media/'.$storageFolder);
                    $newPaths[] = $file['path'];
                    if ($magazineIssue->pdf_path) {
                        $oldPaths[] = $magazineIssue->pdf_path;
                    }
                    $data['pdf_path'] = $file['path'];
                    $data['pdf_size'] = $file['size'];
                }
                if ($request->hasFile('cover')) {
                    $file = $assets->store($request->file('cover'), 'media/'.$storageFolder.'-covers');
                    $newPaths[] = $file['path'];
                    if ($magazineIssue->cover_path) {
                        $oldPaths[] = $magazineIssue->cover_path;
                    }
                    $data['cover_path'] = $file['path'];
                }
                $magazineIssue->update($data);
            });
        } catch (Throwable $error) {
            $assets->deleteIfUnreferenced($newPaths);
            throw $error;
        }
        $assets->deleteIfUnreferenced($oldPaths);

        return redirect()->route('admin.media.magazines.show', $magazineIssue)->with('success', 'Publication updated.');
    }

    public function updateStatus(Request $request, MagazineIssue $magazineIssue): RedirectResponse
    {
        $data = $request->validate(['is_published' => ['required', 'boolean']]);
        if ((bool) $data['is_published'] && ! $magazineIssue->pdf_path) {
            return back()->withErrors(['is_published' => 'Upload a PDF before publishing this issue.']);
        }
        $magazineIssue->update(['is_published' => (bool) $data['is_published']]);

        return back()->with('success', 'Publication status updated.');
    }

    public function reorder(Request $request, MagazineIssue $magazineIssue): RedirectResponse
    {
        $data = $request->validate(['sort_order' => ['required', 'integer', 'min:0']]);
        $magazineIssue->update(['sort_order' => (int) $data['sort_order']]);

        return back()->with('success', 'Publication order updated.');
    }

    public function destroy(MagazineIssue $magazineIssue, MediaAssetManager $assets): RedirectResponse
    {
        $paths = array_filter([$magazineIssue->pdf_path, $magazineIssue->cover_path]);
        DB::transaction(fn () => $magazineIssue->delete());
        $assets->deleteIfUnreferenced($paths);

        return redirect()->route('admin.media.magazines.index')->with('success', 'Publication deleted.');
    }
}

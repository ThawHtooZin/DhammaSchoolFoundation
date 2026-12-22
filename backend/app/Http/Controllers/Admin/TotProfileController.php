<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveTotProfileRequest;
use App\Models\TotProfile;
use App\Services\PublicDirectoryManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TotProfileController extends Controller
{
    public function index(): View
    {
        $profiles = TotProfile::query()->orderBy('sort_order')->orderBy('id')->get()->groupBy('type');

        return view('admin.tot.profiles.index', compact('profiles'));
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', 'technician');

        return view('admin.tot.profiles.form', [
            'profile' => new TotProfile(['type' => in_array($type, TotProfile::TYPES, true) ? $type : 'technician']),
        ]);
    }

    public function store(SaveTotProfileRequest $request, PublicDirectoryManager $directory): RedirectResponse
    {
        $profile = new TotProfile;
        $this->saveProfile($request, $profile, $directory);

        return redirect()->route('admin.tot.profiles.index')->with('success', 'Teacher added.');
    }

    public function edit(TotProfile $profile): View
    {
        return view('admin.tot.profiles.form', compact('profile'));
    }

    public function update(SaveTotProfileRequest $request, TotProfile $profile, PublicDirectoryManager $directory): RedirectResponse
    {
        $this->saveProfile($request, $profile, $directory);

        return redirect()->route('admin.tot.profiles.index')->with('success', 'Teacher updated.');
    }

    public function destroy(TotProfile $profile, PublicDirectoryManager $directory): RedirectResponse
    {
        $directory->delete($profile);

        return back()->with('success', 'Teacher deleted.');
    }

    public function reorder(Request $request, string $type, PublicDirectoryManager $directory): RedirectResponse|JsonResponse
    {
        abort_unless(in_array($type, TotProfile::TYPES, true), 404);
        $data = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['required', 'integer', 'distinct']]);
        $directory->reorder(TotProfile::query()->where('type', $type), $data['ids']);

        return $request->expectsJson() ? response()->json(['message' => 'Teacher order saved.']) : back()->with('success', 'Teacher order saved.');
    }

    private function saveProfile(SaveTotProfileRequest $request, TotProfile $profile, PublicDirectoryManager $directory): void
    {
        $attributes = $request->safe()->except(['photo', 'remove_photo']);
        if (! $profile->exists || $profile->type !== $attributes['type']) {
            $attributes['sort_order'] = (int) (TotProfile::query()->where('type', $attributes['type'])->max('sort_order') ?? -1) + 1;
        }

        $directory->save($profile, $attributes, $request->file('photo'), 'media/tot-profiles', $request->boolean('remove_photo'));
    }
}

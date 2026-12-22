<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveOrganizationMemberRequest;
use App\Models\OrganizationChartGroup;
use App\Models\OrganizationChartMember;
use App\Services\PublicDirectoryManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationChartController extends Controller
{
    public function index(): View
    {
        $groups = $this->groups()->with('members')->get();

        return view('admin.organization-chart.index', compact('groups'));
    }

    public function createGroup(): View
    {
        return view('admin.organization-chart.group-form', ['group' => new OrganizationChartGroup]);
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $data['sort_order'] = (int) (OrganizationChartGroup::query()->max('sort_order') ?? -1) + 1;
        OrganizationChartGroup::query()->create($data);

        return redirect()->route('admin.organization-chart.index')->with('success', 'Group added.');
    }

    public function editGroup(OrganizationChartGroup $group): View
    {
        return view('admin.organization-chart.group-form', compact('group'));
    }

    public function updateGroup(Request $request, OrganizationChartGroup $group): RedirectResponse
    {
        $group->update($request->validate(['name' => ['required', 'string', 'max:255']]));

        return redirect()->route('admin.organization-chart.index')->with('success', 'Group updated.');
    }

    public function destroyGroup(OrganizationChartGroup $group): RedirectResponse
    {
        if ($group->members()->exists()) {
            return back()->with('error', 'Move or remove the members before deleting this group.');
        }
        $group->delete();

        return back()->with('success', 'Group deleted.');
    }

    public function reorderGroups(Request $request, PublicDirectoryManager $directory): RedirectResponse|JsonResponse
    {
        $directory->reorder(OrganizationChartGroup::query(), $this->orderIds($request));

        return $request->expectsJson() ? response()->json(['message' => 'Group order saved.']) : back()->with('success', 'Group order saved.');
    }

    public function createMember(OrganizationChartGroup $group): View
    {
        $member = new OrganizationChartMember(['group_id' => $group->id]);
        $groups = $this->groups()->get();

        return view('admin.organization-chart.member-form', compact('member', 'groups'));
    }

    public function storeMember(SaveOrganizationMemberRequest $request, PublicDirectoryManager $directory): RedirectResponse
    {
        $member = new OrganizationChartMember;
        $this->saveMember($request, $member, $directory);

        return redirect()->route('admin.organization-chart.index')->with('success', 'Member added.');
    }

    public function editMember(OrganizationChartMember $member): View
    {
        $groups = $this->groups()->get();

        return view('admin.organization-chart.member-form', compact('member', 'groups'));
    }

    public function updateMember(SaveOrganizationMemberRequest $request, OrganizationChartMember $member, PublicDirectoryManager $directory): RedirectResponse
    {
        $this->saveMember($request, $member, $directory);

        return redirect()->route('admin.organization-chart.index')->with('success', 'Member updated.');
    }

    public function destroyMember(OrganizationChartMember $member, PublicDirectoryManager $directory): RedirectResponse
    {
        $directory->delete($member);

        return back()->with('success', 'Member deleted.');
    }

    public function reorderMembers(Request $request, OrganizationChartGroup $group, PublicDirectoryManager $directory): RedirectResponse|JsonResponse
    {
        $directory->reorder(OrganizationChartMember::query()->where('group_id', $group->id), $this->orderIds($request));

        return $request->expectsJson() ? response()->json(['message' => 'Member order saved.']) : back()->with('success', 'Member order saved.');
    }

    private function saveMember(SaveOrganizationMemberRequest $request, OrganizationChartMember $member, PublicDirectoryManager $directory): void
    {
        $attributes = $request->safe()->except(['photo', 'remove_photo']);
        if (! $member->exists || $member->group_id !== (int) $attributes['group_id']) {
            $attributes['sort_order'] = (int) (OrganizationChartMember::query()
                ->where('group_id', $attributes['group_id'])->max('sort_order') ?? -1) + 1;
        }

        $directory->save($member, $attributes, $request->file('photo'), 'media/organization-chart', $request->boolean('remove_photo'));
    }

    private function groups(): Builder
    {
        return OrganizationChartGroup::query()->orderBy('sort_order')->orderBy('id');
    }

    private function orderIds(Request $request): array
    {
        return $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['required', 'integer', 'distinct']])['ids'];
    }
}

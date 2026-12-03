<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->where('guard_name', 'management')
            ->with('permissions')
            ->withCount('users as management_accounts_count')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissionGroups = $this->permissionGroups();

        return view('admin.roles.create', compact('permissionGroups'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'management',
        ]);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role created.');
    }

    public function edit(Role $role): View
    {
        $this->ensureManagementRole($role);
        $role->load('permissions');
        $permissionGroups = $this->permissionGroups();

        return view('admin.roles.edit', compact('role', 'permissionGroups'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $this->ensureManagementRole($role);
        $role->update($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role updated.');
    }

    public function updatePermissions(Request $request, Role $role): RedirectResponse
    {
        $this->ensureManagementRole($role);
        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id')
                    ->where(fn ($query) => $query
                        ->where('guard_name', 'management')
                        ->whereIn('name', PermissionCatalog::technicalNames())),
            ],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('success', 'Role permissions updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->ensureManagementRole($role);

        if ($role->users()->exists()) {
            return redirect()
                ->route('admin.roles.index')
                ->with('error', 'This role is assigned to management accounts. Reassign those accounts before deleting it.');
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role deleted.');
    }

    private function ensureManagementRole(Role $role): void
    {
        abort_unless($role->guard_name === 'management', 404);
    }

    /**
     * @return array<string, list<array{id: int, label: string}>>
     */
    private function permissionGroups(): array
    {
        $permissions = Permission::query()
            ->where('guard_name', 'management')
            ->whereIn('name', PermissionCatalog::technicalNames())
            ->get()
            ->keyBy('name');
        $groups = [];

        foreach (PermissionCatalog::all() as $technicalName => $definition) {
            $permission = $permissions->get($technicalName);
            if (! $permission) {
                continue;
            }

            $groups[$definition['module']][] = [
                'id' => $permission->id,
                'label' => $definition['label'],
            ];
        }

        return $groups;
    }
}

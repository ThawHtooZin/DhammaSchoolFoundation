<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreManagementAccountRequest;
use App\Http\Requests\Admin\UpdateManagementAccountRequest;
use App\Models\ManagementAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class ManagementAccountController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $accounts = ManagementAccount::query()
            ->with('roles')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.management-accounts.index', compact('accounts', 'filters'));
    }

    public function create(): View
    {
        return view('admin.management-accounts.create');
    }

    public function store(StoreManagementAccountRequest $request): RedirectResponse
    {
        $account = ManagementAccount::create($request->validated());

        return redirect()
            ->route('admin.management-accounts.show', $account)
            ->with('success', 'Management account created. Assign its roles from the account details.');
    }

    public function show(ManagementAccount $account): View
    {
        $account->load('roles.permissions');
        $roles = Role::query()
            ->where('guard_name', 'management')
            ->orderBy('name')
            ->get();

        return view('admin.management-accounts.show', compact('account', 'roles'));
    }

    public function edit(ManagementAccount $account): View
    {
        return view('admin.management-accounts.edit', compact('account'));
    }

    public function update(UpdateManagementAccountRequest $request, ManagementAccount $account): RedirectResponse
    {
        $attributes = $request->safe()->only(['name', 'email']);

        if ($request->filled('password')) {
            $attributes['password'] = $request->validated('password');
        }

        $account->update($attributes);

        return redirect()
            ->route('admin.management-accounts.show', $account)
            ->with('success', 'Management account updated.');
    }

    public function updateRoles(Request $request, ManagementAccount $account): RedirectResponse
    {
        $validated = $request->validate([
            'roles' => ['sometimes', 'array'],
            'roles.*' => [
                'integer',
                Rule::exists('roles', 'id')->where('guard_name', 'management'),
            ],
        ]);

        $account->syncRoles($validated['roles'] ?? []);

        return redirect()
            ->route('admin.management-accounts.show', $account)
            ->with('success', 'Management account roles updated.');
    }
}

@php
    $selectedPermissionIds = collect($selectedPermissionIds ?? [])
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="permission-manager" data-permission-manager>
    <div class="permission-toolbar">
        <div>
            <strong>Permissions</strong>
            <span class="permission-count" data-selected-count>0 selected</span>
        </div>
        <span class="text-muted">Choose capabilities for this role</span>
    </div>

    @forelse ($permissionGroups as $module => $permissions)
        <details class="permission-module" open>
            <summary>
                <span>{{ $module }}</span>
                <span class="permission-module-count" data-module-count>0 selected</span>
            </summary>
            <div class="permission-module-body">
                <label class="permission-select-all">
                    <input type="checkbox" data-select-all>
                    <span>Select all in {{ $module }}</span>
                </label>
                <div class="permission-grid">
                    @foreach ($permissions as $permission)
                        <label class="permission-option">
                            <input
                                class="module-permission"
                                name="permissions[]"
                                type="checkbox"
                                value="{{ $permission['id'] }}"
                                @checked(in_array($permission['id'], $selectedPermissionIds, true))
                            >
                            <span>{{ $permission['label'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </details>
    @empty
        <p class="text-muted">No predefined permissions are available.</p>
    @endforelse
</div>

<script>
    (() => {
        document.querySelectorAll('[data-permission-manager]').forEach((manager) => {
            const totalCount = manager.querySelector('[data-selected-count]');

            const updateManager = () => {
                let selectedTotal = 0;

                manager.querySelectorAll('.permission-module').forEach((module) => {
                    const checkboxes = [...module.querySelectorAll('.module-permission')];
                    const selected = checkboxes.filter((checkbox) => checkbox.checked).length;
                    const selectAll = module.querySelector('[data-select-all]');
                    const moduleCount = module.querySelector('[data-module-count]');

                    selectedTotal += selected;
                    moduleCount.textContent = `${selected} selected`;
                    selectAll.checked = checkboxes.length > 0 && selected === checkboxes.length;
                    selectAll.indeterminate = selected > 0 && selected < checkboxes.length;
                });

                totalCount.textContent = `${selectedTotal} selected`;
            };

            manager.querySelectorAll('[data-select-all]').forEach((selectAll) => {
                selectAll.addEventListener('change', () => {
                    selectAll.closest('.permission-module')
                        .querySelectorAll('.module-permission')
                        .forEach((checkbox) => {
                            checkbox.checked = selectAll.checked;
                        });
                    updateManager();
                });
            });

            manager.querySelectorAll('.module-permission').forEach((checkbox) => {
                checkbox.addEventListener('change', updateManager);
            });

            updateManager();
        });
    })();
</script>

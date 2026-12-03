<?php

namespace Database\Seeders;

use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminAccessSeeder extends Seeder
{
    public function run(): void
    {
        PermissionCatalog::validate();
        $permissions = [];

        foreach (PermissionCatalog::all() as $name => $metadata) {
            $permission = Permission::findOrCreate($name, 'management');
            $permission->forceFill([
                'module' => $metadata['module'],
                'description' => $metadata['label'],
            ])->save();
            $permissions[] = $permission;
        }

        Permission::query()
            ->where('guard_name', 'management')
            ->whereNotIn('name', PermissionCatalog::technicalNames())
            ->get()
            ->each(function (Permission $permission): void {
                $permission->roles()->detach();
                $permission->delete();
            });

        $administrator = Role::findOrCreate('Administrator', 'management');
        $administrator->syncPermissions($permissions);
    }
}

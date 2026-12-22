<?php

namespace Database\Seeders;

use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PublicDirectoryAccessSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [];
        foreach (PermissionCatalog::all() as $name => $metadata) {
            if (! str_starts_with($name, 'tot-profiles.') && ! str_starts_with($name, 'organization-chart.')) {
                continue;
            }

            $permission = Permission::findOrCreate($name, 'management');
            $permission->forceFill(['module' => $metadata['module'], 'description' => $metadata['label']])->save();
            $permissions[] = $permission;
        }

        Role::findOrCreate('Administrator', 'management')->givePermissionTo($permissions);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

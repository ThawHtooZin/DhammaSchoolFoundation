<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->foreignId('category_id')->nullable()->change();
            $table->softDeletes();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
        });

        $administrator = Role::query()->where('name', 'Administrator')->where('guard_name', 'management')->first();
        $permissions = [
            'items.delete' => ['Items', 'Delete store items'],
            'categories.view' => ['Categories', 'View store categories'],
            'categories.create' => ['Categories', 'Create store categories'],
            'categories.update' => ['Categories', 'Edit store categories'],
            'categories.delete' => ['Categories', 'Delete store categories'],
        ];

        foreach ($permissions as $name => [$module, $description]) {
            $permission = Permission::findOrCreate($name, 'management');
            $permission->forceFill(['module' => $module, 'description' => $description])->save();
            $administrator?->givePermissionTo($permission);
        }
    }

    public function down(): void
    {
        if (DB::table('items')->whereNull('category_id')->exists()) {
            DB::table('categories')->insertOrIgnore([
                'name' => 'Uncategorized',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('items')->whereNull('category_id')->update([
                'category_id' => DB::table('categories')->where('name', 'Uncategorized')->value('id'),
            ]);
        }
        DB::table('items')->whereNotNull('deleted_at')->update(['is_active' => false]);

        Schema::table('items', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->foreignId('category_id')->nullable(false)->change();
            $table->dropSoftDeletes();
            $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete();
        });
    }
};

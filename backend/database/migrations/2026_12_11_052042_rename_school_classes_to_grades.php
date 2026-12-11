<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('school_classes', 'grades');
        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->renameColumn('school_class_id', 'grade_id');
        });

        $this->renamePermissions([
            'media-classes.view' => 'media-grades.view',
            'media-classes.create' => 'media-grades.create',
            'media-classes.update' => 'media-grades.update',
            'media-classes.activate' => 'media-grades.activate',
            'media-classes.reorder' => 'media-grades.reorder',
            'media-classes.delete' => 'media-grades.delete',
        ], 'Grades', [
            'media-grades.view' => 'View grades',
            'media-grades.create' => 'Create grades',
            'media-grades.update' => 'Edit grades',
            'media-grades.activate' => 'Activate or deactivate grades',
            'media-grades.reorder' => 'Reorder grades',
            'media-grades.delete' => 'Delete grades',
        ]);

        DB::table('permissions')->where('guard_name', 'management')->whereIn('name', [
            'media-grade-songs.view', 'media-grade-songs.create', 'media-grade-songs.update', 'media-grade-songs.delete',
        ])->update(['module' => 'Songs by Grade']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renamePermissions([
            'media-grades.view' => 'media-classes.view',
            'media-grades.create' => 'media-classes.create',
            'media-grades.update' => 'media-classes.update',
            'media-grades.activate' => 'media-classes.activate',
            'media-grades.reorder' => 'media-classes.reorder',
            'media-grades.delete' => 'media-classes.delete',
        ], 'Song Classes', [
            'media-classes.view' => 'View song classes',
            'media-classes.create' => 'Create song classes',
            'media-classes.update' => 'Edit song classes',
            'media-classes.activate' => 'Activate or deactivate song classes',
            'media-classes.reorder' => 'Reorder song classes',
            'media-classes.delete' => 'Delete song classes',
        ]);

        DB::table('permissions')->where('guard_name', 'management')->whereIn('name', [
            'media-grade-songs.view', 'media-grade-songs.create', 'media-grade-songs.update', 'media-grade-songs.delete',
        ])->update(['module' => 'Songs by Grade']);

        Schema::table('song_tracks', function (Blueprint $table): void {
            $table->renameColumn('grade_id', 'school_class_id');
        });
        Schema::rename('grades', 'school_classes');
    }

    /**
     * @param  array<string, string>  $renames
     * @param  array<string, string>  $descriptions
     */
    private function renamePermissions(array $renames, string $module, array $descriptions): void
    {
        foreach ($renames as $oldName => $newName) {
            DB::table('permissions')
                ->where('guard_name', 'management')
                ->where('name', $oldName)
                ->update([
                    'name' => $newName,
                    'module' => $module,
                    'description' => $descriptions[$newName] ?? '',
                ]);
        }
    }
};

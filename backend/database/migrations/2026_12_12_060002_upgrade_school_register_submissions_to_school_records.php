<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('school_register_submissions')) {
            return;
        }

        $legacyColumns = ['student_name', 'student_birth_date', 'student_age', 'student_gender', 'guardian_name', 'address'];
        $hasLegacySchema = collect($legacyColumns)->contains(fn (string $column): bool => Schema::hasColumn('school_register_submissions', $column));
        if (! $hasLegacySchema) {
            return;
        }

        Schema::table('school_register_submissions', function (Blueprint $table): void {
            if (! Schema::hasColumn('school_register_submissions', 'village')) $table->string('village')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'township')) $table->string('township')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'state_region')) $table->string('state_region')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'established_year')) $table->string('established_year', 20)->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'class_count')) $table->unsignedSmallInteger('class_count')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'student_count')) $table->unsignedInteger('student_count')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'school_address')) $table->text('school_address')->nullable();

            $columnsToDrop = array_values(array_filter(
                ['student_name', 'student_birth_date', 'student_age', 'student_gender', 'guardian_name', 'address'],
                fn (string $column): bool => Schema::hasColumn('school_register_submissions', $column),
            ));
            if ($columnsToDrop !== []) $table->dropColumn($columnsToDrop);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('school_register_submissions')) return;

        Schema::table('school_register_submissions', function (Blueprint $table): void {
            if (! Schema::hasColumn('school_register_submissions', 'student_name')) $table->string('student_name')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'student_birth_date')) $table->string('student_birth_date', 10)->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'student_age')) $table->string('student_age', 24)->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'student_gender')) $table->string('student_gender', 30)->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'guardian_name')) $table->string('guardian_name')->nullable();
            if (! Schema::hasColumn('school_register_submissions', 'address')) $table->text('address')->nullable();

            $columnsToDrop = array_values(array_filter(
                ['village', 'township', 'state_region', 'established_year', 'class_count', 'student_count', 'school_address'],
                fn (string $column): bool => Schema::hasColumn('school_register_submissions', $column),
            ));
            if ($columnsToDrop !== []) $table->dropColumn($columnsToDrop);
        });
    }
};

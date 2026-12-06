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
        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->dropUnique(['section', 'grade_number']);
            $table->dropColumn('grade_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->unsignedInteger('grade_number')->nullable();
        });

        $numbersBySection = [];
        DB::table('tot_grades')
            ->orderBy('section')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->orderBy('id')
            ->get(['id', 'section'])
            ->each(function (object $grade) use (&$numbersBySection): void {
                $number = ($numbersBySection[$grade->section] ?? 0) + 1;
                $numbersBySection[$grade->section] = $number;
                DB::table('tot_grades')->where('id', $grade->id)->update(['grade_number' => $number]);
            });

        Schema::table('tot_grades', function (Blueprint $table): void {
            $table->unique(['section', 'grade_number']);
        });
    }
};

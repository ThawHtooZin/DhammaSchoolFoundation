<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_register_rows', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_register_id')->constrained('school_register_submissions')->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('class_name', 80)->nullable();
            $table->unsignedInteger('male_student_count')->nullable();
            $table->unsignedInteger('female_student_count')->nullable();
            $table->unsignedInteger('total_student_count')->nullable();
            $table->string('teacher_name', 255)->nullable();
            $table->string('teacher_training_status', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['school_register_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_register_rows');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_register_submissions', function (Blueprint $table): void {
            $table->id();
            $table->uuid('idempotency_key')->unique();
            $table->char('request_hash', 64);
            $table->string('academic_year', 9);
            $table->date('application_date');
            $table->string('school_name', 255);
            $table->string('village', 255)->nullable();
            $table->string('township', 255);
            $table->string('state_region', 255);
            $table->string('established_year', 20);
            $table->unsignedSmallInteger('class_count');
            $table->unsignedInteger('student_count');
            $table->text('school_address');
            $table->string('phone', 32);
            $table->string('signatory_name', 255);
            $table->string('signatory_role', 100)->nullable();
            $table->string('signature_path', 500);
            $table->timestamps();
            $table->index(['academic_year', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_register_submissions');
    }
};

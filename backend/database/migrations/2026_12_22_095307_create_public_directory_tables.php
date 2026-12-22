<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tot_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('photo_path')->nullable();
            $table->string('type', 20);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['type', 'sort_order']);
        });

        Schema::create('organization_chart_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('organization_chart_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('group_id')->constrained('organization_chart_groups')->restrictOnDelete();
            $table->string('name');
            $table->string('photo_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['group_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_chart_members');
        Schema::dropIfExists('organization_chart_groups');
        Schema::dropIfExists('tot_profiles');
    }
};

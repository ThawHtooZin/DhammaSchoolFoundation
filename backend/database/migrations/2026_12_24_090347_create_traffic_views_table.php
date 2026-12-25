<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traffic_views', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45);
            $table->char('country_code', 2)->nullable();
            $table->string('country_name', 64)->nullable();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traffic_views');
    }
};

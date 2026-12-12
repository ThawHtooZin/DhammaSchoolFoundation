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
        DB::table('payment_methods')->where('bank', 'kbzpay')->update(['bank' => 'KBZPay']);
        DB::table('payment_methods')->where('bank', 'aya_pay')->update(['bank' => 'AYA Pay']);
        DB::table('payment_methods')->where('bank', 'cb_pay')->update(['bank' => 'CB Pay']);
        DB::table('payment_methods')->where('bank', 'wavepay')->update(['bank' => 'WavePay']);

        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->renameColumn('bank', 'provider_name');
            $table->string('logo_path')->nullable()->after('provider_name');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn('logo_path');
            $table->renameColumn('provider_name', 'bank');
        });
    }
};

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
        DB::table('payment_methods')->whereIn('name', ['Kpay', 'KPay', 'KBZ Pay', 'KBZPay'])->update(['name' => 'kbzpay']);
        DB::table('payment_methods')->whereIn('name', ['AYA', 'AYA Bank', 'AYA Pay'])->update(['name' => 'aya_pay']);
        DB::table('payment_methods')->whereIn('name', ['CB', 'CB Bank', 'CB Pay'])->update(['name' => 'cb_pay']);
        DB::table('payment_methods')->whereIn('name', ['Wave Pay', 'WavePay', 'Wave Money'])->update(['name' => 'wavepay']);

        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->renameColumn('name', 'bank');
            $table->renameColumn('account_number', 'phone_number');
        });

        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->dropColumn('instructions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->text('instructions')->nullable();
        });

        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->renameColumn('bank', 'name');
            $table->renameColumn('phone_number', 'account_number');
        });
    }
};

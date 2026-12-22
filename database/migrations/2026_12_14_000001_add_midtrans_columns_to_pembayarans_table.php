<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('payment_channel', 50)->nullable()->after('metode');
            $table->string('gateway_snap_token', 255)->nullable()->after('payment_channel');
            $table->string('gateway_transaction_id', 100)->nullable()->after('gateway_snap_token');
            $table->string('gateway_status', 50)->nullable()->after('gateway_transaction_id');
            $table->string('gateway_payment_type', 50)->nullable()->after('gateway_status');
            $table->string('gateway_va_number', 100)->nullable()->after('gateway_payment_type');
            $table->text('gateway_payload')->nullable()->after('gateway_va_number');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn([
                'payment_channel',
                'gateway_snap_token',
                'gateway_transaction_id',
                'gateway_status',
                'gateway_payment_type',
                'gateway_va_number',
                'gateway_payload',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('payment_gateway', 20)->default('manual')->after('metode_pembayaran');
            $table->string('gateway_order_id')->nullable()->after('payment_gateway');
            $table->string('snap_token')->nullable()->after('gateway_order_id');
            $table->string('gateway_transaction_id')->nullable()->after('snap_token');
            $table->string('gateway_payment_type')->nullable()->after('gateway_transaction_id');
            $table->json('gateway_payload')->nullable()->after('gateway_payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn([
                'payment_gateway',
                'gateway_order_id',
                'snap_token',
                'gateway_transaction_id',
                'gateway_payment_type',
                'gateway_payload',
            ]);
        });
    }
};

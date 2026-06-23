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
         Schema::table('transactions', function (Blueprint $table) {

            $table->foreignId('plan_id')
                ->after('user_id')
                ->constrained('subscription_plans');

            $table->string('order_id')->after('invoice_code');

            $table->string('snap_token')->nullable();

            $table->string('transaction_id')->nullable();

            $table->string('fraud_status')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

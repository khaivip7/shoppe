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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('payment_method')->comment('bank,shoppe pay, cod ...')->nullable();
            $table->string('gateway')->comment('BIDV, VNPAY, MOMO...')->nullable();
            $table->string('transaction_code'); 
            $table->unsignedBigInteger('amount')->default(0);
            $table->unsignedBigInteger('balance_before');
            $table->unsignedBigInteger('balance_after');
            $table->unsignedSmallInteger('type')->comment('0-Deposit, 1-Withdraw, 2-Refund, 3-Purchase');
            $table->unsignedSmallInteger('status')->default(0)->comment('0-Pending, 1-Process, 2-Success, 3-Error');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};

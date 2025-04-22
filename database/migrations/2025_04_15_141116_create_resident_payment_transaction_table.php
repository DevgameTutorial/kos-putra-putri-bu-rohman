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
        Schema::create('resident_payment_transaction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monthly_bill_id')->constrained('resident_monthly_bill');
            $table->bigInteger('amount')->unsigned();
            $table->text('payment_proof');
            $table->timestamp('paid_at');
            $table->text('notes')->nullable();
            $table->string('status')->default('menunggu'); // disetujui, ditolak, menunggu
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->string('order_id')->nullable(); // Menyimpan order_id Midtrans
            $table->string('payment_token')->nullable(); // Menyimpan payment token Midtrans
            $table->string('payment_method')->nullable(); // Menyimpan metode pembayaran
            $table->string('payment_status')->nullable(); // Menyimpan status pembayaran dari gateway
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resident_payment_transaction');
    }
};

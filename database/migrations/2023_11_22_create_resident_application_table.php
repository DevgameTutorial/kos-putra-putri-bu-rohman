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
        Schema::create('resident_application', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('room_number');
            $table->string('payment_method'); //  pembayaran deposit atau pembayaran penuh
            $table->text('conversation_proof'); // Menyimpan array path ke file bukti percakapan
            $table->text('payment_proof'); // Menyimpan array path ke file bukti pembayaran
            $table->text('additional_info')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->text('admin_notes')->nullable(); // Catatan dari admin jika diperlukan
            $table->timestamp('processed_at')->nullable(); // Waktu diproses
            $table->foreignId('processed_by')->nullable()->constrained('users'); // Admin yang memproses
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resident_application');
    }
};
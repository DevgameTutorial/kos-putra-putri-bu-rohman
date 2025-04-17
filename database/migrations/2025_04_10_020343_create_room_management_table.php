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
        Schema::create('room_management', function (Blueprint $table) {
            $table->id();
            $table->integer('room_number')->unique();
            $table->string('room_type')->default('putra atau putri'); // putra, putri, putra atau putri
            $table->string('room_position')->default('kamar atas'); // kamar atas atau kamar bawah
            $table->string('room_size')->nullable();
            $table->string('status')->default('tersedia'); // tersedia, terisi, perbaikan
            $table->bigInteger('price')->unsigned();
            $table->bigInteger('deposit')->unsigned()->default(0);
            $table->text('facilities')->nullable();
            $table->text('description')->nullable();
            $table->text('photos')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('current_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_management');
    }
};

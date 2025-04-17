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
        Schema::create('user_profile', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('profile_picture')->nullable();
            $table->string('gender')->nullable(); //laki-laki, perempuan
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('id_card_number', 20)->nullable();
            $table->string('id_card_photo')->nullable();
            $table->string('family_card_number', 20)->nullable();
            $table->string('family_card_photo')->nullable();
            $table->string('emergency_name')->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->string('emergency_relationship', 50)->nullable();
            $table->text('emergency_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profile');
    }
};

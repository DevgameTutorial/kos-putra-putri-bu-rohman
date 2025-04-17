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
        Schema::create('resident_monthly_bill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_resident_id')->constrained('room_resident');
            $table->date('billing_month');
            $table->bigInteger('total_amount')->unsigned();
            $table->bigInteger('paid_amount')->unsigned()->default(0);
            $table->string('status')->default('belum lunas'); // lunas atau belum lunas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resident_montly_bill');
    }
};

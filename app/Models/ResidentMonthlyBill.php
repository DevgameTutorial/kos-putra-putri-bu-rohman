<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResidentMonthlyBill extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model
     */
    protected $table = 'resident_monthly_bill';

    /**
     * Atribut yang dapat diisi
     */
    protected $fillable = [
        'room_resident_id',
        'billing_month',
        'total_amount',
        'paid_amount',
        'status',
    ];

    /**
     * Atribut yang harus dikonversi menjadi tipe data khusus
     */
    protected $casts = [
        'billing_month' => 'date',
        'total_amount' => 'integer',
        'paid_amount' => 'integer',
    ];

    /**
     * Relasi dengan model RoomResident
     */
    public function roomResident()
    {
        return $this->belongsTo(RoomResident::class);
    }

    /**
     * Relasi dengan model ResidentPaymentTransaction
     */
    public function paymentTransactions()
    {
        return $this->hasMany(ResidentPaymentTransaction::class, 'monthly_bill_id');
    }
}
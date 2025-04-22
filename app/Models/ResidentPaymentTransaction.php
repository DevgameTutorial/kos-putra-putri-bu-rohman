<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ResidentMonthlyBill;
use App\Models\User;
use Carbon\Carbon;

class ResidentPaymentTransaction extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model
     */
    protected $table = 'resident_payment_transaction';

    /**
     * Atribut yang dapat diisi
     */
    protected $fillable = [
        'monthly_bill_id',
        'amount',
        'payment_proof',
        'paid_at',
        'notes',
        'status',
        'processed_at',
        'processed_by',
        'order_id',
        'payment_token',
        'payment_method',
        'payment_status',
    ];

    /**
     * Atribut yang harus dikonversi menjadi tipe data khusus
     */
    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Relasi dengan model ResidentMonthlyBill
     */
    public function monthlyBill()
    {
        return $this->belongsTo(ResidentMonthlyBill::class, 'monthly_bill_id');
    }

    /**
     * Relasi dengan model User untuk processor
     */
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Mendapatkan status dengan format yang sesuai
     */
    public function getFormattedStatusAttribute()
    {
        return ucfirst($this->status);
    }

    /**
     * Mendapatkan jumlah pembayaran dengan format mata uang
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Mendapatkan waktu pembayaran dengan format yang sesuai
     */
    public function getFormattedPaidAtAttribute()
    {
        return $this->paid_at->format('d M Y H:i');
    }
}

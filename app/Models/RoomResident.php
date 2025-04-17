<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomResident extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model
     */
    protected $table = 'room_resident';

    /**
     * Atribut yang dapat diisi
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'move_in_date',
        'move_out_date',
        'status',
        'monthly_price',
        'deposit',
        'notes',
    ];

    /**
     * Atribut yang harus dikonversi menjadi tipe data khusus
     */
    protected $casts = [
        'move_in_date' => 'date',
        'move_out_date' => 'date',
        'monthly_price' => 'integer',
        'deposit' => 'integer',
    ];

    /**
     * Relasi dengan model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi dengan model RoomManagement
     */
    public function room()
    {
        return $this->belongsTo(RoomManagement::class, 'room_id');
    }

    /**
     * Relasi dengan model ResidentMonthlyBill
     */
    public function monthlyBills()
    {
        return $this->hasMany(ResidentMonthlyBill::class);
    }
}
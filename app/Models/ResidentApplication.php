<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResidentApplication extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model
     */
    protected $table = 'resident_application';

    /**
     * Atribut yang dapat diisi
     */
    protected $fillable = [
        'user_id',
        'room_number',
        'payment_method',
        'conversation_proof',
        'payment_proof',
        'additional_info',
        'status',
        'admin_notes',
        'processed_at',
        'processed_by'
    ];

    /**
     * Atribut yang harus dikonversi menjadi tipe data khusus
     */
    protected $casts = [
        'processed_at' => 'datetime',
        'conversation_proof' => 'array',
        'payment_proof' => 'array',
    ];

    /**
     * Relasi dengan model User (pengaju)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi dengan model User (admin yang memproses)
     */
    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Mengatur nilai atribut conversation_proof
     *
     * @param mixed $value
     * @return void
     */
    public function setConversationProofAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['conversation_proof'] = json_encode(array_values(array_filter($value)));
        } else {
            $this->attributes['conversation_proof'] = json_encode([$value]);
        }
    }

    /**
     * Mengatur nilai atribut payment_proof
     *
     * @param mixed $value
     * @return void
     */
    public function setPaymentProofAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['payment_proof'] = json_encode(array_values(array_filter($value)));
        } else {
            $this->attributes['payment_proof'] = json_encode([$value]);
        }
    }
}

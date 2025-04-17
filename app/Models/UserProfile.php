<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini
     *
     * @var string
     */
    protected $table = 'user_profile';

    /**
     * Atribut yang dapat diisi secara massal
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'profile_picture',
        'gender',
        'address',
        'birth_date',
        'id_card_number',
        'id_card_photo',
        'family_card_number',
        'family_card_photo',
        'emergency_name',
        'emergency_phone',
        'emergency_relationship',
        'emergency_address',
    ];

    /**
     * Atribut yang harus dikonversi ke tipe data tertentu
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Mendapatkan user yang memiliki profil ini
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

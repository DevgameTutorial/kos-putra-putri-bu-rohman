<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomManagement extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini
     */
    protected $table = 'room_management';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable)
     */
    protected $fillable = [
        'room_number',
        'room_type',
        'room_position',
        'room_size',
        'status',
        'price',
        'deposit',
        'facilities',
        'description',
        'photos',
        'notes',
        'current_user_id',
    ];

    /**
     * Atribut yang perlu dikonversi
     */
    protected $casts = [
        'price' => 'integer',
        'deposit' => 'integer',
        'facilities' => 'array',
        'photos' => 'array',
    ];

    /**
     * Boot method untuk model ini
     * Mendaftarkan event handler yang memastikan data konsisten
     */
    protected static function boot()
    {
        parent::boot();

        // Sebelum menyimpan, pastikan photos adalah JSON string dari array
        static::saving(function ($model) {
            // Pastikan photos adalah JSON yang valid dari array
            $photos = $model->photos;
            if (is_array($photos)) {
                // Pastikan array difilter dari nilai null/kosong dan indeks berurutan
                $photos = array_values(array_filter($photos, function($item) {
                    return !is_null($item) && $item !== '';
                }));
                $model->attributes['photos'] = json_encode($photos);
                \Log::info('Model boot - saving - photos: ' . json_encode($photos));
            } else {
                // Jika bukan array, atur sebagai array kosong
                $model->attributes['photos'] = json_encode([]);
                \Log::info('Model boot - saving - bukan array, diatur sebagai array kosong');
            }
        });
    }

    /**
     * Mengatur nilai atribut photos
     *
     * @param mixed $value
     * @return void
     */
    public function setPhotosAttribute($value)
    {
        // Log untuk debugging tipe data dan nilai yang diterima
        \Log::info('setPhotosAttribute - Tipe data: ' . gettype($value));
        \Log::info('setPhotosAttribute - Isi: ' . (is_array($value) ? json_encode($value) : (string)$value));

        if (is_array($value)) {
            // Jika array kosong, atur sebagai array kosong di JSON
            if (empty($value)) {
                $this->attributes['photos'] = json_encode([]);
                \Log::info('Menyimpan array kosong');
                return;
            }

            // Pastikan semua elemen dalam array valid (tidak null atau empty string)
            $value = array_filter($value, function($item) {
                return !is_null($item) && $item !== '';
            });

            // Simpan array langsung sebagai JSON
            $this->attributes['photos'] = json_encode(array_values($value)); // array_values untuk memastikan indeks berurutan
            \Log::info('Menyimpan array: ' . json_encode(array_values($value)));
        } else if (is_string($value) && $this->isJson($value)) {
            // Jika sudah dalam bentuk JSON string, dekode untuk validasi isinya
            $decoded = json_decode($value, true);

            // Pastikan hasil decode adalah array
            if (!is_array($decoded)) {
                $decoded = [$decoded];
            }

            // Filter nilai null atau string kosong
            $decoded = array_filter($decoded, function($item) {
                return !is_null($item) && $item !== '';
            });

            // Encode kembali hasil filter
            $this->attributes['photos'] = json_encode(array_values($decoded));
            \Log::info('Menyimpan JSON string yang divalidasi: ' . json_encode(array_values($decoded)));
        } else if (!empty($value)) {
            // Jika bukan array atau JSON, tapi ada nilai, konversi ke array dengan satu elemen
            $this->attributes['photos'] = json_encode([$value]);
            \Log::info('Menyimpan nilai tunggal sebagai array: ' . json_encode([$value]));
        } else {
            // Jika tidak ada nilai atau null, simpan sebagai array kosong
            $this->attributes['photos'] = json_encode([]);
            \Log::info('Menyimpan array kosong karena nilai tidak valid');
        }
    }

    /**
     * Mendapatkan nilai atribut photos
     *
     * @param mixed $value
     * @return array
     */
    public function getPhotosAttribute($value)
    {
        // Log untuk debugging
        \Log::info('getPhotosAttribute - Nilai yang diambil: ' . ($value ?? 'null'));

        if ($value === null || $value === '') {
            \Log::info('getPhotosAttribute - Mengembalikan array kosong karena nilai null atau kosong');
            return [];
        }

        $decoded = json_decode($value, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            // Pastikan hasil decode adalah array (mungkin JSON object bukan array)
            if (!is_array($decoded)) {
                $decoded = [$decoded];
            }

            \Log::info('getPhotosAttribute - Mengembalikan hasil decode JSON: ' . json_encode($decoded));
            return $decoded;
        }

        // Jika format tidak valid, coba parse sebagai string dengan koma
        if (is_string($value) && strpos($value, ',') !== false) {
            $result = array_map('trim', explode(',', $value));
            \Log::info('getPhotosAttribute - Mengembalikan hasil split string: ' . json_encode($result));
            return $result;
        }

        // Jika masih tidak bisa diparsing, kembalikan sebagai array dengan satu elemen
        \Log::info('getPhotosAttribute - Mengembalikan nilai tunggal sebagai array: ' . json_encode([$value]));
        return [$value];
    }

    /**
     * Helper untuk memeriksa apakah string adalah JSON valid
     *
     * @param string $string
     * @return bool
     */
    private function isJson($string) {
        if (!is_string($string)) return false;

        json_decode($string);
        return (json_last_error() === JSON_ERROR_NONE);
    }

    /**
     * Relasi dengan model User (pengguna yang sedang menempati)
     */
    public function currentUser()
    {
        return $this->belongsTo(User::class, 'current_user_id');
    }

    /**
     * Relasi dengan model RoomResident
     */
    public function residents()
    {
        return $this->hasMany(RoomResident::class, 'room_id');
    }
}

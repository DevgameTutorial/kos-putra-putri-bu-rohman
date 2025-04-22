<?php

namespace App\Http\Controllers;

use App\Models\RoomManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class ManageRoomController extends Controller
{
    /**
     * Menampilkan daftar kamar
     */
    public function index()
    {
        $rooms = RoomManagement::all();
        return view('admin-layouts.room-management', compact('rooms'));
    }

    /**
     * Menampilkan form untuk menambah kamar baru
     */
    public function create()
    {
        return view('admin-layouts.manage-room');
    }

    /**
     * Memeriksa ketersediaan nomor kamar
     */
    public function checkRoomNumber($roomNumber)
    {
        $exists = RoomManagement::where('room_number', $roomNumber)->exists();
        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Nomor kamar sudah digunakan' : 'Nomor kamar tersedia'
        ]);
    }

    /**
     * Memastikan direktori images dan room-management ada
     * Fungsi ini akan membuat direktori jika belum ada
     */
    private function ensureDirectoriesExist()
    {
        // Pastikan folder images ada
        $imagesPath = public_path('images');
        if (!File::exists($imagesPath)) {
            File::makeDirectory($imagesPath, 0755, true);
        }

        // Pastikan folder room-management ada
        $roomManagementPath = public_path('images/room-management');
        if (!File::exists($roomManagementPath)) {
            File::makeDirectory($roomManagementPath, 0755, true);
        }

        return true;
    }

    /**
     * Menyimpan kamar baru ke database
     */
    public function store(Request $request)
    {
        // Log request yang masuk
        \Log::info('Store request received');
        \Log::info('Request type: ' . ($this->isAjaxRequest($request) ? 'AJAX' : 'Regular Form'));

        // Validasi input
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|integer|min:1|unique:room_management,room_number',
            'type' => 'required|string|in:putra,putri,putra atau putri',
            'floor' => 'nullable|string|in:atas,bawah',
            'size' => 'nullable|string|max:20',
            'status' => 'required|string|in:available,occupied,maintenance',
            'price' => 'required|numeric|min:0',
            'deposit' => 'nullable|numeric|min:0',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string',
            'other_facilities' => 'nullable|string',
            'description' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            'photo1' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo2' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo3' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo4' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo5' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'deleted_photos' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($this->isAjaxRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all()),
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Siapkan data untuk disimpan
        $roomData = [
            'room_number' => $request->room_number,
            'room_type' => $request->type, // Mapping dari 'type' ke 'room_type'
            'room_position' => $request->floor ? 'kamar ' . $request->floor : 'kamar atas', // Tambahkan "kamar " di depan nilai floor
            'room_size' => $request->size,
            'status' => $this->mapStatus($request->status), // Map status dari bahasa Inggris ke bahasa Indonesia
            'price' => str_replace('.', '', str_replace(',', '', $request->price)), // Hapus semua pemisah ribuan
            'deposit' => $request->deposit ? str_replace('.', '', str_replace(',', '', $request->deposit)) : 0,
            'description' => $request->description,
            'notes' => $request->notes,
        ];

        // Proses fasilitas
        $facilities = $request->facilities ?? [];
        if ($request->other_facilities) {
            $otherFacilities = explode(',', $request->other_facilities);
            foreach ($otherFacilities as $facility) {
                $facility = trim($facility);
                if ($facility) {
                    $facilities[] = $facility;
                }
            }
        }
        $roomData['facilities'] = $facilities;

        // Pastikan direktori utama tersedia
        $this->ensureDirectoriesExist();

        // Buat direktori penyimpanan untuk kamar ini jika belum ada
        $uploadPath = 'images/room-management/' . $request->room_number;
        $fullPath = public_path($uploadPath);

        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }

        // Proses upload foto dari 5 input file terpisah
        $photos = [];
        for ($i = 1; $i <= 5; $i++) {
            $fieldName = 'photo' . $i;
            if ($request->hasFile($fieldName)) {
                $photo = $request->file($fieldName);
                $fileName = uniqid() . '_' . $photo->getClientOriginalName();
                $photo->move($fullPath, $fileName);
                $newPhotoPath = $uploadPath . '/' . $fileName;

                // Cek apakah ini menggantikan foto yang ada atau menambah baru
                $index = $i - 1; // Konversi nomor input (1-5) ke indeks array (0-4)

                // Jika ada foto di indeks ini, hapus file fisiknya terlebih dahulu
                if (isset($photos[$index]) && File::exists(public_path($photos[$index]))) {
                    File::delete(public_path($photos[$index]));
                    \Log::info('Menghapus foto lama di indeks ' . $index . ': ' . $photos[$index]);
                }

                // Jika indeks sudah ada, ganti dengan foto baru
                if (isset($photos[$index])) {
                    $photos[$index] = $newPhotoPath;
                    \Log::info('Mengganti foto di indeks ' . $index . ' dengan: ' . $newPhotoPath);
                }
                // Jika indeks belum ada tapi masih dalam batas 5 foto, tambahkan
                else if (count($photos) < 5) {
                    // Pastikan array terisi secara berurutan
                    if ($index > count($photos)) {
                        // Jika ada gap, isi dengan foto baru di akhir array
                        $photos[] = $newPhotoPath;
                    } else {
                        // Jika tidak ada gap, tambahkan di indeks yang sesuai
                        $photos[$index] = $newPhotoPath;
                    }
                    \Log::info('Menambahkan foto baru di indeks ' . $index . ': ' . $newPhotoPath);
                } else {
                    \Log::warning('Tidak dapat menambahkan foto, sudah mencapai batas maksimum 5 foto.');
                }
            }
        }

        // Re-indekskan array foto untuk memastikan indeks berurutan
        $photos = array_values($photos);

        // Simpan array foto ke dalam data kamar
        $roomData['photos'] = $photos;

        // Pastikan photos adalah array yang valid
        if (!is_array($roomData['photos'])) {
            $roomData['photos'] = [];
        }

        // Debug log untuk memverifikasi format array foto
        \Log::info('Final photos array sebelum disimpan: ' . json_encode($roomData['photos']));

        try {
            // Menggunakan transaction untuk memastikan data tersimpan dengan benar
            DB::beginTransaction();

            // Simpan data kamar
            $room = RoomManagement::create($roomData);

            // Debug log setelah tersimpan
            \Log::info('Data foto setelah disimpan: ' . json_encode($room->photos));
            \Log::info('Store method finishing, preparing response');

            DB::commit();

            // Siapkan data respons
            $message = 'Kamar berhasil ditambahkan!';

            // Untuk AJAX request
            if ($this->isAjaxRequest($request)) {
                \Log::info('Returning JSON response for AJAX request');
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('admin.room-management'),
                    'data' => $room
                ]);
            }

            \Log::info('Redirecting for regular form submission');
            // Gunakan flash session daripada parameter URL
            return redirect()->route('admin.room-management')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            // Log error
            \Log::error('Error saat menyimpan kamar: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            if ($this->isAjaxRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan form untuk edit kamar
     */
    public function edit($id)
    {
        $room = RoomManagement::findOrFail($id);
        return view('admin-layouts.manage-room', compact('room'));
    }

    /**
     * Memperbarui data kamar
     */
    public function update(Request $request, $id)
    {
        // Log request yang masuk
        \Log::info('Update request received for room #' . $id);
        \Log::info('Request type: ' . ($this->isAjaxRequest($request) ? 'AJAX' : 'Regular Form'));

        // Debug log untuk melihat nilai deleted_photos
        \Log::info('Nilai deleted_photos yang diterima dari request: ' . ($request->deleted_photos ?? 'null'));

        // Ambil data kamar yang akan diperbarui
        $room = RoomManagement::findOrFail($id);

        // Validasi input
        $validator = Validator::make($request->all(), [
            'room_number' => 'required|integer|min:1|unique:room_management,room_number,' . $id,
            'type' => 'required|string|in:putra,putri,putra atau putri',
            'floor' => 'nullable|string|in:atas,bawah',
            'size' => 'nullable|string|max:20',
            'status' => 'required|string|in:available,occupied,maintenance',
            'price' => 'required|numeric|min:0',
            'deposit' => 'nullable|numeric|min:0',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string',
            'other_facilities' => 'nullable|string',
            'description' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            'photo1' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo2' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo3' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo4' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo5' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'deleted_photos' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($this->isAjaxRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all()),
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Siapkan data untuk diperbarui
        $roomData = [
            'room_number' => $request->room_number,
            'room_type' => $request->type,
            'room_position' => $request->floor ? 'kamar ' . $request->floor : 'kamar atas', // Tambahkan "kamar " di depan nilai floor
            'room_size' => $request->size,
            'status' => $this->mapStatus($request->status), // Map status dari bahasa Inggris ke bahasa Indonesia
            'price' => str_replace('.', '', str_replace(',', '', $request->price)), // Hapus semua pemisah ribuan
            'deposit' => $request->deposit ? str_replace('.', '', str_replace(',', '', $request->deposit)) : 0,
            'description' => $request->description,
            'notes' => $request->notes,
        ];

        // Proses fasilitas
        $facilities = $request->facilities ?? [];
        if ($request->other_facilities) {
            $otherFacilities = explode(',', $request->other_facilities);
            foreach ($otherFacilities as $facility) {
                $facility = trim($facility);
                if ($facility) {
                    $facilities[] = $facility;
                }
            }
        }
        $roomData['facilities'] = $facilities;

        // Pastikan direktori utama tersedia
        $this->ensureDirectoriesExist();

        // Inisialisasi array foto dengan foto yang sudah ada
        $photos = is_array($room->photos) ? $room->photos : [];
        \Log::info('Foto yang sudah ada: ' . json_encode($photos));

        // Proses penghapusan foto yang ditandai untuk dihapus
        if ($request->has('deleted_photos') && !empty($request->deleted_photos)) {
            try {
                \Log::info('Memproses deleted_photos: ' . $request->deleted_photos);

                // Normalisasi nilai JSON
                $jsonString = $request->deleted_photos;

                // Jika string diawali dan diakhiri dengan tanda kutip, hapus
                if (substr($jsonString, 0, 1) === '"' && substr($jsonString, -1) === '"') {
                    $jsonString = substr($jsonString, 1, -1);
                    \Log::info('Setelah menghapus tanda kutip luar: ' . $jsonString);
                }

                // Coba parse JSON
                $deletedPhotos = json_decode($jsonString, true);

                // Jika gagal decode sebagai array, coba decode sebagai string (mungkin double-encoded)
                if (!is_array($deletedPhotos)) {
                    \Log::warning('Gagal decode sebagai array, mencoba decode string: ' . $jsonString);
                    $deletedPhotos = json_decode(str_replace('\\"', '"', $jsonString), true);
                }

                // Jika masih bukan array, coba parsing manual
                if (!is_array($deletedPhotos)) {
                    \Log::warning('Gagal decode JSON, mencoba parsing manual');
                    // Hapus bracket awal dan akhir
                    $cleanString = trim($jsonString, '[]');
                    // Split berdasarkan koma, lalu bersihkan tanda kutip
                    $items = explode(',', $cleanString);
                    $deletedPhotos = [];
                    foreach ($items as $item) {
                        $cleanItem = trim(trim($item), '"\'');
                        if (!empty($cleanItem)) {
                            $deletedPhotos[] = $cleanItem;
                        }
                    }
                }

                \Log::info('Hasil decode deleted_photos: ' . json_encode($deletedPhotos));

                if (is_array($deletedPhotos) && count($deletedPhotos) > 0) {
                    \Log::info('Menghapus foto yang ditandai (' . count($deletedPhotos) . ' foto): ' . json_encode($deletedPhotos));

                    // Array untuk menyimpan foto yang berhasil dihapus
                    $successfullyDeleted = [];

                    foreach ($deletedPhotos as $photoToDelete) {
                        \Log::info('Memproses foto untuk dihapus: ' . $photoToDelete);

                        // Cari foto berdasarkan nama file
                        $fileName = basename($photoToDelete);
                        $key = -1;

                        // Method 1: Cari berdasarkan basename
                        foreach ($photos as $index => $photo) {
                            if (basename($photo) === $fileName) {
                                $key = $index;
                                \Log::info('Foto ditemukan dengan basename di index: ' . $key);
                                break;
                            }
                        }

                        // Method 2: Cari berdasarkan path lengkap
                        if ($key === -1) {
                            $key = array_search($photoToDelete, $photos);
                            if ($key !== false) {
                                \Log::info('Foto ditemukan dengan path lengkap di index: ' . $key);
                            }
                        }

                        // Method 3: Cari berdasarkan string partial
                        if ($key === -1) {
                            foreach ($photos as $index => $photo) {
                                if (strpos($photo, $fileName) !== false) {
                                    $key = $index;
                                    \Log::info('Foto ditemukan dengan partial string di index: ' . $key);
                                    break;
                                }
                            }
                        }

                        if ($key !== -1 && isset($photos[$key])) {
                            // Hapus file dari storage
                            $photoPath = $photos[$key];
                            if (File::exists(public_path($photoPath))) {
                                File::delete(public_path($photoPath));
                                \Log::info('File berhasil dihapus dari storage: ' . $photoPath);
                            } else {
                                \Log::warning('File tidak ditemukan di disk: ' . $photoPath);
                            }

                            // Tambahkan ke array foto yang berhasil dihapus
                            $successfullyDeleted[] = $photoPath;

                            // Hapus dari array
                            unset($photos[$key]);
                            \Log::info('Foto berhasil dihapus dari array photos dengan index: ' . $key);
                        } else {
                            \Log::warning('Foto tidak ditemukan dalam array photos: ' . $photoToDelete);
                            \Log::info('Array photos saat ini: ' . json_encode($photos));
                        }
                    }

                    // Reindex array untuk memastikan indeks berurutan
                    $photos = array_values($photos);
                    \Log::info('Array photos setelah dihapus dan di-reindex: ' . json_encode($photos));

                    // Log jumlah foto yang berhasil dihapus
                    \Log::info('Jumlah foto yang berhasil dihapus: ' . count($successfullyDeleted));
                    \Log::info('Jumlah foto yang tersisa: ' . count($photos));

                    // PENTING: Update roomData dengan array foto yang sudah diperbarui
                    $roomData['photos'] = $photos;
                } else {
                    \Log::warning('Format deleted_photos tidak valid atau kosong: ' . $request->deleted_photos);
                }
            } catch (\Exception $e) {
                \Log::error('Error saat memproses foto yang dihapus: ' . $e->getMessage());
                \Log::error('Nilai deleted_photos: ' . $request->deleted_photos);
                \Log::error('Stack trace: ' . $e->getTraceAsString());
            }
        }

        // Jika nomor kamar berubah, pindahkan semua foto ke direktori baru
        if ($room->room_number != $request->room_number) {
            $oldDirectory = 'images/room-management/' . $room->room_number;
            $newDirectory = 'images/room-management/' . $request->room_number;

            // Buat direktori baru jika belum ada
            $newPath = public_path($newDirectory);
            if (!File::exists($newPath)) {
                File::makeDirectory($newPath, 0755, true);
                \Log::info('Membuat direktori baru: ' . $newPath);
            }

            // Pindahkan semua file dari direktori lama ke direktori baru
            if (File::exists(public_path($oldDirectory))) {
                $updatedPhotos = [];
                // Perbarui path pada array photos
                foreach ($photos as $photo) {
                    $fileName = basename($photo);
                    $newPhotoPath = $newDirectory . '/' . $fileName;

                    // Pindahkan file fisik jika file ada
                    if (File::exists(public_path($photo))) {
                        File::move(public_path($photo), public_path($newPhotoPath));
                        $updatedPhotos[] = $newPhotoPath;
                        \Log::info('Memindahkan foto dari ' . $photo . ' ke ' . $newPhotoPath);
                    }
                }

                // Update array photos dengan path yang baru
                $photos = $updatedPhotos;

                // Hapus direktori lama jika kosong
                if (count(File::files(public_path($oldDirectory))) === 0) {
                    File::deleteDirectory(public_path($oldDirectory));
                    \Log::info('Menghapus direktori lama: ' . $oldDirectory);
                }
            }
        }

        // Tentukan direktori upload yang benar
        $uploadPath = 'images/room-management/' . $request->room_number;
        $fullPath = public_path($uploadPath);

        // Pastikan direktori untuk kamar itu ada
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
            \Log::info('Membuat direktori baru: ' . $fullPath);
        }

        // Proses upload foto dari 5 input file terpisah
        for ($i = 1; $i <= 5; $i++) {
            $fieldName = 'photo' . $i;
            if ($request->hasFile($fieldName)) {
                $photo = $request->file($fieldName);
                $fileName = uniqid() . '_' . $photo->getClientOriginalName();
                $photo->move($fullPath, $fileName);
                $newPhotoPath = $uploadPath . '/' . $fileName;

                // Cek apakah ini menggantikan foto yang ada atau menambah baru
                $index = $i - 1; // Konversi nomor input (1-5) ke indeks array (0-4)

                // Jika ada foto di indeks ini, hapus file fisiknya terlebih dahulu
                if (isset($photos[$index]) && File::exists(public_path($photos[$index]))) {
                    File::delete(public_path($photos[$index]));
                    \Log::info('Menghapus foto lama di indeks ' . $index . ': ' . $photos[$index]);
                }

                // Jika indeks sudah ada, ganti dengan foto baru
                if (isset($photos[$index])) {
                    $photos[$index] = $newPhotoPath;
                    \Log::info('Mengganti foto di indeks ' . $index . ' dengan: ' . $newPhotoPath);
                }
                // Jika indeks belum ada tapi masih dalam batas 5 foto, tambahkan
                else if (count($photos) < 5) {
                    // Pastikan array terisi secara berurutan
                    if ($index > count($photos)) {
                        // Jika ada gap, isi dengan foto baru di akhir array
                        $photos[] = $newPhotoPath;
                    } else {
                        // Jika tidak ada gap, tambahkan di indeks yang sesuai
                        $photos[$index] = $newPhotoPath;
                    }
                    \Log::info('Menambahkan foto baru di indeks ' . $index . ': ' . $newPhotoPath);
                } else {
                    \Log::warning('Tidak dapat menambahkan foto, sudah mencapai batas maksimum 5 foto.');
                }
            }
        }

        // Re-indekskan array foto untuk memastikan indeks berurutan
        $photos = array_values($photos);

        // Simpan array foto ke dalam data kamar
        $roomData['photos'] = $photos;

        // Pastikan photos adalah array yang valid
        if (!is_array($roomData['photos'])) {
            $roomData['photos'] = [];
        }

        // Debug log untuk memverifikasi format array foto
        \Log::info('Final photos array sebelum diupdate: ' . json_encode($roomData['photos']));

        try {
            // Menggunakan transaction untuk memastikan data tersimpan dengan benar
            DB::beginTransaction();

            // Perbarui data kamar
            $room->update($roomData);

            // Debug log setelah tersimpan
            \Log::info('Data foto setelah diupdate: ' . json_encode($room->photos));
            \Log::info('Update method finishing, preparing response');

            DB::commit();

            // Siapkan data respons
            $message = 'Kamar berhasil diperbarui!';

            // Untuk AJAX request
            if ($this->isAjaxRequest($request)) {
                \Log::info('Returning JSON response for AJAX request');
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('admin.room-management'),
                    'data' => $room
                ]);
            }

            \Log::info('Redirecting for regular form submission');
            // Gunakan flash session daripada parameter URL
            return redirect()->route('admin.room-management')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            // Log error
            \Log::error('Error saat memperbarui kamar: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            if ($this->isAjaxRequest($request)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menghapus foto dari kamar
     */
    public function deletePhoto(Request $request)
    {
        $photo = $request->input('photo');

        // Dapatkan nama file dari path
        $fileName = basename($photo);

        // Cari kamar berdasarkan nama file foto
        $room = null;
        $rooms = RoomManagement::all();

        foreach ($rooms as $r) {
            if (!is_array($r->photos)) continue;

            foreach ($r->photos as $p) {
                if (basename($p) === $fileName) {
                    $room = $r;
                    break 2;
                }
            }
        }

        if (!$room) {
            \Log::error('Foto tidak ditemukan: ' . $photo);
            return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan']);
        }

        try {
            // Ambil daftar foto dari kamar
            $photos = $room->photos;

            // Temukan indeks foto yang akan dihapus
            $index = array_search($photo, $photos);
            if ($index === false) {
                // Coba cari berdasarkan nama file saja
                foreach ($photos as $i => $p) {
                    if (basename($p) === $fileName) {
                        $index = $i;
                        break;
                    }
                }
            }

            if ($index === false) {
                \Log::error('Foto tidak ditemukan dalam daftar foto kamar: ' . $photo);
                return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan dalam daftar kamar']);
            }

            // Hapus foto dari array
            unset($photos[$index]);
            $photos = array_values($photos); // Re-index array

            // Hapus file fisik
            if (File::exists(public_path($photo))) {
                File::delete(public_path($photo));
            } else {
                \Log::warning('File foto tidak ditemukan di sistem: ' . public_path($photo));
            }

            // Update data kamar
            $room->photos = $photos;
            $room->save();

            $message = 'Foto berhasil dihapus';

            // Jika AJAX request
            if ($this->isAjaxRequest($request)) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('admin.edit-room', ['id' => $room->id])
                ]);
            }

            // Redirect dengan flash message
            return redirect()->route('admin.edit-room', ['id' => $room->id])->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error saat menghapus foto: ' . $e->getMessage());

            if ($this->isAjaxRequest($request)) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Memetakan status dari bahasa Inggris ke bahasa Indonesia
     */
    private function mapStatus($status)
    {
        $statusMap = [
            'available' => 'tersedia',
            'occupied' => 'terisi',
            'maintenance' => 'perbaikan'
        ];

        return $statusMap[$status] ?? 'tersedia';
    }

    /**
     * Fungsi untuk memeriksa apakah request adalah AJAX
     */
    private function isAjaxRequest($request)
    {
        return $request->ajax() ||
               $request->wantsJson() ||
               $request->header('X-Requested-With') == 'XMLHttpRequest' ||
               $request->has('ajax_request');
    }
}

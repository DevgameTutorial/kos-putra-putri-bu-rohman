<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\ResidentApplication;
use App\Models\User;
use App\Models\RoomManagement;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ResidentApplicationController extends Controller
{
    /**
     * Menampilkan halaman formulir pengajuan penghuni kos
     */
    public function index()
    {
        // Ambil semua kamar yang tersedia
        $availableRooms = RoomManagement::where('status', 'tersedia')->get();

        // Cek apakah pengguna sudah memiliki pengajuan yang aktif
        $existingApplication = ResidentApplication::where('user_id', Auth::id())
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderBy('created_at', 'desc')
            ->first();

        // Data ruangan untuk pengajuan yang sudah ada
        $roomData = null;
        if ($existingApplication) {
            $roomData = RoomManagement::where('room_number', $existingApplication->room_number)->first();
        }

        return view('anyone-layouts.resident-application', [
            'availableRooms' => $availableRooms,
            'existingApplication' => $existingApplication,
            'roomData' => $roomData
        ]);
    }

    /**
     * Menyimpan data pengajuan penghuni kos
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'room_number' => 'required|string|exists:room_management,room_number',
            'payment_method' => 'required|string|in:deposit,lunas',
            'conversation_proof' => 'required|array|min:1',
            'conversation_proof.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'payment_proof' => 'required|array|min:1',
            'payment_proof.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'additional_info' => 'nullable|string|max:500',
        ], [
            'room_number.required' => 'Kamar harus dipilih',
            'room_number.exists' => 'Nomor kamar yang dipilih tidak valid',
            'payment_method.required' => 'Metode pembayaran harus dipilih',
            'payment_method.in' => 'Metode pembayaran tidak valid',
            'conversation_proof.required' => 'Bukti percakapan harus diunggah',
            'conversation_proof.min' => 'Setidaknya satu bukti percakapan harus diunggah',
            'conversation_proof.*.mimes' => 'Bukti percakapan harus berformat JPG, PNG, atau PDF',
            'conversation_proof.*.max' => 'Ukuran file bukti percakapan maksimal 5MB',
            'payment_proof.required' => 'Bukti pembayaran harus diunggah',
            'payment_proof.min' => 'Setidaknya satu bukti pembayaran harus diunggah',
            'payment_proof.*.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF',
            'payment_proof.*.max' => 'Ukuran file bukti pembayaran maksimal 5MB',
        ]);

        // Cek apakah pengguna sudah memiliki pengajuan yang aktif
        $existingApplication = ResidentApplication::where('user_id', Auth::id())
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->first();

        if ($existingApplication) {
            return redirect()->route('resident.application.index')
                ->with('error', 'Anda sudah memiliki pengajuan yang aktif. Silakan batalkan pengajuan sebelumnya terlebih dahulu.');
        }

        // Cek apakah kamar masih tersedia
        $room = RoomManagement::where('room_number', $request->room_number)
                             ->where('status', 'tersedia')
                             ->first();

        if (!$room) {
            return redirect()->route('resident.application.index')
                ->with('error', 'Kamar yang dipilih sudah tidak tersedia. Silakan pilih kamar lain.');
        }

        // Pastikan direktori penyimpanan dasar ada
        $mainDirCreated = $this->ensureDirectoriesExist();
        if (!$mainDirCreated) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat direktori penyimpanan. Mohon coba lagi nanti atau hubungi administrator.');
        }

        // Buat direktori penyimpanan khusus untuk aplikasi penghuni ini
        $userId = Auth::id();
        $timestamp = time();

        // Tentukan path sesuai permintaan user
        $conversationProofPath = 'images/resident-application/' . $userId . '/conversation_proof/' . $timestamp;
        $paymentProofPath = 'images/resident-application/' . $userId . '/payment_proof/' . $timestamp;

        // Pastikan direktori ada
        $conversationDirCreated = $this->ensureDirectoryExists($conversationProofPath);
        $paymentDirCreated = $this->ensureDirectoryExists($paymentProofPath);

        if (!$conversationDirCreated || !$paymentDirCreated) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat direktori penyimpanan. Mohon coba lagi nanti atau hubungi administrator.');
        }

        try {
            // Upload file bukti percakapan
            $conversationProofs = [];
            if ($request->hasFile('conversation_proof')) {
                foreach ($request->file('conversation_proof') as $index => $file) {
                    if ($file && $file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = 'conversation_' . ($index + 1) . '_' . time() . '.' . $extension;

                        try {
                            // Cek apakah file berhasil dipindahkan
                            if ($file->move(public_path($conversationProofPath), $filename)) {
                                $conversationProofs[] = $conversationProofPath . '/' . $filename;
                            } else {
                                throw new \Exception('Gagal mengunggah file bukti percakapan');
                            }
                        } catch (\Exception $e) {
                            Log::error('Gagal upload file: ' . $e->getMessage());
                            throw new \Exception('Gagal mengunggah file bukti percakapan: ' . $e->getMessage());
                        }
                    }
                }
            }

            // Upload file bukti pembayaran
            $paymentProofs = [];
            if ($request->hasFile('payment_proof')) {
                foreach ($request->file('payment_proof') as $index => $file) {
                    if ($file && $file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = 'payment_' . ($index + 1) . '_' . time() . '.' . $extension;

                        try {
                            // Cek apakah file berhasil dipindahkan
                            if ($file->move(public_path($paymentProofPath), $filename)) {
                                $paymentProofs[] = $paymentProofPath . '/' . $filename;
                            } else {
                                throw new \Exception('Gagal mengunggah file bukti pembayaran');
                            }
                        } catch (\Exception $e) {
                            Log::error('Gagal upload file: ' . $e->getMessage());
                            throw new \Exception('Gagal mengunggah file bukti pembayaran: ' . $e->getMessage());
                        }
                    }
                }
            }

            // Cek apakah ada file yang terunggah
            if (empty($conversationProofs)) {
                throw new \Exception('Tidak ada bukti percakapan yang berhasil diunggah');
            }

            if (empty($paymentProofs)) {
                throw new \Exception('Tidak ada bukti pembayaran yang berhasil diunggah');
            }

            // Simpan data pengajuan
            $application = new ResidentApplication();
            $application->user_id = Auth::id();
            $application->room_number = $request->room_number;
            $application->payment_method = $request->payment_method;
            $application->conversation_proof = $conversationProofs;
            $application->payment_proof = $paymentProofs;
            $application->additional_info = $request->additional_info;
            $application->status = 'menunggu'; // Status default: menunggu persetujuan
            $application->save();

            return redirect()->route('resident.application.index')
                ->with('success', 'Pengajuan penghuni berhasil dikirim. Silakan tunggu persetujuan dari admin.');
        } catch (\Exception $e) {
            // Log error
            Log::error('Error saat menyimpan pengajuan penghuni: ' . $e->getMessage());

            // Hapus file yang sudah terupload jika terjadi kesalahan
            $this->cleanupUploadedFiles($conversationProofs ?? []);
            $this->cleanupUploadedFiles($paymentProofs ?? []);

            // Hapus direktori yang sudah dibuat jika kosong
            $this->cleanupEmptyDirectories([$conversationProofPath, $paymentProofPath]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunggah file: ' . $e->getMessage());
        }
    }

    /**
     * Membatalkan pengajuan penghuni kos
     * agar pengguna dapat mengajukan kembali
     */
    public function cancel($id)
    {
        try {
            // Cek apakah pengajuan ada dan milik pengguna yang sedang login
            $application = ResidentApplication::where('id', $id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$application) {
                return redirect()->route('resident.application.index')
                    ->with('error', 'Pengajuan tidak ditemukan atau tidak dapat dibatalkan.');
            }

            // Pastikan status pengajuan masih menunggu atau ditolak
            if ($application->status === 'disetujui') {
                return redirect()->route('resident.application.index')
                    ->with('error', 'Pengajuan yang sudah disetujui tidak dapat dibatalkan.');
            }

            // Simpan path file untuk dihapus nanti
            $filesToDelete = array_merge(
                $application->conversation_proof ?? [],
                $application->payment_proof ?? []
            );

            // Simpan direktori untuk dihapus jika kosong
            $directories = [];
            if (!empty($application->conversation_proof)) {
                foreach ($application->conversation_proof as $path) {
                    $dir = dirname(public_path($path));
                    if (is_dir($dir) && !in_array($dir, $directories)) {
                        $directories[] = $dir;
                    }
                }
            }
            if (!empty($application->payment_proof)) {
                foreach ($application->payment_proof as $path) {
                    $dir = dirname(public_path($path));
                    if (is_dir($dir) && !in_array($dir, $directories)) {
                        $directories[] = $dir;
                    }
                }
            }

            // Hapus pengajuan dari database
            $deleted = $application->delete();

            if (!$deleted) {
                throw new \Exception('Gagal menghapus data pengajuan dari database');
            }

            // Hapus bukti-bukti yang diunggah
            $this->cleanupUploadedFiles($filesToDelete);

            // Hapus direktori kosong
            foreach ($directories as $dir) {
                if (is_dir($dir) && count(scandir($dir)) <= 2) { // hanya . dan ..
                    try {
                        rmdir($dir);
                    } catch (\Exception $e) {
                        Log::warning('Gagal menghapus direktori kosong: ' . $dir . ' - ' . $e->getMessage());
                    }
                }
            }

            return redirect()->route('resident.application.index')
                ->with('success', 'Pengajuan berhasil dibatalkan.');
        } catch (\Exception $e) {
            Log::error('Error saat membatalkan pengajuan: ' . $e->getMessage());
            return redirect()->route('resident.application.index')
                ->with('error', 'Terjadi kesalahan saat membatalkan pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Membersihkan file yang sudah terupload jika terjadi kesalahan
     *
     * @param array $files Array path file yang akan dihapus
     */
    private function cleanupUploadedFiles(array $files)
    {
        foreach ($files as $filePath) {
            $fullPath = public_path($filePath);
            if (File::exists($fullPath)) {
                try {
                    File::delete($fullPath);
                } catch (\Exception $e) {
                    Log::warning('Gagal menghapus file: ' . $fullPath . ' - ' . $e->getMessage());
                }
            }
        }
    }

    /**
     * Membersihkan direktori kosong
     *
     * @param array $directories Array path direktori yang akan dihapus jika kosong
     */
    private function cleanupEmptyDirectories(array $directories)
    {
        foreach ($directories as $directory) {
            $fullPath = public_path($directory);
            if (is_dir($fullPath) && count(scandir($fullPath)) <= 2) { // hanya . dan ..
                try {
                    rmdir($fullPath);
                } catch (\Exception $e) {
                    Log::warning('Gagal menghapus direktori kosong: ' . $fullPath . ' - ' . $e->getMessage());
                }
            }
        }
    }

    /**
     * Memastikan direktori untuk penyimpanan file ada
     *
     * @return bool
     */
    private function ensureDirectoriesExist()
    {
        $paths = [
            'images/resident-application'
        ];

        foreach ($paths as $path) {
            if (!$this->ensureDirectoryExists($path)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Memastikan direktori spesifik ada
     *
     * @param string $path
     * @return bool
     */
    private function ensureDirectoryExists($path)
    {
        $fullPath = public_path($path);

        // Cek apakah direktori sudah ada
        if (File::exists($fullPath)) {
            return true;
        }

        try {
            // Buat direktori dengan permission 0755 (read/write untuk owner, read untuk lainnya)
            $created = File::makeDirectory($fullPath, 0755, true);

            if (!$created) {
                // Log kesalahan jika gagal membuat direktori
                Log::error("Gagal membuat direktori: {$fullPath}");
                return false;
            }

            // Periksa apakah direktori berhasil dibuat dan dapat ditulis
            if (!is_writable($fullPath)) {
                Log::error("Direktori tidak dapat ditulis: {$fullPath}");
                // Coba ubah permission
                chmod($fullPath, 0755);
            }

            return true;
        } catch (\Exception $e) {
            // Tangkap semua exception yang mungkin terjadi
            Log::error("Exception saat membuat direktori {$fullPath}: " . $e->getMessage());
            return false;
        }
    }
}

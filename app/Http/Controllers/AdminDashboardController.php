<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin
     */
    public function index()
    {
        // Memeriksa akses pengguna
        if (auth()->user()->grant_access !== 'admin' && auth()->user()->grant_access !== 'super admin') {
            return redirect()->route('guest.dashboard');
        }

        // Mengambil data statistik kamar
        $totalKamar = RoomManagement::count();
        $kamarTerisi = RoomManagement::where('status', 'terisi')->count();
        $kamarKosong = RoomManagement::whereIn('status', ['tersedia', 'perbaikan'])->count();

        // Data dummy untuk tampilan awal
        $bookingTerbaru = [
            (object) ['nama' => 'Ahmad Fadli', 'kamar' => '101', 'tanggal' => '2023-05-01', 'status' => 'Menunggu'],
            (object) ['nama' => 'Siti Nurhaliza', 'kamar' => '203', 'tanggal' => '2023-04-30', 'status' => 'Disetujui'],
        ];

        $pembayaranTerakhir = [
            (object) ['nama' => 'Budi Santoso', 'kamar' => '102', 'jumlah' => 750000, 'status' => 'Berhasil'],
            (object) ['nama' => 'Dian Sastro', 'kamar' => '204', 'jumlah' => 800000, 'status' => 'Menunggu'],
        ];

        $keluhanTerbaru = [
            (object) ['nama' => 'Rudi Hartono', 'kamar' => '105', 'tanggal' => '2023-04-29', 'deskripsi' => 'Air tidak mengalir', 'status' => 'Diproses'],
            (object) ['nama' => 'Dewi Safitri', 'kamar' => '202', 'tanggal' => '2023-04-28', 'deskripsi' => 'Lampu kamar mandi mati', 'status' => 'Baru'],
        ];

        $notifikasiBelumTerbaca = [
            (object) ['judul' => 'Booking Baru', 'pesan' => 'Ahmad Fadli telah memesan kamar 101', 'waktu' => '1 jam yang lalu', 'tipe' => 'booking'],
            (object) ['judul' => 'Pembayaran Diterima', 'pesan' => 'Pembayaran Budi Santoso telah diterima', 'waktu' => '3 jam yang lalu', 'tipe' => 'pembayaran'],
        ];

        return view('admin-layouts.admin-dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarKosong',
            'bookingTerbaru',
            'pembayaranTerakhir',
            'keluhanTerbaru',
            'notifikasiBelumTerbaca'
        ));
    }
}

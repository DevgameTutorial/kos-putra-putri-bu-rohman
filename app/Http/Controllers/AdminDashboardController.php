<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;
use App\Models\ResidentPaymentTransaction;
use App\Models\User;
use Carbon\Carbon;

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

        // Mengambil total penghuni aktif
        $penghuniAktif = User::where('grant_access', 'penghuni kos')->where('status', 'aktif')->count();

        // Mengambil total tagihan belum lunas
        $tagihanBelumLunas = ResidentPaymentTransaction::where('status', 'menunggu')->count();

        // Mengambil total booking menunggu
        $bookingMenunggu = 0; // Ini perlu disesuaikan dengan model booking yang ada

        // Mengambil data transaksi pembayaran terakhir
        $pembayaranTerakhir = ResidentPaymentTransaction::with(['monthlyBill.roomResident.user', 'monthlyBill.roomResident.room'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($transaksi) {
                $kamar = '';
                $nama = '';
                $residentId = null;

                if ($transaksi->monthlyBill && $transaksi->monthlyBill->roomResident) {
                    $residentId = $transaksi->monthlyBill->roomResident->id;

                    if ($transaksi->monthlyBill->roomResident->user) {
                        $nama = $transaksi->monthlyBill->roomResident->user->fullname;
                    }

                    if ($transaksi->monthlyBill->roomResident->room) {
                        $kamar = $transaksi->monthlyBill->roomResident->room->room_number;
                    }
                }

                return (object) [
                    'id' => $transaksi->id,
                    'nama' => $nama,
                    'kamar' => $kamar,
                    'jumlah' => $transaksi->amount,
                    'tanggal' => Carbon::parse($transaksi->paid_at)->format('d M Y'),
                    'status' => ucfirst($transaksi->status),
                    'resident_id' => $residentId
                ];
            });

        // Data dummy untuk tampilan awal lainnya
        $bookingTerbaru = [
            (object) ['nama' => 'Ahmad Fadli', 'kamar' => '101', 'tanggal' => '2023-05-01', 'status' => 'Menunggu'],
            (object) ['nama' => 'Siti Nurhaliza', 'kamar' => '203', 'tanggal' => '2023-04-30', 'status' => 'Disetujui'],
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
            'penghuniAktif',
            'tagihanBelumLunas',
            'bookingMenunggu',
            'bookingTerbaru',
            'pembayaranTerakhir',
            'keluhanTerbaru',
            'notifikasiBelumTerbaca'
        ));
    }
}

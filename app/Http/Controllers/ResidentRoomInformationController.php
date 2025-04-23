<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomResident;
use Illuminate\Support\Facades\Auth;

class ResidentRoomInformationController extends Controller
{
    /**
     * Menampilkan informasi kamar untuk penghuni kos yang sedang login
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data pengguna yang sedang login
        $user = Auth::user();

        // Periksa apakah pengguna adalah penghuni kos
        if ($user->grant_access !== 'penghuni kos') {
            return redirect()->route('guest.dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat informasi kamar.');
        }

        // Ambil data kamar aktif dari pengguna (eager load room, monthlyBills dan transaksi pembayaran)
        $roomResident = RoomResident::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->with(['room', 'monthlyBills.paymentTransactions'])
            ->first();

        return view('resident-layouts.resident-room-information', compact('roomResident'));
    }
}

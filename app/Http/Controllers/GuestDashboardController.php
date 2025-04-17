<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ResidentApplication;
use App\Models\RoomManagement;

class GuestDashboardController extends Controller
{
    /**
     * Menampilkan dashboard pengguna
     */
    public function index()
    {
        // Jika pengguna belum login, tampilkan dashboard tanpa data personal
        if (!Auth::check()) {
            // Ambil kamar yang tersedia untuk ditampilkan di rekomendasi
            $availableRooms = RoomManagement::where('status', 'tersedia')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();

            return view('guest-layouts.guest-dashboard', [
                'availableRooms' => $availableRooms
            ]);
        }

        // Jika pengguna adalah penghuni kos, arahkan ke dashboard penghuni
        if (Auth::user()->grant_access === 'penghuni kos') {
            return redirect()->route('resident.dashboard');
        }

        // Cek apakah pengguna memiliki pengajuan kamar
        $application = ResidentApplication::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->first();

        // Jika ada pengajuan, ambil data kamar
        $roomData = null;
        if ($application && $application->room_number) {
            $roomData = RoomManagement::where('room_number', $application->room_number)->first();
        }

        // Ambil kamar yang tersedia untuk ditampilkan di rekomendasi
        $availableRooms = RoomManagement::where('status', 'tersedia')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('guest-layouts.guest-dashboard', [
            'application' => $application,
            'roomData' => $roomData,
            'availableRooms' => $availableRooms
        ]);
    }
}

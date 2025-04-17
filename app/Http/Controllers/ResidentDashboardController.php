<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\RoomManagement;
use App\Models\ResidentApplication;

class ResidentDashboardController extends Controller
{
    /**
     * Menampilkan dashboard penghuni kos
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        // Cek apakah pengguna memiliki status sebagai penghuni kos
        if ($user->grant_access !== 'penghuni kos') {
            return redirect()->route('guest.dashboard')
                ->with('error', 'Anda tidak memiliki akses sebagai penghuni kos.');
        }

        // Ambil data kamar yang ditempati oleh pengguna (jika ada)
        $room = RoomManagement::where('current_user_id', $user->id)->first();

        // Ambil pengajuan kamar dari pengguna (jika ada)
        $application = ResidentApplication::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        // Data dummy untuk tagihan bulan ini (untuk demo)
        $currentBill = null;
        $paymentHistory = [];

        if ($room) {
            // Mock data tagihan (untuk demo)
            $currentBill = (object)[
                'id' => 1,
                'period' => 'Oktober 2023',
                'room_price' => $room->price,
                'additional_cost' => 50000, // Biaya tambahan seperti listrik, air, dll
                'total' => $room->price + 50000,
                'status' => 'belum lunas',
                'due_date' => '25 Oktober 2023',
            ];

            // Mock data riwayat pembayaran (untuk demo)
            $paymentHistory = [
                (object)[
                    'id' => 3,
                    'period' => 'September 2023',
                    'amount' => $room->price + 45000,
                    'payment_date' => '25 September 2023',
                    'status' => 'lunas',
                ],
                (object)[
                    'id' => 2,
                    'period' => 'Agustus 2023',
                    'amount' => $room->price + 40000,
                    'payment_date' => '24 Agustus 2023',
                    'status' => 'lunas',
                ],
                (object)[
                    'id' => 1,
                    'period' => 'Juli 2023',
                    'amount' => $room->price + 35000,
                    'payment_date' => '23 Juli 2023',
                    'status' => 'lunas',
                ],
            ];
        }

        // Mock data keluhan (untuk demo)
        $complaints = [
            (object)[
                'id' => 1,
                'title' => 'Keran air kamar mandi bocor',
                'description' => 'Keran wastafel di kamar mandi bocor dan menetes terus menerus.',
                'status' => 'in_progress',
                'created_at' => '10 Oktober 2023',
            ],
            (object)[
                'id' => 2,
                'title' => 'AC tidak dingin',
                'description' => 'AC di kamar tidak dingin meskipun sudah diatur ke suhu terendah.',
                'status' => 'open',
                'created_at' => '15 Oktober 2023',
            ],
        ];

        return view('resident-layouts.resident-dashboard', compact(
            'user',
            'room',
            'application',
            'currentBill',
            'paymentHistory',
            'complaints'
        ));
    }
}

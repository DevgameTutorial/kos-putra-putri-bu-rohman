<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\RoomManagement;
use App\Models\ResidentApplication;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;
use Carbon\Carbon;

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

        // Inisialisasi variabel
        $currentBill = null;
        $paymentHistory = [];
        $roomResident = null;

        if ($room) {
            // Cari data RoomResident aktif untuk user
            $roomResident = RoomResident::where('user_id', $user->id)
                ->where('room_id', $room->id)
                ->where('status', 'aktif')
                ->first();

            if ($roomResident) {
                // Ambil tagihan bulan ini
                $currentMonth = Carbon::now()->startOfMonth();
                $currentBillData = ResidentMonthlyBill::where('room_resident_id', $roomResident->id)
                    ->whereYear('billing_month', $currentMonth->year)
                    ->whereMonth('billing_month', $currentMonth->month)
                    ->first();

                if ($currentBillData) {
                    // Format data tagihan bulan ini
                    $currentBill = (object)[
                        'id' => $currentBillData->id,
                        'period' => $currentBillData->billing_month->format('F Y'),
                        'room_price' => $roomResident->monthly_price,
                        'additional_cost' => $currentBillData->total_amount - $roomResident->monthly_price,
                        'total' => $currentBillData->total_amount,
                        'paid_amount' => $currentBillData->paid_amount,
                        'remaining_amount' => $currentBillData->total_amount - $currentBillData->paid_amount,
                        'status' => $currentBillData->status,
                        'due_date' => Carbon::parse($currentBillData->billing_month)->endOfMonth()->format('d F Y'),
                        'percent_paid' => $currentBillData->total_amount > 0
                            ? ($currentBillData->paid_amount / $currentBillData->total_amount * 100)
                            : 0
                    ];
                }

                // Ambil riwayat pembayaran sebelumnya
                $monthlyBills = ResidentMonthlyBill::where('room_resident_id', $roomResident->id)
                    ->where(function($query) use ($currentMonth) {
                        // Exclude current month or include it if we want to show it in history too
                        $query->whereDate('billing_month', '<', $currentMonth);
                    })
                    ->orderBy('billing_month', 'desc')
                    ->limit(5) // Batasi hanya 5 riwayat terakhir
                    ->get();

                foreach ($monthlyBills as $bill) {
                    $paymentHistory[] = (object)[
                        'id' => $bill->id,
                        'period' => $bill->billing_month->format('F Y'),
                        'amount' => $bill->total_amount,
                        'payment_date' => $bill->updated_at->format('d F Y'),
                        'status' => $bill->status
                    ];
                }
            }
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

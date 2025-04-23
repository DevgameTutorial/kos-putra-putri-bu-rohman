<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;
use App\Models\User;
use App\Models\RoomManagement;

class BillingControlController extends Controller
{
    /**
     * Menampilkan daftar penghuni dengan tagihan
     */
    public function index()
    {
        // Ambil semua penghuni aktif
        $residents = RoomResident::where('status', 'aktif')
            ->with(['user', 'room', 'monthlyBills' => function($query) {
                $query->orderBy('billing_month', 'desc');
            }])
            ->get();

        return view('admin-layouts.billing-control', compact('residents'));
    }

    /**
     * Menampilkan halaman detail tagihan pengguna
     */
    public function showDetail($residentId)
    {
        $resident = RoomResident::with(['user', 'room', 'monthlyBills' => function($query) {
            $query->orderBy('billing_month', 'desc');
        }])->findOrFail($residentId);

        return view('admin-layouts.billing-manage', compact('resident'));
    }

    /**
     * Membuat tagihan baru
     */
    public function createBill(Request $request)
    {
        $request->validate([
            'room_resident_id' => 'required|exists:room_resident,id',
            'billing_month' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
        ]);

        // Periksa apakah tagihan untuk bulan tersebut sudah ada
        $existingBill = ResidentMonthlyBill::where('room_resident_id', $request->room_resident_id)
            ->whereYear('billing_month', date('Y', strtotime($request->billing_month)))
            ->whereMonth('billing_month', date('m', strtotime($request->billing_month)))
            ->first();

        if ($existingBill) {
            return redirect()->back()->with('error', 'Tagihan untuk bulan ini sudah ada!');
        }

        // Buat tagihan baru
        ResidentMonthlyBill::create([
            'room_resident_id' => $request->room_resident_id,
            'billing_month' => $request->billing_month,
            'total_amount' => $request->total_amount,
            'paid_amount' => 0,
            'status' => 'belum lunas',
        ]);

        return redirect()->back()->with('success', 'Tagihan berhasil dibuat!');
    }

    /**
     * Memperbarui status tagihan
     */
    public function updateBill(Request $request, $billId)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
        ]);

        $bill = ResidentMonthlyBill::findOrFail($billId);
        $bill->paid_amount = $request->paid_amount;

        // Update status berdasarkan pembayaran
        if ($bill->paid_amount >= $bill->total_amount) {
            $bill->status = 'lunas';
        } else {
            $bill->status = 'belum lunas';
        }

        $bill->save();

        return redirect()->back()->with('success', 'Tagihan berhasil diperbarui!');
    }

    /**
     * Menghapus tagihan
     */
    public function deleteBill($billId)
    {
        $bill = ResidentMonthlyBill::findOrFail($billId);
        $bill->delete();

        return redirect()->back()->with('success', 'Tagihan berhasil dihapus!');
    }

    /**
     * Mendapatkan informasi transaksi pembayaran
     */
    public function getTransactionInfo($billId)
    {
        $bill = ResidentMonthlyBill::findOrFail($billId);

        // Cari transaksi pembayaran terkait
        $transaction = $bill->paymentTransactions()
            ->where('status', 'disetujui')
            ->orderBy('paid_at', 'desc')
            ->first();

        return response()->json([
            'transaction' => $transaction ? [
                'order_id' => $transaction->order_id,
                'payment_method' => $transaction->payment_method,
                'paid_at' => $transaction->paid_at ? $transaction->paid_at->format('d M Y H:i') : null,
            ] : null
        ]);
    }
}

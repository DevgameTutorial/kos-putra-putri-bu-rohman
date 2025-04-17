<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;
use App\Models\User;

class BillingManageController extends Controller
{
    /**
     * Menampilkan detail tagihan pengguna
     */
    public function index($residentId)
    {
        $resident = RoomResident::with(['user', 'room', 'monthlyBills' => function($query) {
            $query->orderBy('billing_month', 'desc');
        }])->findOrFail($residentId);

        return view('admin-layouts.billing-manage', compact('resident'));
    }

    /**
     * Menyimpan pembaruan tagihan bulanan
     */
    public function updateBill(Request $request, $billId)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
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
     * Membuat tagihan baru untuk penghuni
     */
    public function createBill(Request $request)
    {
        $request->validate([
            'room_resident_id' => 'required|exists:room_resident,id',
            'billing_month' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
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

        return redirect()->back()->with('success', 'Tagihan baru berhasil dibuat!');
    }

    /**
     * Menghapus tagihan
     */
    public function deleteBill($billId)
    {
        $bill = ResidentMonthlyBill::findOrFail($billId);
        $residentId = $bill->room_resident_id;
        $bill->delete();

        return redirect()->route('admin.billing.manage', $residentId)->with('success', 'Tagihan berhasil dihapus!');
    }
}

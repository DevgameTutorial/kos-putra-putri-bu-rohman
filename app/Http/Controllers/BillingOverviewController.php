<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;
use App\Models\ResidentPaymentTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BillingOverviewController extends Controller
{
    public function index()
    {
        // Mengatur locale ke Bahasa Indonesia
        Carbon::setLocale('id');

        // Mendapatkan data penghuni berdasarkan user yang login
        $roomInfo = RoomResident::with('room')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        // Jika pengguna tidak memiliki data kamar
        if (!$roomInfo) {
            return view('resident-layouts.billing-overview', [
                'roomInfo' => null,
                'activeBill' => null,
                'unpaidBills' => collect([]),
                'transactions' => collect([])
            ]);
        }

        // Mendapatkan tagihan bulan ini
        $activeBill = ResidentMonthlyBill::where('room_resident_id', $roomInfo->id)
            ->where('billing_month', 'like', Carbon::now()->format('Y-m') . '%')
            ->first();

        // Mendapatkan semua tagihan yang belum lunas
        $unpaidBills = ResidentMonthlyBill::where('room_resident_id', $roomInfo->id)
            ->where('status', 'belum lunas')
            ->orderBy('billing_month', 'asc')
            ->get();

        // Mendapatkan riwayat transaksi
        $transactions = ResidentPaymentTransaction::with('monthlyBill')
            ->whereHas('monthlyBill', function ($query) use ($roomInfo) {
                $query->where('room_resident_id', $roomInfo->id);
            })
            ->latest('paid_at')
            ->paginate(10);

        return view('resident-layouts.billing-overview', [
            'roomInfo' => $roomInfo,
            'activeBill' => $activeBill,
            'unpaidBills' => $unpaidBills,
            'transactions' => $transactions
        ]);
    }

    public function submitPayment(Request $request)
    {
        // Validasi input
        $request->validate([
            'monthly_bill_id' => 'required|exists:resident_monthly_bill,id',
            'amount' => 'required|numeric|min:1',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string|max:500'
        ]);

        // Dapatkan tagihan bulanan
        $monthlyBill = ResidentMonthlyBill::findOrFail($request->monthly_bill_id);

        // Pastikan jumlah pembayaran tidak melebihi sisa tagihan
        $remainingAmount = $monthlyBill->total_amount - $monthlyBill->paid_amount;
        if ($request->amount > $remainingAmount) {
            return back()->with('error', 'Jumlah pembayaran melebihi sisa tagihan');
        }

        // Upload bukti pembayaran
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        // Buat transaksi pembayaran baru
        $paymentTransaction = new ResidentPaymentTransaction();
        $paymentTransaction->monthly_bill_id = $request->monthly_bill_id;
        $paymentTransaction->amount = $request->amount;
        $paymentTransaction->payment_proof = 'storage/' . $path;
        $paymentTransaction->paid_at = Carbon::now();
        $paymentTransaction->notes = $request->notes;
        $paymentTransaction->status = 'menunggu';
        $paymentTransaction->save();

        // Update jumlah yang telah dibayar pada tagihan
        $monthlyBill->paid_amount += $request->amount;

        // Periksa apakah tagihan sudah lunas
        if ($monthlyBill->paid_amount >= $monthlyBill->total_amount) {
            $monthlyBill->status = 'lunas';
        }

        $monthlyBill->save();

        return redirect()->route('resident.billing-overview')->with('success', 'Pembayaran berhasil dikirim dan sedang menunggu persetujuan');
    }

    public function showTransaction($id)
    {
        $transaction = ResidentPaymentTransaction::with('monthlyBill')->findOrFail($id);

        // Pastikan transaksi milik pengguna yang login
        $userRoomResidentIds = RoomResident::where('user_id', Auth::id())->pluck('id');
        $monthlyBillIds = ResidentMonthlyBill::whereIn('room_resident_id', $userRoomResidentIds)->pluck('id');

        if (!$monthlyBillIds->contains($transaction->monthly_bill_id)) {
            abort(403, 'Anda tidak memiliki akses untuk melihat transaksi ini');
        }

        return response()->json([
            'id' => $transaction->id,
            'date' => $transaction->paid_at->format('d M Y H:i'),
            'amount' => number_format($transaction->amount, 0, ',', '.'),
            'status' => $transaction->status,
            'notes' => $transaction->notes,
            'proof' => asset($transaction->payment_proof),
            'period' => $transaction->monthlyBill->billing_month->format('F Y')
        ]);
    }
}

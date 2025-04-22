<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResidentMonthlyBill;
use App\Models\ResidentPaymentTransaction;
use App\Models\RoomResident;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
// Import Midtrans
use Midtrans\Config;
use Midtrans\Snap;
// Import File Facade
use Illuminate\Support\Facades\File;

class GatewayPaymentController extends Controller
{
    /**
     * Constructor untuk menginisialisasi konfigurasi Midtrans
     */
    public function __construct()
    {
        // Set konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-YOUR_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat direktori untuk menyimpan bukti pembayaran jika belum ada
     *
     * @param string $userUid
     * @return string path direktori
     */
    private function createPaymentProofDirectory($userUid)
    {
        $directory = public_path("images/user-transaction/{$userUid}/payment_proof");

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        return $directory;
    }

    /**
     * Mendapatkan path untuk bukti pembayaran
     *
     * @param string $userUid
     * @param string $transactionId
     * @return string path relatif untuk disimpan di database
     */
    private function getPaymentProofPath($userUid, $transactionId)
    {
        // Buat direktori jika belum ada
        $this->createPaymentProofDirectory($userUid);

        // Kembalikan path relatif untuk disimpan di database
        return "images/user-transaction/{$userUid}/payment_proof/midtrans-{$transactionId}.jpg";
    }

    /**
     * Tampilkan halaman pembayaran gateway
     *
     * @param int $billingId
     * @return \Illuminate\Http\Response
     */
    public function showPaymentPage($billingId)
    {
        try {
            $billing = ResidentMonthlyBill::findOrFail($billingId);
            $roomResident = RoomResident::with('user', 'room')->findOrFail($billing->room_resident_id);

            // Pastikan pengguna hanya bisa melihat tagihannya sendiri
            if ($roomResident->user_id != Auth::id() && !Auth::user()->hasRole('admin')) {
                return redirect()->route('resident.billing-overview')
                    ->with('error', 'Anda tidak memiliki akses ke tagihan ini.');
            }

            // Cek apakah tagihan sudah dibayar
            if ($billing->status == 'lunas') {
                return redirect()->route('resident.billing-overview')
                    ->with('info', 'Tagihan ini sudah dibayar.');
            }

            // Siapkan data untuk Midtrans
            $invoiceNumber = 'INV-' . str_pad($billing->id, 6, '0', STR_PAD_LEFT);
            $amountToPay = $billing->total_amount - $billing->paid_amount;
            $user = $roomResident->user;

            // Membuat parameter untuk Midtrans
            $params = array(
                'transaction_details' => array(
                    'order_id' => $invoiceNumber . '-' . time(), // Tambahkan timestamp untuk memastikan unik
                    'gross_amount' => (int) $amountToPay,
                ),
                'customer_details' => array(
                    'first_name' => $user->fullname,
                    'email' => $user->email,
                    'phone' => $user->phone_number ?? '-',
                ),
                'item_details' => array(
                    array(
                        'id' => 'monthly_bill_' . $billing->id,
                        'price' => (int) $amountToPay,
                        'quantity' => 1,
                        'name' => 'Tagihan Kos ' . $roomResident->room->room_number . ' - ' . $billing->billing_month->format('F Y'),
                    )
                ),
            );

            // Dapatkan Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);

            return view('resident-layouts.gateway-payment', [
                'billing' => [
                    'id' => $billing->id,
                    'invoice_number' => $invoiceNumber,
                    'user' => $roomResident->user,
                    'room' => $roomResident->room,
                    'billing_period' => $billing->billing_month->format('F Y'),
                    'billing_type' => 'Tagihan Bulanan',
                    'amount' => $amountToPay,
                    'status' => $billing->status
                ],
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            // Log error
            \Log::error('Midtrans Error: ' . $e->getMessage());

            // Redirect ke halaman tagihan dengan pesan error
            return redirect()->route('resident.billing-overview')
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Dapatkan token Snap baru dengan order_id yang unik
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNewSnapToken(Request $request)
    {
        try {
            $request->validate([
                'billing_id' => 'required|exists:resident_monthly_bill,id',
                'order_id' => 'required|string',
            ]);

            $billingId = $request->billing_id;
            $orderId = $request->order_id;

            $billing = ResidentMonthlyBill::findOrFail($billingId);
            $roomResident = RoomResident::with('user', 'room')->findOrFail($billing->room_resident_id);

            // Pastikan pengguna hanya bisa melihat tagihannya sendiri
            if ($roomResident->user_id != Auth::id() && !Auth::user()->hasRole('admin')) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Cek apakah tagihan sudah dibayar
            if ($billing->status == 'lunas') {
                return response()->json(['error' => 'Tagihan sudah dibayar'], 400);
            }

            // Hitung jumlah yang harus dibayar
            $amountToPay = $billing->total_amount - $billing->paid_amount;
            $user = $roomResident->user;

            // Membuat parameter untuk Midtrans dengan order_id yang unik
            $params = array(
                'transaction_details' => array(
                    'order_id' => $orderId,
                    'gross_amount' => (int) $amountToPay,
                ),
                'customer_details' => array(
                    'first_name' => $user->fullname,
                    'email' => $user->email,
                    'phone' => $user->phone_number ?? '-',
                ),
                'item_details' => array(
                    array(
                        'id' => 'monthly_bill_' . $billing->id,
                        'price' => (int) $amountToPay,
                        'quantity' => 1,
                        'name' => 'Tagihan Kos ' . $roomResident->room->room_number . ' - ' . $billing->billing_month->format('F Y'),
                    )
                ),
            );

            // Dapatkan Snap Token baru dari Midtrans
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken, 'success' => true]);
        } catch (\Exception $e) {
            \Log::error('Midtrans Token Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage(), 'success' => false], 500);
        }
    }

    /**
     * Proses pembayaran
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'billing_id' => 'required|exists:resident_monthly_bill,id',
            'payment_method' => 'required|string',
            'payment_token' => 'nullable|string',
            'transaction_status' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'order_id' => 'nullable|string',
        ]);

        $billingId = $validated['billing_id'];
        $transactionStatus = $validated['transaction_status'] ?? null;
        $transactionId = $validated['transaction_id'] ?? null;
        $orderId = $validated['order_id'] ?? null;

        $billing = ResidentMonthlyBill::findOrFail($billingId);
        $roomResident = RoomResident::findOrFail($billing->room_resident_id);
        $user = User::findOrFail($roomResident->user_id);
        $userUid = $user->uid;

        // Pastikan pengguna hanya bisa membayar tagihannya sendiri
        if ($roomResident->user_id != Auth::id() && !Auth::user()->hasRole('admin')) {
            return redirect()->route('resident.billing-overview')
                ->with('error', 'Anda tidak memiliki akses ke tagihan ini.');
        }

        // Cek apakah tagihan sudah dibayar
        if ($billing->status == 'lunas') {
            return redirect()->route('resident.billing-overview')
                ->with('info', 'Tagihan ini sudah dibayar.');
        }

        // Hitung jumlah yang harus dibayar
        $amountToPay = $billing->total_amount - $billing->paid_amount;

        // Jika status transaksi adalah success atau settlement
        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            // Dapatkan path bukti pembayaran menggunakan uid
            $paymentProofPath = $this->getPaymentProofPath($userUid, $transactionId);

            // Buat record pembayaran
            $payment = new ResidentPaymentTransaction();
            $payment->monthly_bill_id = $billing->id;
            $payment->amount = $amountToPay;
            $payment->payment_proof = $paymentProofPath;
            $payment->paid_at = Carbon::now();
            $payment->notes = 'Pembayaran via Midtrans: ' . $validated['payment_method'] . ' (ID: ' . $transactionId . ')';
            $payment->status = 'disetujui'; // Auto approve untuk payment gateway
            $payment->processed_at = Carbon::now();
            $payment->processed_by = Auth::id();
            $payment->save();

            // Update jumlah yang telah dibayar pada tagihan
            $billing->paid_amount += $amountToPay;

            // Update status tagihan jika sudah lunas
            if ($billing->paid_amount >= $billing->total_amount) {
                $billing->status = 'lunas';
            }

            $billing->save();

            // Redirect kembali ke halaman pembayaran dengan status sukses
            return redirect()->route('gateway.payment.show', ['billingId' => $billing->id])
                ->with('payment_status', 'success')
                ->with('payment_message', 'Pembayaran berhasil diproses. Terima kasih!');
        } else {
            // Jika pembayaran gagal
            return redirect()->route('gateway.payment.show', ['billingId' => $billing->id])
                ->with('payment_status', 'failed')
                ->with('payment_message', 'Pembayaran gagal diproses. Status: ' . $transactionStatus);
        }
    }

    /**
     * Callback dari payment gateway
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function paymentCallback(Request $request)
    {
        // Validasi bahwa request berasal dari payment gateway yang valid
        $notificationJson = file_get_contents('php://input');
        $notification = json_decode($notificationJson);

        if (!$notification) {
            return response()->json(['status' => 'error', 'message' => 'Invalid notification format'], 400);
        }

        // Ambil data transaksi
        $orderId = $notification->order_id;
        $status = $notification->transaction_status;
        $paymentType = $notification->payment_type;
        $transactionId = $notification->transaction_id;

        // Ambil billing berdasarkan order ID
        // Sekarang order_id bisa berupa string apa saja
        // Kita perlu mengekstrak ID tagihan dari order_id
        $billingId = null;

        // Cek apakah order_id mengikuti format lama INV-xxxxxx
        if (strpos($orderId, 'INV-') === 0 && strlen($orderId) === 10) {
            $billingId = (int) substr($orderId, 4);
        }
        // Format baru: INV-xxxxxx-timestamp
        elseif (strpos($orderId, 'INV-') === 0) {
            $parts = explode('-', $orderId);
            if (count($parts) >= 2) {
                $billingId = (int) $parts[1];
            }
        }

        if (!$billingId) {
            return response()->json(['status' => 'error', 'message' => 'Cannot extract billing ID from order_id'], 400);
        }

        $billing = ResidentMonthlyBill::find($billingId);

        if (!$billing) {
            return response()->json(['status' => 'error', 'message' => 'Billing not found'], 404);
        }

        // Dapatkan informasi pengguna
        $roomResident = RoomResident::findOrFail($billing->room_resident_id);
        $user = User::findOrFail($roomResident->user_id);
        $userUid = $user->uid;

        // Cek apakah sudah ada transaksi pembayaran untuk tagihan ini dengan referensi yang sama
        $existingTransaction = ResidentPaymentTransaction::where('monthly_bill_id', $billing->id)
            ->where('notes', 'like', '%'.$transactionId.'%')
            ->first();

        if ($status == 'capture' || $status == 'settlement') {
            // Pembayaran berhasil

            // Buat record pembayaran jika belum ada
            if (!$existingTransaction) {
                // Hitung jumlah yang harus dibayar
                $amountToPay = $billing->total_amount - $billing->paid_amount;

                // Dapatkan path bukti pembayaran menggunakan uid
                $paymentProofPath = $this->getPaymentProofPath($userUid, $transactionId);

                $payment = new ResidentPaymentTransaction();
                $payment->monthly_bill_id = $billing->id;
                $payment->amount = $amountToPay;
                $payment->payment_proof = $paymentProofPath;
                $payment->paid_at = Carbon::now();
                $payment->notes = 'Pembayaran via Midtrans: ' . $paymentType . ' (ID: ' . $transactionId . ')';
                $payment->status = 'disetujui';
                $payment->processed_at = Carbon::now();
                $payment->save();

                // Update jumlah yang telah dibayar pada tagihan
                $billing->paid_amount += $amountToPay;

                // Update status tagihan jika sudah lunas
                if ($billing->paid_amount >= $billing->total_amount) {
                    $billing->status = 'lunas';
                }

                $billing->save();
            }

            return response()->json(['status' => 'success']);
        } elseif ($status == 'pending') {
            // Pembayaran pending
            return response()->json(['status' => 'pending']);
        } else {
            // Pembayaran gagal atau dibatalkan
            return response()->json(['status' => 'failed']);
        }
    }
}

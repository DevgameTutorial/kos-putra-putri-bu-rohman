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
use Midtrans\Transaction;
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
        $serverKey = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-YOUR_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);

        // Log konfigurasi untuk debugging (maskir sebagian key untuk keamanan)
        $maskedKey = !empty($serverKey) ? substr($serverKey, 0, 10) . '...' . substr($serverKey, -5) : 'EMPTY_KEY';
        \Log::info('Midtrans Configuration', [
            'server_key_prefix' => $maskedKey,
            'is_production' => $isProduction ? 'true' : 'false',
            'client_key_exists' => !empty(env('MIDTRANS_CLIENT_KEY')) ? 'yes' : 'no'
        ]);

        Config::$serverKey = $serverKey;
        Config::$isProduction = $isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Periksa apakah kunci API sudah dikonfigurasi
        if ($serverKey == 'SB-Mid-server-YOUR_KEY' || empty($serverKey)) {
            \Log::error('Midtrans server key belum dikonfigurasi dengan benar');
        }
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

            // Cek apakah ada transaksi pembayaran yang sedang berlangsung dan masih aktif (kurang dari 24 jam)
            $pendingTransaction = ResidentPaymentTransaction::where('monthly_bill_id', $billing->id)
                ->where('status', 'menunggu')
                ->where('payment_status', 'pending')
                ->whereNotNull('order_id')
                ->whereNotNull('payment_token')
                ->orderBy('created_at', 'desc')
                ->first();

            $snapToken = null;
            $orderId = null;
            $paymentInfo = null;

            if ($pendingTransaction) {
                // Cek apakah transaksi masih aktif (kurang dari 24 jam)
                $pendingTime = Carbon::parse($pendingTransaction->created_at);
                $isExpired = $pendingTime->diffInHours(Carbon::now()) >= 24;

                if (!$isExpired) {
                    // Gunakan token yang sudah ada
                    $snapToken = $pendingTransaction->payment_token;
                    $orderId = $pendingTransaction->order_id;

                    // Cek status terbaru dari Midtrans
                    try {
                        $midtransStatus = Transaction::status($orderId);
                        $paymentInfo = $this->formatPaymentInfo($midtransStatus);

                        // Update status jika berubah
                        if ($midtransStatus->transaction_status != $pendingTransaction->payment_status) {
                            $pendingTransaction->payment_status = $midtransStatus->transaction_status;
                            $pendingTransaction->save();

                            // Jika pembayaran berhasil, proses pembayaran
                            if ($midtransStatus->transaction_status == 'settlement' || $midtransStatus->transaction_status == 'capture') {
                                $this->finalizePayment($pendingTransaction, $midtransStatus);

                                // Redirect dengan pesan sukses
                                return redirect()->route('gateway.payment.show', ['billingId' => $billing->id])
                                    ->with('payment_status', 'success')
                                    ->with('payment_message', 'Pembayaran berhasil diproses. Terima kasih!');
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error('Error checking Midtrans status: ' . $e->getMessage());
                        // Lanjutkan proses meskipun error saat cek status
                    }
                } else {
                    // Hapus transaksi kadaluarsa dari database jika sudah lebih dari 24 jam
                    $pendingTransaction->delete();
                }
            }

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
                'snap_token' => $snapToken,
                'order_id' => $orderId,
                'payment_info' => $paymentInfo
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
     * Format informasi pembayaran dari response Midtrans
     *
     * @param object $midtransStatus
     * @return array
     */
    private function formatPaymentInfo($midtransStatus)
    {
        $paymentInfo = [
            'transaction_id' => $midtransStatus->transaction_id ?? '',
            'status' => $midtransStatus->transaction_status ?? 'pending',
            'payment_type' => $midtransStatus->payment_type ?? '',
            'time' => isset($midtransStatus->transaction_time) ? Carbon::parse($midtransStatus->transaction_time)->format('d M Y H:i:s') : '',
            'instructions' => []
        ];

        // Virtual Account
        if (!empty($midtransStatus->va_numbers)) {
            foreach ($midtransStatus->va_numbers as $va) {
                $paymentInfo['instructions'][] = [
                    'type' => 'Virtual Account ' . strtoupper($va->bank),
                    'account_number' => $va->va_number,
                    'bank' => $va->bank
                ];
            }
        }

        // QRIS
        if (!empty($midtransStatus->actions)) {
            foreach ($midtransStatus->actions as $action) {
                if ($action->name == 'generate-qr-code') {
                    $paymentInfo['instructions'][] = [
                        'type' => 'QRIS',
                        'url' => $action->url
                    ];
                }
            }
        }

        // E-Wallet
        if (!empty($midtransStatus->permata_va_number)) {
            $paymentInfo['instructions'][] = [
                'type' => 'Permata VA',
                'account_number' => $midtransStatus->permata_va_number
            ];
        }

        // Convenience Store
        if (!empty($midtransStatus->payment_code)) {
            $paymentInfo['instructions'][] = [
                'type' => ucfirst($midtransStatus->store) . ' Payment Code',
                'code' => $midtransStatus->payment_code
            ];
        }

        return $paymentInfo;
    }

    /**
     * Finalisasi pembayaran yang berhasil
     *
     * @param ResidentPaymentTransaction $transaction
     * @param object $midtransStatus
     * @return void
     */
    private function finalizePayment($transaction, $midtransStatus)
    {
        $billing = ResidentMonthlyBill::findOrFail($transaction->monthly_bill_id);
        $roomResident = RoomResident::findOrFail($billing->room_resident_id);
        $user = User::findOrFail($roomResident->user_id);

        // Update status transaksi
        $transaction->status = 'disetujui';
        $transaction->payment_status = $midtransStatus->transaction_status;
        $transaction->payment_method = $midtransStatus->payment_type;
        $transaction->payment_proof = $this->getPaymentProofPath($user->uid, $midtransStatus->transaction_id);
        $transaction->processed_at = Carbon::now();
        $transaction->processed_by = Auth::id() ?? 1; // Default to admin if not logged in
        $transaction->notes = 'Pembayaran via Midtrans: ' . $midtransStatus->payment_type . ' (ID: ' . $midtransStatus->transaction_id . ')';
        $transaction->save();

        // Update billing
        $billing->paid_amount += $transaction->amount;
        $wasNotPaid = $billing->status != 'lunas';

        if ($billing->paid_amount >= $billing->total_amount) {
            $billing->status = 'lunas';
            $billing->save();

            // Jika sebelumnya belum lunas dan sekarang menjadi lunas, buat tagihan untuk bulan berikutnya
            if ($wasNotPaid) {
                $this->createNextMonthBilling($roomResident, $billing);
            }
        } else {
            $billing->save();
        }
    }

    /**
     * Membuat tagihan untuk bulan berikutnya secara otomatis
     *
     * @param RoomResident $roomResident
     * @param ResidentMonthlyBill $currentBill
     * @return void
     */
    private function createNextMonthBilling($roomResident, $currentBill)
    {
        // Cek apakah penghuni masih aktif
        if ($roomResident->status != 'aktif') {
            \Log::info('Tidak membuat tagihan baru karena status penghuni tidak aktif', [
                'resident_id' => $roomResident->id,
                'status' => $roomResident->status
            ]);
            return;
        }

        // Cek apakah sudah melewati tanggal move_out_date (jika ada)
        if ($roomResident->move_out_date && Carbon::now()->greaterThan($roomResident->move_out_date)) {
            \Log::info('Tidak membuat tagihan baru karena sudah melewati tanggal keluar', [
                'resident_id' => $roomResident->id,
                'move_out_date' => $roomResident->move_out_date
            ]);
            return;
        }

        // Hitung bulan berikutnya dari tagihan saat ini
        $nextMonth = Carbon::parse($currentBill->billing_month)->addMonth();

        // Cek apakah tagihan untuk bulan berikutnya sudah ada
        $existingBill = ResidentMonthlyBill::where('room_resident_id', $roomResident->id)
            ->whereYear('billing_month', $nextMonth->year)
            ->whereMonth('billing_month', $nextMonth->month)
            ->first();

        if ($existingBill) {
            \Log::info('Tagihan untuk bulan berikutnya sudah ada', [
                'resident_id' => $roomResident->id,
                'next_month' => $nextMonth->format('Y-m')
            ]);
            return;
        }

        // Buat tagihan baru untuk bulan berikutnya
        try {
            $newBill = new ResidentMonthlyBill();
            $newBill->room_resident_id = $roomResident->id;
            $newBill->billing_month = $nextMonth;
            $newBill->total_amount = $roomResident->monthly_price;
            $newBill->paid_amount = 0;
            $newBill->status = 'belum lunas';
            $newBill->save();

            \Log::info('Berhasil membuat tagihan baru untuk bulan berikutnya', [
                'resident_id' => $roomResident->id,
                'next_month' => $nextMonth->format('Y-m'),
                'bill_id' => $newBill->id
            ]);
        } catch (\Exception $e) {
            \Log::error('Gagal membuat tagihan baru untuk bulan berikutnya', [
                'resident_id' => $roomResident->id,
                'next_month' => $nextMonth->format('Y-m'),
                'error' => $e->getMessage()
            ]);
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

            // Periksa apakah ada transaksi pending untuk billing ini yang belum selesai
            $pendingTransaction = ResidentPaymentTransaction::where('monthly_bill_id', $billingId)
                ->where('status', 'menunggu')
                ->where('payment_status', 'pending')
                ->whereNotNull('order_id')
                ->whereNotNull('payment_token')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($pendingTransaction) {
                // Cek berapa lama transaksi sudah pending (jika lebih dari 24 jam, buat transaksi baru)
                $pendingTime = Carbon::parse($pendingTransaction->created_at);
                $isExpired = $pendingTime->diffInHours(Carbon::now()) >= 24;

                if (!$isExpired) {
                    // Jika transaksi masih aktif (belum 24 jam), coba dapatkan status dari Midtrans
                    try {
                        $midtransStatus = Transaction::status($pendingTransaction->order_id);
                        $paymentInfo = $this->formatPaymentInfo($midtransStatus);

                        // Kembalikan pesan untuk melanjutkan transaksi yang ada
                        return response()->json([
                            'error' => 'Ada transaksi yang sedang berlangsung',
                            'message' => 'Anda memiliki transaksi pembayaran yang sedang diproses. Silakan periksa metode pembayaran yang sudah dipilih sebelumnya atau tunggu hingga transaksi berakhir (24 jam).',
                            'payment_info' => $paymentInfo,
                            'success' => false
                        ], 409); // 409 Conflict
                    } catch (\Exception $midtransError) {
                        // Jika gagal mendapatkan status dari Midtrans, log error dan lanjutkan
                        \Log::warning('Gagal mendapatkan status Midtrans: ' . $midtransError->getMessage() . ' untuk order_id: ' . $pendingTransaction->order_id);

                        // Hapus transaksi yang error dari database
                        $pendingTransaction->delete();

                        // Lanjutkan proses untuk membuat transaksi baru
                    }
                } else {
                    // Hapus transaksi kadaluarsa dari database jika sudah lebih dari 24 jam
                    $pendingTransaction->delete();
                }
            }

            // Hitung jumlah yang harus dibayar
            $amountToPay = $billing->total_amount - $billing->paid_amount;
            $user = $roomResident->user;

            // Log untuk debugging
            \Log::info('Membuat parameter Midtrans', [
                'order_id' => $orderId,
                'amount' => $amountToPay,
                'user' => $user->fullname,
                'email' => $user->email
            ]);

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

            try {
                // Dapatkan Snap Token baru dari Midtrans
                $snapToken = Snap::getSnapToken($params);

                // Buat transaksi baru
                $transaction = new ResidentPaymentTransaction();
                $transaction->monthly_bill_id = $billingId;
                $transaction->amount = $amountToPay;
                $transaction->payment_proof = '-';
                $transaction->paid_at = Carbon::now();
                $transaction->status = 'menunggu';
                $transaction->order_id = $orderId;
                $transaction->payment_token = $snapToken;
                $transaction->payment_status = 'pending';
                $transaction->save();

                return response()->json([
                    'snap_token' => $snapToken,
                    'success' => true,
                    'order_id' => $orderId
                ]);
            } catch (\Exception $snapError) {
                // Log error detail untuk debugging
                \Log::error('Midtrans Snap Error: ' . $snapError->getMessage(), [
                    'error_trace' => $snapError->getTraceAsString(),
                    'params' => $params
                ]);

                return response()->json([
                    'error' => 'Gagal mendapatkan token Midtrans: ' . $snapError->getMessage(),
                    'success' => false
                ], 500);
            }
        } catch (\Exception $e) {
            // Log error detail untuk debugging
            \Log::error('Midtrans Token Error: ' . $e->getMessage(), [
                'error_trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'success' => false
            ], 500);
        }
    }

    /**
     * Cek status pembayaran dari Midtrans
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPaymentStatus(Request $request)
    {
        try {
            $request->validate([
                'order_id' => 'required|string',
                'billing_id' => 'required|exists:resident_monthly_bill,id'
            ]);

            $orderId = $request->order_id;
            $billingId = $request->billing_id;

            // Cek apakah transaksi ada di database
            $transaction = ResidentPaymentTransaction::where('order_id', $orderId)
                ->where('monthly_bill_id', $billingId)
                ->first();

            if (!$transaction) {
                return response()->json(['error' => 'Transaksi tidak ditemukan atau sudah kadaluarsa'], 404);
            }

            // Cek status di Midtrans
            $midtransStatus = Transaction::status($orderId);
            $paymentInfo = $this->formatPaymentInfo($midtransStatus);

            // Update status transaksi jika berubah
            if ($midtransStatus->transaction_status != $transaction->payment_status) {
                $transaction->payment_status = $midtransStatus->transaction_status;
                $transaction->save();

                // Jika pembayaran berhasil, proses pembayaran
                if ($midtransStatus->transaction_status == 'settlement' || $midtransStatus->transaction_status == 'capture') {
                    $this->finalizePayment($transaction, $midtransStatus);
                    return response()->json([
                        'success' => true,
                        'status' => 'success',
                        'message' => 'Pembayaran berhasil diproses',
                        'payment_info' => $paymentInfo
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'status' => $midtransStatus->transaction_status,
                'payment_info' => $paymentInfo
            ]);

        } catch (\Exception $e) {
            \Log::error('Error checking payment status: ' . $e->getMessage());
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

        // Cari transaksi yang sudah ada berdasarkan order_id
        $transaction = ResidentPaymentTransaction::where('order_id', $orderId)
            ->where('monthly_bill_id', $billingId)
            ->first();

        if (!$transaction) {
            // Jika tidak ada, buat transaksi baru
            $transaction = new ResidentPaymentTransaction();
            $transaction->monthly_bill_id = $billingId;
            $transaction->amount = $billing->total_amount - $billing->paid_amount;
            $transaction->payment_proof = '-';
            $transaction->paid_at = Carbon::now();
            $transaction->order_id = $orderId;
        }

        // Update status transaksi
        $transaction->payment_method = $validated['payment_method'];
        $transaction->payment_status = $transactionStatus;

        // Jika status transaksi adalah success atau settlement
        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            // Dapatkan path bukti pembayaran menggunakan uid
            $paymentProofPath = $this->getPaymentProofPath($userUid, $transactionId);

            // Update transaksi
            $transaction->payment_proof = $paymentProofPath;
            $transaction->notes = 'Pembayaran via Midtrans: ' . $validated['payment_method'] . ' (ID: ' . $transactionId . ')';
            $transaction->status = 'disetujui'; // Auto approve untuk payment gateway
            $transaction->processed_at = Carbon::now();
            $transaction->processed_by = Auth::id();
            $transaction->save();

            // Update jumlah yang telah dibayar pada tagihan
            $billing->paid_amount += $transaction->amount;

            // Update status tagihan jika sudah lunas
            $wasNotPaid = $billing->status != 'lunas';

            if ($billing->paid_amount >= $billing->total_amount) {
                $billing->status = 'lunas';
                $billing->save();

                // Jika sebelumnya belum lunas dan sekarang menjadi lunas, buat tagihan untuk bulan berikutnya
                if ($wasNotPaid) {
                    $this->createNextMonthBilling($roomResident, $billing);
                }
            } else {
                $billing->save();
            }

            // Redirect kembali ke halaman pembayaran dengan status sukses
            return redirect()->route('gateway.payment.show', ['billingId' => $billing->id])
                ->with('payment_status', 'success')
                ->with('payment_message', 'Pembayaran berhasil diproses. Terima kasih!');
        } else {
            // Jika pembayaran masih pending, simpan status
            $transaction->status = 'menunggu';
            $transaction->save();

            // Redirect dengan status pending
            return redirect()->route('gateway.payment.show', ['billingId' => $billing->id])
                ->with('payment_status', 'pending')
                ->with('payment_message', 'Pembayaran sedang diproses. Status: ' . $transactionStatus);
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

        // Cari transaksi berdasarkan order_id
        $transaction = ResidentPaymentTransaction::where('order_id', $orderId)->first();

        if ($transaction) {
            // Jika transaksi ditemukan, update statusnya
            $transaction->payment_status = $status;
            $transaction->payment_method = $paymentType;

            if ($status == 'capture' || $status == 'settlement') {
                // Pembayaran berhasil, update status
                $billing = ResidentMonthlyBill::findOrFail($transaction->monthly_bill_id);
                $roomResident = RoomResident::findOrFail($billing->room_resident_id);
                $user = User::findOrFail($roomResident->user_id);

                // Set bukti pembayaran
                $transaction->payment_proof = $this->getPaymentProofPath($user->uid, $transactionId);
                $transaction->notes = 'Pembayaran via Midtrans: ' . $paymentType . ' (ID: ' . $transactionId . ')';
                $transaction->status = 'disetujui';
                $transaction->processed_at = Carbon::now();

                // Update billing
                $billing->paid_amount += $transaction->amount;
                $wasNotPaid = $billing->status != 'lunas';

                if ($billing->paid_amount >= $billing->total_amount) {
                    $billing->status = 'lunas';
                    $billing->save();

                    // Jika sebelumnya belum lunas dan sekarang menjadi lunas, buat tagihan untuk bulan berikutnya
                    if ($wasNotPaid) {
                        $this->createNextMonthBilling($roomResident, $billing);
                    }
                } else {
                    $billing->save();
                }
            }

            $transaction->save();
            return response()->json(['status' => 'success']);
        } else {
            // Ekstrak ID tagihan dari order_id
            $billingId = null;

            // Format: INV-xxxxxx-timestamp
            if (strpos($orderId, 'INV-') === 0) {
                $parts = explode('-', $orderId);
                if (count($parts) >= 2) {
                    $billingId = (int) substr($parts[1], 0, 6);
                }
            }

            if (!$billingId) {
                return response()->json(['status' => 'error', 'message' => 'Cannot extract billing ID from order_id'], 400);
            }

            $billing = ResidentMonthlyBill::find($billingId);

            if (!$billing) {
                return response()->json(['status' => 'error', 'message' => 'Billing not found'], 404);
            }

            $roomResident = RoomResident::findOrFail($billing->room_resident_id);
            $user = User::findOrFail($roomResident->user_id);

            if ($status == 'capture' || $status == 'settlement') {
                // Buat transaksi baru
                $transaction = new ResidentPaymentTransaction();
                $transaction->monthly_bill_id = $billing->id;
                $transaction->amount = $billing->total_amount - $billing->paid_amount;
                $transaction->payment_proof = $this->getPaymentProofPath($user->uid, $transactionId);
                $transaction->paid_at = Carbon::now();
                $transaction->notes = 'Pembayaran via Midtrans: ' . $paymentType . ' (ID: ' . $transactionId . ')';
                $transaction->status = 'disetujui';
                $transaction->processed_at = Carbon::now();
                $transaction->order_id = $orderId;
                $transaction->payment_method = $paymentType;
                $transaction->payment_status = $status;
                $transaction->save();

                // Update billing
                $billing->paid_amount += $transaction->amount;
                $wasNotPaid = $billing->status != 'lunas';

                if ($billing->paid_amount >= $billing->total_amount) {
                    $billing->status = 'lunas';
                    $billing->save();

                    // Jika sebelumnya belum lunas dan sekarang menjadi lunas, buat tagihan untuk bulan berikutnya
                    if ($wasNotPaid) {
                        $this->createNextMonthBilling($roomResident, $billing);
                    }
                } else {
                    $billing->save();
                }

                return response()->json(['status' => 'success']);
            }

            return response()->json(['status' => $status]);
        }
    }

    /**
     * Membatalkan transaksi yang sedang berlangsung
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelTransaction(Request $request)
    {
        try {
            $validated = $request->validate([
                'billing_id' => 'required|exists:resident_monthly_bill,id',
                'order_id' => 'required|string',
            ]);

            $billingId = $validated['billing_id'];
            $orderId = $validated['order_id'];

            // Cari transaksi berdasarkan order_id dan billing_id
            $transaction = ResidentPaymentTransaction::where('order_id', $orderId)
                ->where('monthly_bill_id', $billingId)
                ->first();

            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan'
                ], 404);
            }

            // Pastikan pengguna hanya bisa membatalkan transaksinya sendiri
            $billing = ResidentMonthlyBill::findOrFail($billingId);
            $roomResident = RoomResident::findOrFail($billing->room_resident_id);

            if ($roomResident->user_id != Auth::id() && !Auth::user()->hasRole('admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk membatalkan transaksi ini'
                ], 403);
            }

            // Batalkan transaksi - hapus data transaksi jika masih pending
            if ($transaction->payment_status == 'pending' || $transaction->status == 'menunggu') {
                // Catat log sebelum menghapus
                \Log::info('Membatalkan transaksi', [
                    'user_id' => Auth::id(),
                    'transaction_id' => $transaction->id,
                    'order_id' => $orderId,
                    'billing_id' => $billingId
                ]);

                // Hapus transaksi
                $transaction->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil dibatalkan'
                ]);
            } else {
                // Jika sudah settlement/capture, tidak bisa dibatalkan
                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi sudah diproses dan tidak dapat dibatalkan'
                ], 400);
            }
        } catch (\Exception $e) {
            \Log::error('Error membatalkan transaksi: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}

@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/gateway-payment.css') }}">
<!-- Tambahkan Snap.js dari Midtrans -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<div class="container mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Pembayaran</h1>
        <p class="mb-1">Selesaikan pembayaran untuk tagihan Anda</p>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <!-- Status Pembayaran -->
        @if(session('payment_status'))
            <div class="p-4 {{ session('payment_status') == 'success' ? 'bg-green-50 border-green-100' : 'bg-red-50 border-red-100' }} border">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        @if(session('payment_status') == 'success')
                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                        @else
                            <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                        @endif
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium {{ session('payment_status') == 'success' ? 'text-green-800' : 'text-red-800' }}">
                            {{ session('payment_status') == 'success' ? 'Pembayaran Berhasil!' : 'Pembayaran Gagal!' }}
                        </h3>
                        <p class="text-sm {{ session('payment_status') == 'success' ? 'text-green-700' : 'text-red-700' }}">
                            {{ session('payment_message') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Detail Pembayaran -->
        <div class="border-b">
            <div class="flex justify-between items-center bg-gray-50 p-4"
                 data-billing-id="{{ $billing['id'] ?? '' }}"
                 data-billing-amount="{{ $billing['amount'] ?? 0 }}"
                 data-snap-token="{{ $snap_token ?? '' }}"
                 data-invoice-prefix="{{ $billing['invoice_number'] ?? 'INV' }}">
                <div class="flex items-center">
                    <i class="fas fa-file-invoice-dollar text-blue-500 mr-3 text-xl"></i>
                    <h2 class="text-lg font-semibold text-gray-800">Detail Pembayaran</h2>
                </div>
                <div>
                    <span class="px-3 py-1.5 rounded-full text-sm font-medium bg-blue-100 text-blue-700 border border-blue-200">
                        Midtrans Payment
                    </span>
                </div>
            </div>

            <div class="p-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Nomor Tagihan</p>
                        <p class="font-medium text-gray-800">{{ $billing['invoice_number'] ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium text-gray-800">{{ $billing['user']->name ?? auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kamar</p>
                        <p class="font-medium text-gray-800">{{ $billing['room']->room_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Periode</p>
                        <p class="font-medium text-gray-800">{{ $billing['billing_period'] ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Jenis Pembayaran</p>
                        <p class="font-medium text-gray-800">{{ $billing['billing_type'] ?? 'Tagihan Bulanan' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Pembayaran</p>
                        <p class="font-medium text-blue-700 text-lg">Rp {{ number_format($billing['amount'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Gateway Container -->
        <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Metode Pembayaran</h3>

            <div id="payment-gateway-placeholder" class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                @if(!session('payment_status'))
                    <div class="text-center py-4">
                        <p class="mb-4 text-gray-700">Klik tombol di bawah untuk memilih metode pembayaran melalui Midtrans</p>
                        <button id="pay-button" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-6 rounded-lg font-medium">
                            <i class="fas fa-credit-card mr-2"></i> Bayar Sekarang
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="px-5 py-4 bg-gray-50 border-t">
            <div class="flex justify-between items-center">
                <a href="{{ route('resident.billing-overview') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>

                @if(session('payment_status') == 'success')
                <button onclick="printReceipt()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm flex items-center">
                    <i class="fas fa-print mr-2"></i> Cetak Bukti Pembayaran
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi payment gateway
    document.addEventListener('DOMContentLoaded', function() {
        // Mendapatkan elemen dengan data tagihan
        const billingElement = document.querySelector('[data-billing-id]');
        const billingId = billingElement ? billingElement.dataset.billingId : '';
        const snapToken = billingElement ? billingElement.dataset.snapToken : '';
        const invoicePrefix = billingElement ? billingElement.dataset.invoicePrefix : 'INV';

        // Inisialisasi Midtrans Snap
        if (billingId && snapToken && !document.querySelector('.payment-success, .payment-error')) {
            const payButton = document.getElementById('pay-button');

            if (payButton) {
                payButton.addEventListener('click', function() {
                    // Buat ulang Snap Token dengan order_id yang unik
                    getNewSnapToken(billingId, invoicePrefix);
                });
            }
        }
    });

    /**
     * Mendapatkan Snap Token baru untuk menghindari error order_id telah digunakan
     */
    function getNewSnapToken(billingId, invoicePrefix) {
        // Tampilkan loading pada tombol
        const payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.disabled = true;
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        }

        // Buat timestamp unik untuk order_id
        const timestamp = new Date().getTime();
        const uniqueOrderId = `${invoicePrefix}-${timestamp}`;

        // Buat AJAX request untuk mendapatkan token baru
        fetch('{{ route("gateway.payment.get-token") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                billing_id: billingId,
                order_id: uniqueOrderId
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.snap_token) {
                // Panggil snap.pay dengan token yang baru
                snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        sendPaymentResult(result, billingId, 'success');
                    },
                    onPending: function(result) {
                        sendPaymentResult(result, billingId, 'pending');
                    },
                    onError: function(result) {
                        sendPaymentResult(result, billingId, 'error');
                    },
                    onClose: function() {
                        console.log('Customer closed the payment popup without completing payment');
                        // Reset tombol bayar
                        if (payButton) {
                            payButton.disabled = false;
                            payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
                        }
                    }
                });
            } else {
                console.error('Error:', data.error || 'No Snap token received');
                alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
                // Reset tombol bayar
                if (payButton) {
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
            // Reset tombol bayar
            if (payButton) {
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
            }
        });
    }

    /**
     * Kirim hasil pembayaran ke server
     */
    function sendPaymentResult(result, billingId, status) {
        // Buat form untuk mengirim data pembayaran
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('gateway.payment.process') }}';
        form.style.display = 'none';

        // CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);

        // Billing ID
        const billingIdInput = document.createElement('input');
        billingIdInput.type = 'hidden';
        billingIdInput.name = 'billing_id';
        billingIdInput.value = billingId;
        form.appendChild(billingIdInput);

        // Tambahkan semua data dari hasil transaksi
        for (const key in result) {
            if (result.hasOwnProperty(key)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = result[key];
                form.appendChild(input);
            }
        }

        // Payment Method
        const paymentMethodInput = document.createElement('input');
        paymentMethodInput.type = 'hidden';
        paymentMethodInput.name = 'payment_method';
        paymentMethodInput.value = result.payment_type;
        form.appendChild(paymentMethodInput);

        // Transaction Status
        const transactionStatusInput = document.createElement('input');
        transactionStatusInput.type = 'hidden';
        transactionStatusInput.name = 'transaction_status';
        transactionStatusInput.value = result.transaction_status || status;
        form.appendChild(transactionStatusInput);

        // Transaction ID
        if (result.transaction_id) {
            const transactionIdInput = document.createElement('input');
            transactionIdInput.type = 'hidden';
            transactionIdInput.name = 'transaction_id';
            transactionIdInput.value = result.transaction_id;
            form.appendChild(transactionIdInput);
        }

        // Order ID
        const orderIdInput = document.createElement('input');
        orderIdInput.type = 'hidden';
        orderIdInput.name = 'order_id';
        orderIdInput.value = result.order_id;
        form.appendChild(orderIdInput);

        // Tambahkan form ke body dan submit
        document.body.appendChild(form);
        form.submit();
    }

    function printReceipt() {
        window.print();
    }
</script>
@endsection

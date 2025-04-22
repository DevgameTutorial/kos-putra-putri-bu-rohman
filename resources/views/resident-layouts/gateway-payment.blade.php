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
            <div class="p-4 {{ session('payment_status') == 'success' ? 'bg-green-50 border-green-100' : (session('payment_status') == 'pending' ? 'bg-yellow-50 border-yellow-100' : 'bg-red-50 border-red-100') }} border">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        @if(session('payment_status') == 'success')
                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                        @elseif(session('payment_status') == 'pending')
                            <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                        @else
                            <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                        @endif
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium {{ session('payment_status') == 'success' ? 'text-green-800' : (session('payment_status') == 'pending' ? 'text-yellow-800' : 'text-red-800') }}">
                            {{ session('payment_status') == 'success' ? 'Pembayaran Berhasil!' : (session('payment_status') == 'pending' ? 'Pembayaran Sedang Diproses' : 'Pembayaran Gagal!') }}
                        </h3>
                        <p class="text-sm {{ session('payment_status') == 'success' ? 'text-green-700' : (session('payment_status') == 'pending' ? 'text-yellow-700' : 'text-red-700') }}">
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
                 data-order-id="{{ $order_id ?? '' }}"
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
                    @if($order_id)
                    <div>
                        <p class="text-sm text-gray-500">Order ID</p>
                        <p class="font-medium text-gray-800">{{ $order_id }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Payment Gateway Container -->
        <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Metode Pembayaran</h3>

            <div id="payment-gateway-placeholder" class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                @if($payment_info)
                    <!-- Informasi Pembayaran -->
                    <div id="payment-info-container" class="mb-4">
                        <div class="flex items-center mb-3">
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                {{ $payment_info['status'] == 'settlement' || $payment_info['status'] == 'capture' ? 'bg-green-100 text-green-800' :
                                   ($payment_info['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $payment_info['status'] == 'settlement' || $payment_info['status'] == 'capture' ? 'Pembayaran Berhasil' :
                                   ($payment_info['status'] == 'pending' ? 'Menunggu Pembayaran' : 'Pembayaran Gagal') }}
                            </span>
                            @if($payment_info['status'] == 'pending')
                            <div class="ml-2 text-sm text-gray-600">
                                <span id="status-refresh-timer">Refresh status dalam 30 detik</span>
                            </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                <p class="font-medium text-gray-800">{{ ucfirst($payment_info['payment_type'] ?? '-') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Waktu Transaksi</p>
                                <p class="font-medium text-gray-800">{{ $payment_info['time'] ?? '-' }}</p>
                            </div>
                        </div>

                        @if(!empty($payment_info['instructions']))
                            <div class="border-t border-gray-200 pt-4 mt-4">
                                <h4 class="font-semibold text-gray-800 mb-2">Instruksi Pembayaran</h4>

                                <div class="space-y-4">
                                    @foreach($payment_info['instructions'] as $instruction)
                                        <div class="p-3 bg-white border border-gray-200 rounded-md">
                                            <p class="font-medium text-gray-800 mb-1">{{ $instruction['type'] }}</p>

                                            @if(isset($instruction['account_number']))
                                                <div class="flex items-center justify-between">
                                                    <p class="text-gray-600">Nomor Akun:</p>
                                                    <div class="flex items-center">
                                                        <span class="font-mono text-blue-600 mr-2" id="account-number-{{ $loop->index }}">{{ $instruction['account_number'] }}</span>
                                                        <button onclick="copyToClipboard('account-number-{{ $loop->index }}')" class="text-blue-500 hover:text-blue-700">
                                                            <i class="fas fa-copy"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                @if(isset($instruction['bank']))
                                                    <p class="text-gray-600 mt-1">Bank: {{ strtoupper($instruction['bank']) }}</p>
                                                @endif
                                            @endif

                                            @if(isset($instruction['code']))
                                                <div class="flex items-center justify-between">
                                                    <p class="text-gray-600">Kode Pembayaran:</p>
                                                    <div class="flex items-center">
                                                        <span class="font-mono text-blue-600 mr-2" id="payment-code-{{ $loop->index }}">{{ $instruction['code'] }}</span>
                                                        <button onclick="copyToClipboard('payment-code-{{ $loop->index }}')" class="text-blue-500 hover:text-blue-700">
                                                            <i class="fas fa-copy"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(isset($instruction['url']))
                                                <div class="mt-2">
                                                    <p class="text-gray-600 mb-2">QR Code:</p>
                                                    <div class="flex justify-center">
                                                        <img src="{{ $instruction['url'] }}" alt="QR Code" class="w-48 h-48">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @elseif(session('payment_status') == 'success')
                    <!-- Tampilan ketika pembayaran berhasil -->
                    <div class="text-center py-4">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-4">
                            <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                        </div>
                        <p class="text-green-700 text-lg font-medium mb-2">Pembayaran Berhasil!</p>
                        <p class="text-gray-600 mb-4">{{ session('payment_message') }}</p>
                        <a href="{{ route('resident.billing-overview') }}" class="bg-green-500 hover:bg-green-600 text-white py-2 px-6 rounded-lg font-medium inline-flex items-center">
                            <i class="fas fa-th-list mr-2"></i> Lihat Semua Tagihan
                        </a>
                    </div>
                @elseif(session('payment_status') == 'pending')
                    <!-- Tampilan ketika pembayaran sedang diproses -->
                    <div class="text-center py-4">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-100 mb-4">
                            <i class="fas fa-clock text-yellow-500 text-3xl"></i>
                        </div>
                        <p class="text-yellow-700 text-lg font-medium mb-2">Pembayaran Sedang Diproses</p>
                        <p class="text-gray-600 mb-4">{{ session('payment_message') }}</p>
                        <p class="text-sm text-gray-500 mb-4">Halaman akan diperbarui secara otomatis setelah pembayaran berhasil.</p>
                        <div class="flex justify-center space-x-4">
                            <button onclick="window.location.reload()" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-6 rounded-lg font-medium inline-flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Refresh
                            </button>
                            <a href="{{ route('resident.billing-overview') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-6 rounded-lg font-medium inline-flex items-center">
                                <i class="fas fa-th-list mr-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                @else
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
        const orderId = billingElement ? billingElement.dataset.orderId : '';
        const invoicePrefix = billingElement ? billingElement.dataset.invoicePrefix : 'INV';

        // Set up refreshing status jika ada order_id
        if (orderId && billingId) {
            setupStatusRefresh(orderId, billingId);
        }

        // Inisialisasi Midtrans Snap
        const payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.addEventListener('click', function() {
                // Buat ulang Snap Token dengan order_id yang unik
                getNewSnapToken(billingId, invoicePrefix);
            });
        }
    });

    // Set up timer untuk refresh status pembayaran
    function setupStatusRefresh(orderId, billingId) {
        // Tampilkan countdown
        const timerElement = document.getElementById('status-refresh-timer');
        let countdown = 30;
        let shouldContinue = true;

        function updateCountdown() {
            if (!shouldContinue) {
                return;
            }

            if (timerElement) {
                timerElement.textContent = `Refresh status dalam ${countdown} detik`;
            }
            countdown--;

            if (countdown < 0) {
                // Refresh status
                checkPaymentStatus(orderId, billingId, (success) => {
                    // Jika transaksi tidak ditemukan, hentikan timer
                    if (!success) {
                        shouldContinue = false;
                        if (window.statusRefreshInterval) {
                            clearInterval(window.statusRefreshInterval);
                        }
                    }
                });
                countdown = 30;
            }
        }

        // Update countdown setiap detik
        const intervalId = setInterval(updateCountdown, 1000);

        // Simpan interval ID di window object agar bisa diclear jika diperlukan
        window.statusRefreshInterval = intervalId;

        // Panggil sekali untuk menginisialisasi timer
        updateCountdown();
    }

    // Cek status pembayaran dari server
    function checkPaymentStatus(orderId, billingId, callback) {
        fetch('{{ route("gateway.payment.check-status") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                order_id: orderId,
                billing_id: billingId
            })
        })
        .then(response => {
            if (response.status === 404) {
                // Transaksi tidak ditemukan atau sudah kadaluarsa
                console.log('Transaksi tidak ditemukan atau sudah kadaluarsa. Mereload halaman...');
                // Tunggu sebentar lalu reload halaman untuk menampilkan form bayar baru
                setTimeout(() => {
                    window.location.reload();
                }, 2000);

                if (callback && typeof callback === 'function') {
                    callback(false);
                }

                return { success: false, error: 'Transaksi tidak ditemukan' };
            }

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Jika status berubah menjadi settlement atau capture (sukses), refresh halaman
                if (data.status === 'settlement' || data.status === 'capture' || data.status === 'success') {
                    window.location.reload();
                }

                // Update tampilan dengan informasi pembayaran terbaru
                if (data.payment_info) {
                    updatePaymentInfoDisplay(data.payment_info);
                }

                if (callback && typeof callback === 'function') {
                    callback(true);
                }
            }
        })
        .catch(error => {
            console.error('Error checking payment status:', error);

            if (callback && typeof callback === 'function') {
                callback(false);
            }
        });
    }

    // Update tampilan informasi pembayaran
    function updatePaymentInfoDisplay(paymentInfo) {
        // Implementasi update UI jika diperlukan
        console.log('Received updated payment info:', paymentInfo);
    }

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
            if (response.status === 409) {
                // Status 409 Conflict - Ada transaksi yang sedang berlangsung
                return response.json().then(data => {
                    // Reset tombol bayar
                    if (payButton) {
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
                    }

                    // Tampilkan informasi transaksi yang sedang berlangsung
                    const gatewayPlaceholder = document.getElementById('payment-gateway-placeholder');
                    if (gatewayPlaceholder) {
                        // Buat elemen alert
                        const alertContainer = document.createElement('div');
                        alertContainer.className = 'bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-4 mb-4';

                        const alertContent = `
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-circle text-yellow-500 text-xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-yellow-800">Transaksi Sedang Berlangsung</h3>
                                    <p class="mt-1 text-sm text-yellow-700">${data.message || 'Anda memiliki transaksi pembayaran yang sedang diproses.'}</p>
                                </div>
                            </div>
                        `;

                        alertContainer.innerHTML = alertContent;

                        // Jika ada payment_info, tampilkan instruksi pembayaran
                        if (data.payment_info) {
                            // Buat container untuk informasi pembayaran
                            const paymentInfoContainer = document.createElement('div');
                            paymentInfoContainer.id = 'payment-info-container';
                            paymentInfoContainer.className = 'mt-4';

                            // Buat tampilan sesuai dengan data payment_info
                            let paymentInfoHTML = `
                                <div class="border-t border-yellow-200 pt-4 mt-2">
                                    <h4 class="font-semibold text-gray-800 mb-2">Detail Pembayaran</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                            <p class="font-medium text-gray-800">${data.payment_info.payment_type ? data.payment_info.payment_type.charAt(0).toUpperCase() + data.payment_info.payment_type.slice(1) : '-'}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Status</p>
                                            <p class="font-medium text-${data.payment_info.status === 'pending' ? 'yellow' : 'gray'}-700">${data.payment_info.status === 'pending' ? 'Menunggu Pembayaran' : data.payment_info.status}</p>
                                        </div>
                                    </div>
                            `;

                            // Tambahkan instruksi pembayaran jika ada
                            if (data.payment_info.instructions && data.payment_info.instructions.length > 0) {
                                paymentInfoHTML += `
                                    <div class="border-t border-gray-200 pt-4 mt-4">
                                        <h4 class="font-semibold text-gray-800 mb-2">Instruksi Pembayaran</h4>
                                        <div class="space-y-4">
                                `;

                                data.payment_info.instructions.forEach((instruction, index) => {
                                    paymentInfoHTML += `
                                        <div class="p-3 bg-white border border-gray-200 rounded-md">
                                            <p class="font-medium text-gray-800 mb-1">${instruction.type}</p>
                                    `;

                                    if (instruction.account_number) {
                                        paymentInfoHTML += `
                                            <div class="flex items-center justify-between">
                                                <p class="text-gray-600">Nomor Akun:</p>
                                                <div class="flex items-center">
                                                    <span class="font-mono text-blue-600 mr-2" id="account-number-${index}">${instruction.account_number}</span>
                                                    <button onclick="copyToClipboard('account-number-${index}')" class="text-blue-500 hover:text-blue-700">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        `;

                                        if (instruction.bank) {
                                            paymentInfoHTML += `
                                                <p class="text-gray-600 mt-1">Bank: ${instruction.bank.toUpperCase()}</p>
                                            `;
                                        }
                                    }

                                    if (instruction.code) {
                                        paymentInfoHTML += `
                                            <div class="flex items-center justify-between">
                                                <p class="text-gray-600">Kode Pembayaran:</p>
                                                <div class="flex items-center">
                                                    <span class="font-mono text-blue-600 mr-2" id="payment-code-${index}">${instruction.code}</span>
                                                    <button onclick="copyToClipboard('payment-code-${index}')" class="text-blue-500 hover:text-blue-700">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        `;
                                    }

                                    if (instruction.url) {
                                        paymentInfoHTML += `
                                            <div class="mt-2">
                                                <p class="text-gray-600 mb-2">QR Code:</p>
                                                <div class="flex justify-center">
                                                    <img src="${instruction.url}" alt="QR Code" class="w-48 h-48">
                                                </div>
                                            </div>
                                        `;
                                    }

                                    paymentInfoHTML += `</div>`;
                                });

                                paymentInfoHTML += `
                                        </div>
                                    </div>
                                `;
                            }

                            paymentInfoHTML += `
                                <div class="mt-4 flex justify-center">
                                    <button onclick="window.location.reload()" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-6 rounded-lg font-medium">
                                        <i class="fas fa-sync-alt mr-2"></i> Refresh Status
                                    </button>
                                </div>
                            `;

                            paymentInfoContainer.innerHTML = paymentInfoHTML;

                            // Tambahkan kedua elemen ke gateway placeholder
                            gatewayPlaceholder.innerHTML = '';
                            gatewayPlaceholder.appendChild(alertContainer);
                            gatewayPlaceholder.appendChild(paymentInfoContainer);
                        } else {
                            // Jika tidak ada payment_info, hanya tampilkan alert
                            gatewayPlaceholder.innerHTML = '';
                            gatewayPlaceholder.appendChild(alertContainer);

                            // Tambahkan tombol refresh
                            const refreshButton = document.createElement('div');
                            refreshButton.className = 'mt-4 flex justify-center';
                            refreshButton.innerHTML = `
                                <button onclick="window.location.reload()" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-6 rounded-lg font-medium">
                                    <i class="fas fa-sync-alt mr-2"></i> Refresh Status
                                </button>
                            `;

                            gatewayPlaceholder.appendChild(refreshButton);
                        }
                    }

                    // Jangan lakukan proses lebih lanjut
                    throw new Error('Ada transaksi yang sedang berlangsung');
                });
            }

            if (!response.ok) {
                return response.json().then(errorData => {
                    throw new Error(errorData.error || 'Terjadi kesalahan pada server');
                });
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

                        // Refresh halaman untuk melihat instruksi pembayaran jika ada
                        // (dalam kasus VA, QRIS, dll yang dibuat meskipun popup ditutup)
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else {
                console.error('Error:', data.error || 'No Snap token received');
                showErrorMessage(data.error || 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');

                // Reset tombol bayar
                if (payButton) {
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
                }
            }
        })
        .catch(error => {
            if (error.message !== 'Ada transaksi yang sedang berlangsung') {
                console.error('Error:', error);
                showErrorMessage(error.message || 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');

                // Reset tombol bayar
                if (payButton) {
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="fas fa-credit-card mr-2"></i> Bayar Sekarang';
                }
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

    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        if (!element) return;

        const text = element.innerText;

        // Buat element textarea untuk menyalin
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);

        // Tampilkan notifikasi bahwa teks telah disalin
        const originalText = element.innerText;
        element.innerText = 'Disalin!';
        setTimeout(() => {
            element.innerText = originalText;
        }, 1000);
    }

    /**
     * Menampilkan pesan error ke pengguna
     */
    function showErrorMessage(message) {
        const gatewayPlaceholder = document.getElementById('payment-gateway-placeholder');
        if (gatewayPlaceholder) {
            // Buat elemen alert error
            const errorAlert = document.createElement('div');
            errorAlert.className = 'bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-4';

            const errorContent = `
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-red-800">Terjadi Kesalahan</h3>
                        <p class="mt-1 text-sm text-red-700">${message}</p>
                    </div>
                </div>
                <div class="mt-4 flex justify-center">
                    <button onclick="window.location.reload()" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg font-medium text-sm">
                        <i class="fas fa-sync-alt mr-2"></i> Refresh Halaman
                    </button>
                </div>
            `;

            errorAlert.innerHTML = errorContent;

            // Tampilkan elemen error
            const paymentForm = document.querySelector('.text-center.py-4');
            if (paymentForm) {
                paymentForm.appendChild(errorAlert);
            } else {
                gatewayPlaceholder.innerHTML = '';
                gatewayPlaceholder.appendChild(errorAlert);
            }
        } else {
            // Fallback ke alert jika elemen gateway tidak ditemukan
            alert(message);
        }
    }
</script>
@endsection

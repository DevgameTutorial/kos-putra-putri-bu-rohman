@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/gateway-payment.css') }}">
<!-- Tambahkan Snap.js dari Midtrans -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Pembayaran</h1>
        <p class="mb-1">Selesaikan pembayaran untuk tagihan Anda</p>
    </div>

    <!-- URL yang dibutuhkan oleh JavaScript -->
    <input type="hidden" id="check-status-url" value="{{ route('gateway.payment.check-status') }}">
    <input type="hidden" id="get-token-url" value="{{ route('gateway.payment.get-token') }}">
    <input type="hidden" id="process-url" value="{{ route('gateway.payment.process') }}">
    <input type="hidden" id="cancel-url" value="{{ route('resident.billing-overview') }}">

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

                        <!-- Tambahkan tombol tindakan -->
                        <div class="flex justify-center space-x-4 mt-6">
                            <button onclick="window.location.reload()" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg font-medium text-sm flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Refresh Status
                            </button>
                            <button onclick="resetPayment()" class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg font-medium text-sm flex items-center">
                                <i class="fas fa-credit-card mr-2"></i> Lihat Info Pembayaran
                            </button>
                            <button onclick="cancelPayment()" class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg font-medium text-sm flex items-center">
                                <i class="fas fa-times mr-2"></i> Batalkan Transaksi
                            </button>
                        </div>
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
                            <button onclick="resetPayment()" class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-6 rounded-lg font-medium inline-flex items-center">
                                <i class="fas fa-credit-card mr-2"></i> Lihat Info Pembayaran
                            </button>
                            <button onclick="cancelPayment()" class="bg-red-500 hover:bg-red-600 text-white py-2 px-6 rounded-lg font-medium inline-flex items-center">
                                <i class="fas fa-times mr-2"></i> Batalkan Transaksi
                            </button>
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

<!-- Tambahkan file JavaScript yang telah dipindahkan -->
<script src="{{ asset('js/gateway-payment.js') }}"></script>
@endsection
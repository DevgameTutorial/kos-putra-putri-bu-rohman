@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/billing-overview.css') }}">
<script defer src="{{ asset('js/billing-overview.js') }}"></script>

<div class="container mx-auto">
    <!-- Alert Messages -->
    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-red-500" role="button" onclick="this.parentElement.parentElement.remove()" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
        </span>
    </div>
    @endif

    @if(session('info'))
    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Info!</strong>
        <span class="block sm:inline">{{ session('info') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-blue-500" role="button" onclick="this.parentElement.parentElement.remove()" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
        </span>
    </div>
    @endif

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Sukses!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" onclick="this.parentElement.parentElement.remove()" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
        </span>
    </div>
    @endif

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Tagihan & Pembayaran</h1>
        <p class="mb-1">Kelola tagihan dan pembayaran kamar kos Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daftar Tagihan -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Daftar Tagihan</h2>
                    <i class="fas fa-file-invoice-dollar text-blue-500 text-xl"></i>
                </div>
                <div class="border-t pt-4">
                    @if(isset($unpaidBills) && count($unpaidBills) > 0)
                        <!-- Tagihan Bulan Ini -->
                        @if(isset($activeBill))
                        <div class="bg-yellow-50 p-3 rounded-lg mb-4 border border-yellow-200">
                            <p class="text-yellow-700 font-medium"><i class="fas fa-exclamation-circle mr-2"></i> Tagihan Bulan Ini</p>
                        </div>
                        <div class="bg-white border border-blue-100 rounded-lg shadow-sm overflow-hidden mb-5">
                            <!-- Header Tagihan -->
                            <div class="flex justify-between items-center bg-gradient-to-r from-blue-50 to-blue-100 p-4 border-b border-blue-100">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-blue-500 mr-3 text-xl"></i>
                                    <div>
                                        <h3 class="font-medium text-gray-800">Periode: {{ Carbon\Carbon::parse($activeBill->billing_month)->isoFormat('MMMM Y') }}</h3>
                                        <p class="text-xs text-gray-500">Jatuh Tempo: {{ Carbon\Carbon::parse($activeBill->billing_month)->isoFormat('D MMMM Y') }}</p>
                                    </div>
                                </div>
                                <div>
                                    <span class="px-3 py-1.5 rounded-full text-sm font-medium
                                        @if($activeBill->status == 'lunas') bg-green-100 text-green-700 border border-green-200
                                        @else bg-red-100 text-red-700 border border-red-200 @endif">
                                        {{ ucfirst($activeBill->status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Detail Tagihan -->
                            <div class="p-4">
                                <!-- Progres Pembayaran -->
                                @php
                                    $percentPaid = $activeBill->total_amount > 0 ?
                                        ($activeBill->paid_amount / $activeBill->total_amount) * 100 : 0;
                                @endphp

                                @if($activeBill->status == 'lunas')
                                    <div class="mb-3">
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="text-gray-600">Pembayaran</span>
                                            <span class="text-green-600 font-medium">100% Selesai</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-3">
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="text-gray-600">Pembayaran</span>
                                            <span class="text-{{ $percentPaid > 0 ? 'blue' : 'red' }}-600 font-medium">
                                                {{ number_format($percentPaid, 0) }}% Dibayar
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-{{ $percentPaid > 0 ? 'blue' : 'red' }}-500 h-2 rounded-full transition-all duration-500"
                                                style="width: {{ $percentPaid }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Total Tagihan Keseluruhan -->
                                <div class="mb-4 text-center p-3 bg-gray-100 border border-gray-200 rounded-lg">
                                    <p class="text-sm text-gray-600">Total Tagihan</p>
                                    <p class="text-lg font-semibold text-gray-800">Rp. {{ number_format($activeBill->total_amount, 0, ',', '.') }}</p>
                                </div>

                                <!-- Rincian Biaya -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div class="bg-green-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-500">Telah Dibayar</p>
                                        <p class="font-medium text-green-700">Rp. {{ number_format($activeBill->paid_amount, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="bg-blue-50 p-3 rounded-lg">
                                        <p class="text-sm text-gray-500">Sisa Pembayaran</p>
                                        <p class="font-medium text-blue-700">Rp. {{ number_format($activeBill->total_amount - $activeBill->paid_amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <!-- Tombol Aksi -->
                                <div class="flex justify-end">
                                    @if($activeBill->status !== 'lunas')
                                        <a href="{{ route('gateway.payment.show', ['billingId' => $activeBill->id]) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm flex items-center">
                                            <i class="fas fa-credit-card mr-2"></i>
                                            @if($activeBill->paid_amount > 0)
                                                Bayar Sisa
                                            @else
                                                Bayar Sekarang
                                            @endif
                                        </a>
                                    @else
                                        <button class="bg-green-500 text-white px-4 py-2 rounded-md text-sm flex items-center" disabled>
                                            <i class="fas fa-check-circle mr-2"></i> Sudah Dibayar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Daftar Tagihan Belum Lunas Lainnya -->
                        <h3 class="text-md font-medium text-gray-700 mb-3">Tagihan Belum Lunas</h3>
                        <div class="space-y-4">
                            @foreach($unpaidBills as $bill)
                                @if(!isset($activeBill) || $bill->id != $activeBill->id)
                                <div class="bg-white border border-gray-200 hover-scale rounded-lg shadow-sm overflow-hidden">
                                    <div class="flex justify-between items-center bg-gray-50 p-4 border-b border-gray-200">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-alt text-gray-500 mr-3"></i>
                                            <div>
                                                <h3 class="font-medium text-gray-800">Periode: {{ Carbon\Carbon::parse($bill->billing_month)->isoFormat('MMMM Y') }}</h3>
                                                <p class="text-xs text-gray-500">Jatuh Tempo: {{ Carbon\Carbon::parse($bill->billing_month)->isoFormat('D MMMM Y') }}</p>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="px-3 py-1.5 rounded-full text-sm font-medium bg-red-100 text-red-700 border border-red-200">
                                                {{ ucfirst($bill->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <div class="flex flex-wrap justify-between items-center">
                                            <div class="mb-2 md:mb-0">
                                                <p class="text-sm text-gray-500">Total Tagihan</p>
                                                <p class="font-semibold text-gray-800">Rp. {{ number_format($bill->total_amount, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="mb-2 md:mb-0">
                                                <p class="text-sm text-gray-500">Telah Dibayar</p>
                                                <p class="font-medium text-green-700">Rp. {{ number_format($bill->paid_amount, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="mb-2 md:mb-0">
                                                <p class="text-sm text-gray-500">Sisa</p>
                                                <p class="font-medium text-blue-700">Rp. {{ number_format($bill->total_amount - $bill->paid_amount, 0, ',', '.') }}</p>
                                            </div>
                                            <div class="mt-2 md:mt-0">
                                                <a href="{{ route('gateway.payment.show', ['billingId' => $bill->id]) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-md text-sm flex items-center">
                                                    <i class="fas fa-credit-card mr-1"></i> Bayar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                            <div class="text-center">
                                <i class="fas fa-file-invoice text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500">Belum ada tagihan yang perlu dibayar</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Informasi Kamar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Info Kamar</h2>
                    <i class="fas fa-bed text-blue-500 text-xl"></i>
                </div>
                <div class="border-t pt-4">
                    @if(isset($roomInfo))
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Nomor Kamar:</span>
                                <span class="font-medium bg-blue-100 px-2 py-1 rounded text-blue-800">{{ $roomInfo->room->room_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tipe Kamar:</span>
                                <span class="font-medium">{{ ucfirst($roomInfo->room->room_type) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Harga Bulanan:</span>
                                <span class="font-medium text-blue-700">Rp {{ number_format($roomInfo->monthly_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal Masuk:</span>
                                <span class="font-medium">{{ $roomInfo->move_in_date->format('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="font-medium {{ $roomInfo->status == 'aktif' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ucfirst($roomInfo->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('resident.room-information') }}" class="text-blue-500 hover:underline text-sm inline-flex items-center">
                                <i class="fas fa-info-circle mr-1"></i> Detail kamar
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-500">Anda belum memiliki kamar</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 w-[450px] sm:w-full">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Riwayat Transaksi</h2>
            <i class="fas fa-history text-blue-500 text-xl"></i>
        </div>
        <div class="border-t pt-4">
            @if(isset($transactions) && count($transactions) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($transactions as $index => $transaction)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        {{ $index + 1 + ($transactions->currentPage() - 1) * $transactions->perPage() }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        {{ Carbon\Carbon::parse($transaction->paid_at)->isoFormat('D MMM Y HH:mm') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        {{ Carbon\Carbon::parse($transaction->monthlyBill->billing_month)->isoFormat('MMMM Y') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        @if($transaction->order_id)
                                            <span class="text-xs bg-blue-50 px-2 py-1 rounded border border-blue-100">{{ $transaction->order_id }}</span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        @if($transaction->payment_method)
                                            <span class="bg-indigo-50 text-indigo-700 text-xs px-2 py-1 rounded-md border border-indigo-100">
                                                {{ ucfirst($transaction->payment_method) }}
                                            </span>
                                        @else
                                            <span class="bg-gray-50 text-gray-500 text-xs px-2 py-1 rounded-md border border-gray-100">
                                                Manual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-800">
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($transaction->status == 'disetujui') bg-green-100 text-green-800 border border-green-200
                                            @elseif($transaction->status == 'ditolak') bg-red-100 text-red-800 border border-red-200
                                            @else bg-yellow-100 text-yellow-800 border border-yellow-200 @endif">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <button class="text-blue-500 hover:text-blue-700 view-detail bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition-colors"
                                                data-id="{{ $transaction->id }}"
                                                data-date="{{ Carbon\Carbon::parse($transaction->paid_at)->isoFormat('D MMM Y HH:mm') }}"
                                                data-amount="{{ number_format($transaction->amount, 0, ',', '.') }}"
                                                data-status="{{ $transaction->status }}"
                                                data-proof="{{ $transaction->payment_proof }}"
                                                data-notes="{{ $transaction->notes ?? 'Tidak ada catatan' }}"
                                                data-order-id="{{ $transaction->order_id ?? '-' }}"
                                                data-method="{{ $transaction->payment_method ?? 'Manual' }}"
                                                data-period="{{ Carbon\Carbon::parse($transaction->monthlyBill->billing_month)->isoFormat('MMMM Y') }}">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination dengan styling yang lebih baik -->
                @if($transactions->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200 sm:px-6 mt-4">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @else
                <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-receipt text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada riwayat transaksi</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Detail Transaksi yang Sudah Diperbaiki -->
<div id="transactionModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-3 border-b bg-blue-50">
            <div class="flex justify-between items-center">
                <h3 class="text-base font-bold text-gray-800">Detail Transaksi</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <p class="text-xs text-gray-500">ID Transaksi</p>
                    <p id="modalOrderId" class="font-medium bg-blue-50 p-1.5 rounded text-blue-700 text-xs"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Metode Pembayaran</p>
                    <p id="modalMethod" class="font-medium bg-indigo-50 p-1.5 rounded text-indigo-700 text-xs"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Tanggal Pembayaran</p>
                    <p id="modalDate" class="font-medium p-1.5 bg-gray-50 rounded text-xs"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Periode Tagihan</p>
                    <p id="modalPeriod" class="font-medium p-1.5 bg-gray-50 rounded text-xs"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Jumlah</p>
                    <p id="modalAmount" class="font-medium text-green-700 p-1.5 bg-green-50 rounded text-xs"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Status</p>
                    <p id="modalStatus" class="font-medium p-1.5 rounded text-xs"></p>
                </div>
            </div>

            <div class="mt-3">
                <p class="text-xs text-gray-500">Catatan</p>
                <p id="modalNotes" class="text-xs bg-gray-50 p-1.5 rounded border border-gray-100"></p>
            </div>

            <div class="mt-3">
                <p class="text-xs text-gray-500 mb-1">Bukti Pembayaran</p>
                <div class="border rounded-lg overflow-hidden shadow-sm">
                    <img id="modalProof" src="" alt="Bukti Pembayaran" class="w-full">
                </div>
            </div>
        </div>
        <div class="px-4 py-2 border-t bg-gray-50 flex justify-end">
            <button id="closeModalBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-3 py-1.5 rounded text-xs transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

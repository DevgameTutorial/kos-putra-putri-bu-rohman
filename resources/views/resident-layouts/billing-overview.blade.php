@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/billing-overview.css') }}">
<script defer src="{{ asset('js/billing-overview.js') }}"></script>

<div class="container mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Tagihan & Pembayaran</h1>
        <p class="mb-1">Kelola tagihan dan pembayaran kamar kos Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tagihan Aktif -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Tagihan Aktif</h2>
                    <i class="fas fa-file-invoice-dollar text-blue-500 text-xl"></i>
                </div>
                <div class="border-t pt-4">
                    @if(isset($activeBill))
                        <div class="bg-white border border-blue-100 rounded-lg shadow-sm overflow-hidden">
                            <!-- Header Tagihan -->
                            <div class="flex justify-between items-center bg-gradient-to-r from-blue-50 to-blue-100 p-4 border-b border-blue-100">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-blue-500 mr-3 text-xl"></i>
                                    <div>
                                        <h3 class="font-medium text-gray-800">Periode: {{ $activeBill->billing_month->format('F Y') }}</h3>
                                        <p class="text-xs text-gray-500">Jatuh Tempo: {{ $activeBill->billing_month->endOfMonth()->format('d F Y') }}</p>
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
                                    <p class="text-sm text-gray-600">Total Tagihan Bulan Ini</p>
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
                                        <button id="paymentBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm flex items-center">
                                            <i class="fas fa-credit-card mr-2"></i>
                                            @if($activeBill->paid_amount > 0)
                                                Bayar Sisa
                                            @else
                                                Bayar Sekarang
                                            @endif
                                        </button>
                                    @else
                                        <button class="bg-green-500 text-white px-4 py-2 rounded-md text-sm flex items-center" disabled>
                                            <i class="fas fa-check-circle mr-2"></i> Sudah Dibayar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                            <div class="text-center">
                                <i class="fas fa-file-invoice text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500">Belum ada tagihan aktif saat ini</p>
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
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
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
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($transactions as $transaction)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        {{ $transaction->paid_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                        {{ $transaction->monthlyBill->billing_month->format('F Y') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-800">
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($transaction->status == 'disetujui') bg-green-100 text-green-800
                                            @elseif($transaction->status == 'ditolak') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($transaction->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <button class="text-blue-500 hover:text-blue-700 view-detail"
                                                data-id="{{ $transaction->id }}"
                                                data-date="{{ $transaction->paid_at->format('d M Y H:i') }}"
                                                data-amount="{{ number_format($transaction->amount, 0, ',', '.') }}"
                                                data-status="{{ $transaction->status }}"
                                                data-proof="{{ $transaction->payment_proof }}"
                                                data-notes="{{ $transaction->notes ?? 'Tidak ada catatan' }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                @if($transactions->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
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

<!-- Modal Detail Transaksi -->
<div id="transactionModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4">
        <div class="p-5 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Detail Transaksi</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-5">
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pembayaran</p>
                    <p id="modalDate" class="font-medium"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jumlah</p>
                    <p id="modalAmount" class="font-medium text-green-600"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p id="modalStatus" class="font-medium"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Catatan</p>
                    <p id="modalNotes" class="text-sm bg-gray-50 p-2 rounded"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bukti Pembayaran</p>
                    <div class="mt-2 border rounded-lg overflow-hidden">
                        <img id="modalProof" src="" alt="Bukti Pembayaran" class="w-full">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-5 py-3 border-t flex justify-end">
            <button id="closeModalBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4">
        <div class="p-5 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Form Pembayaran</h3>
                <button id="closePaymentModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <form id="paymentForm" action="{{ route('resident.payment.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-5">
                <div class="space-y-4">
                    @if(isset($activeBill))
                    <input type="hidden" name="monthly_bill_id" value="{{ $activeBill->id }}">
                    @endif

                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Pembayaran (Rp)</label>
                        <input type="number" name="amount" id="amount"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            @if(isset($activeBill)) max="{{ $activeBill->total_amount - $activeBill->paid_amount }}" @endif
                            required>
                        <p class="mt-1 text-sm text-gray-500">
                            @if(isset($activeBill))
                            Maksimal: Rp. {{ number_format($activeBill->total_amount - $activeBill->paid_amount, 0, ',', '.') }}
                            @endif
                        </p>
                    </div>

                    <div>
                        <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Pembayaran</label>
                        <div class="relative border border-gray-300 rounded-md">
                            <input type="file" name="payment_proof" id="payment_proof"
                                class="w-full px-3 py-2 border-none focus:outline-none focus:ring-blue-500" required
                                accept="image/*">
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Format: JPG, PNG, atau JPEG (maks. 5MB)</p>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Tambahkan catatan jika diperlukan"></textarea>
                    </div>
                </div>
            </div>
            <div class="px-5 py-3 border-t flex justify-end space-x-3">
                <button type="button" id="cancelPayment" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm">
                    Batal
                </button>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm">
                    Kirim Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

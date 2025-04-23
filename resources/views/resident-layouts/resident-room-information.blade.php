@extends('layouts.sidebar')

@section('container')
@php
use Illuminate\Support\Str;
@endphp
<div class="bg-white p-6 rounded-lg shadow-md w-[450px] sm:w-[600px] md:w-[800px] lg:w-[1000px]">
    <h1 class="text-2xl font-bold text-blue-700 mb-8 border-b pb-4">Informasi Kamar Saya</h1>

    @if($roomResident)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Detail Kamar -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl overflow-hidden shadow-md border border-blue-200">
                <div class="bg-blue-600 py-3 px-6">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-door-open mr-2"></i>
                        Detail Kamar
                    </h2>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-hashtag text-blue-500 mr-2 w-5 text-center"></i>
                            Nomor Kamar:
                        </span>
                        <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-lg font-semibold">{{ $roomResident->room->room_number }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-user text-blue-500 mr-2 w-5 text-center"></i>
                            Tipe Kamar:
                        </span>
                        <span class="capitalize">{{ $roomResident->room->room_type }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2 w-5 text-center"></i>
                            Posisi Kamar:
                        </span>
                        <span class="capitalize">{{ $roomResident->room->room_position }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-expand-alt text-blue-500 mr-2 w-5 text-center"></i>
                            Ukuran Kamar:
                        </span>
                        <span>{{ $roomResident->room->room_size ?? 'Tidak tersedia' }}</span>
                    </div>
                    <div class="flex items-start border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center mt-1">
                            <i class="fas fa-clipboard-list text-blue-500 mr-2 w-5 text-center"></i>
                            Fasilitas:
                        </span>
                        <span class="ml-auto text-right">
                            @if(is_array($roomResident->room->facilities) && count($roomResident->room->facilities) > 0)
                                <div class="flex flex-wrap justify-end gap-2">
                                @foreach($roomResident->room->facilities as $facility)
                                    <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ $facility }}</span>
                                @endforeach
                                </div>
                            @else
                                <span class="text-gray-500 italic">Tidak tersedia</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Detail Sewa -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl overflow-hidden shadow-md border border-blue-200">
                <div class="bg-blue-600 py-3 px-6">
                    <h2 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-file-contract mr-2"></i>
                        Detail Sewa
                    </h2>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-calendar-alt text-blue-500 mr-2 w-5 text-center"></i>
                            Tanggal Masuk:
                        </span>
                        <span>{{ $roomResident->move_in_date->format('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-check-circle text-blue-500 mr-2 w-5 text-center"></i>
                            Status:
                        </span>
                        <span class="px-3 py-1 rounded-full text-white text-sm font-medium {{ $roomResident->status === 'aktif' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($roomResident->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-money-bill-wave text-blue-500 mr-2 w-5 text-center"></i>
                            Biaya Bulanan:
                        </span>
                        <span class="font-semibold text-green-700">Rp {{ number_format($roomResident->monthly_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-hand-holding-usd text-blue-500 mr-2 w-5 text-center"></i>
                            Deposit:
                        </span>
                        <span class="font-semibold text-green-700">Rp {{ number_format($roomResident->deposit, 0, ',', '.') }}</span>
                    </div>
                    @if($roomResident->move_out_date)
                    <div class="flex justify-between items-center border-b border-blue-200 pb-3">
                        <span class="font-medium text-gray-700 flex items-center">
                            <i class="fas fa-calendar-times text-blue-500 mr-2 w-5 text-center"></i>
                            Tanggal Keluar:
                        </span>
                        <span>{{ $roomResident->move_out_date->format('d F Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Foto Kamar (jika ada) -->
        @if(!empty($roomResident->room->photos))
        <div class="mt-8">
            <h2 class="text-xl font-semibold text-blue-700 mb-4 flex items-center">
                <i class="fas fa-images mr-2"></i>
                Foto Kamar
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($roomResident->room->photos as $index => $photo)
                <div class="relative overflow-hidden rounded-lg shadow-md transition-transform duration-300 hover:scale-105 group">
                    @php
                        $photoUrl = '';
                        if(filter_var($photo, FILTER_VALIDATE_URL)) {
                            $photoUrl = $photo;
                        } elseif(Str::startsWith($photo, ['http://', 'https://'])) {
                            $photoUrl = $photo;
                        } elseif(file_exists(public_path('storage/' . $photo))) {
                            $photoUrl = asset('storage/' . $photo);
                        } elseif(file_exists(public_path($photo))) {
                            $photoUrl = asset($photo);
                        } else {
                            $photoUrl = asset('images/no-image.jpg');
                        }
                    @endphp

                    <!-- Thumbnail yang bisa diklik -->
                    <img
                        src="{{ $photoUrl }}"
                        alt="Foto Kamar"
                        class="w-full h-48 object-cover cursor-pointer transition-opacity duration-300"
                        onclick="openModal('{{ $photoUrl }}', 'Foto Kamar {{ $roomResident->room->room_number }}')"
                    >
                    <!-- Indikator klik (hanya di atas gambar) -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300">
                        <div class="bg-blue-600 text-white rounded-full p-3 opacity-0 group-hover:opacity-100 transform scale-0 group-hover:scale-100 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                            </svg>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Catatan (jika ada) -->
        @if($roomResident->notes)
        <div class="mt-8 bg-yellow-50 p-5 rounded-lg border border-yellow-200 shadow-sm">
            <h2 class="text-xl font-semibold text-yellow-700 mb-3 flex items-center">
                <i class="fas fa-sticky-note mr-2"></i>
                Catatan
            </h2>
            <p class="text-gray-700">{{ $roomResident->notes }}</p>
        </div>
        @endif

        <!-- Riwayat Pembayaran -->
        <div class="mt-8">
            <h2 class="text-xl font-semibold text-blue-700 mb-4 flex items-center">
                <i class="fas fa-history mr-2"></i>
                Riwayat Pembayaran
            </h2>
            @if(count($roomResident->monthlyBills) > 0)
                <div class="overflow-x-auto relative border rounded-lg shadow-md md:rounded-lg">
                    <div class="overflow-x-auto min-w-full w-full">
                        <table class="min-w-full divide-y divide-gray-200 w-full table-auto">
                            <thead class="bg-blue-600 text-white">
                                <tr>
                                    <th class="py-3 px-4 text-left font-semibold whitespace-nowrap">Bulan Tagihan</th>
                                    <th class="py-3 px-4 text-left font-semibold whitespace-nowrap">Jumlah Total</th>
                                    <th class="py-3 px-4 text-left font-semibold whitespace-nowrap">Jumlah Dibayar</th>
                                    <th class="py-3 px-4 text-left font-semibold whitespace-nowrap">Status</th>
                                    <th class="py-3 px-4 text-left font-semibold whitespace-nowrap">Transaksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($roomResident->monthlyBills as $bill)
                                <tr class="border-b hover:bg-gray-50 transition-colors">
                                    <td class="py-3 px-4 whitespace-nowrap">{{ $bill->billing_month->format('F Y') }}</td>
                                    <td class="py-3 px-4 font-medium text-gray-800 whitespace-nowrap">Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 font-medium text-green-700 whitespace-nowrap">Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="px-2 py-1 rounded-full text-xs text-white {{ $bill->status === 'lunas' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if(count($bill->paymentTransactions) > 0)
                                            <button
                                                onclick="openTransactionModal('{{ $bill->id }}')"
                                                class="px-3 py-1 bg-blue-500 text-white text-xs rounded-md hover:bg-blue-600 transition-colors"
                                            >
                                                Lihat Transaksi ({{ count($bill->paymentTransactions) }})
                                            </button>
                                        @else
                                            <span class="text-gray-500 text-sm">Belum ada transaksi</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Transaksi Pembayaran -->
                @foreach($roomResident->monthlyBills as $bill)
                    @if(count($bill->paymentTransactions) > 0)
                    <div id="transactionModal-{{ $bill->id }}" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-75 flex items-center justify-center p-4">
                        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-4xl">
                            <!-- Header modal -->
                            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    Detail Transaksi - {{ $bill->billing_month->format('F Y') }}
                                </h3>
                                <button onclick="closeTransactionModal('{{ $bill->id }}')" class="text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Konten modal -->
                            <div class="p-6">
                                <div class="mb-4 p-4 bg-blue-50 rounded-lg">
                                    <div class="flex justify-between mb-2">
                                        <span class="font-medium">Total Tagihan:</span>
                                        <span class="font-semibold">Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between mb-2">
                                        <span class="font-medium">Total Dibayar:</span>
                                        <span class="font-semibold text-green-600">Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">Status:</span>
                                        <span class="px-2 py-1 rounded-full text-xs text-white {{ $bill->status === 'lunas' ? 'bg-green-500' : 'bg-yellow-500' }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($bill->paymentTransactions as $transaction)
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                                    {{ $transaction->paid_at->format('d M Y H:i') }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $transaction->payment_method ?? 'Manual' }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="px-2 py-1 text-xs rounded-full
                                                        {{ $transaction->status === 'disetujui' ? 'bg-green-100 text-green-800' :
                                                           ($transaction->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                        {{ ucfirst($transaction->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                                    @if($transaction->payment_proof)
                                                        <button
                                                            onclick="openPaymentProofModal('{{ $transaction->payment_proof }}', '{{ $transaction->paid_at->format('d M Y') }}')"
                                                            class="text-blue-500 hover:text-blue-700 underline"
                                                        >
                                                            Lihat Bukti
                                                        </button>
                                                    @else
                                                        <span class="text-gray-400">Tidak ada</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if(!empty($transaction->notes))
                                <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                                    <h4 class="font-medium text-yellow-800 mb-2">Catatan Transaksi:</h4>
                                    <p class="text-gray-700">{{ $transaction->notes }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
                <div class="bg-gray-50 p-5 rounded-lg text-center border border-gray-200 shadow-sm">
                    <p class="text-gray-500">Belum ada riwayat pembayaran</p>
                </div>
            @endif
        </div>
    @else
        <div class="bg-yellow-50 p-5 rounded-lg text-center border border-yellow-200 shadow-sm">
            <i class="fas fa-exclamation-circle text-yellow-500 text-2xl mb-2"></i>
            <p class="text-gray-700">Anda belum memiliki kamar. Silakan hubungi admin untuk informasi lebih lanjut.</p>
        </div>
    @endif
</div>

<!-- Modal Foto Kamar -->
<div id="photoModal" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-75 flex items-center justify-center p-4">
    <div class="relative max-w-4xl w-full">
        <!-- Header modal -->
        <div class="absolute top-0 right-0 p-2 z-50">
            <button onclick="closeModal()" class="bg-white rounded-full p-2 shadow-lg hover:bg-gray-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Konten modal -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-3 text-center border-b">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-800">Foto Kamar</h3>
            </div>
            <div class="flex items-center justify-center p-4">
                <img id="modalImage" src="" alt="Foto Kamar Diperbesar" class="max-w-full max-h-[80vh] object-contain">
            </div>
        </div>
    </div>
</div>

<!-- Modal Bukti Pembayaran -->
<div id="paymentProofModal" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-75 flex items-center justify-center p-4">
    <div class="relative max-w-4xl w-full">
        <!-- Header modal -->
        <div class="absolute top-0 right-0 p-2 z-50">
            <button onclick="closePaymentProofModal()" class="bg-white rounded-full p-2 shadow-lg hover:bg-gray-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Konten modal -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-3 text-center border-b">
                <h3 id="paymentProofTitle" class="text-lg font-semibold text-gray-800">Bukti Pembayaran</h3>
            </div>
            <div class="flex items-center justify-center p-4">
                <img id="paymentProofImage" src="" alt="Bukti Pembayaran" class="max-w-full max-h-[80vh] object-contain">
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/resident-room-information.js') }}"></script>
@endsection

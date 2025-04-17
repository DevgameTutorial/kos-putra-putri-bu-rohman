@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/resident-dashboard.css') }}">

<div class="container mx-auto">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang, {{ Auth::user()->fullname }}</h1>
        <p class="mb-4">Status: Penghuni Kos</p>
    </div>

    <!-- Informasi Kamar yang Ditempati -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Informasi Kamar Anda</h2>
            <i class="fas fa-bed text-blue-500 text-xl"></i>
        </div>
        <div class="border-t pt-4">
            @if(isset($room))
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        <div class="h-48 bg-gray-200 rounded-lg overflow-hidden">
                            @if(isset($room->photos) && !empty($room->photos))
                                <img src="{{ asset($room->photos[0]) }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://source.unsplash.com/random/300x200/?room" alt="Kamar" class="w-full h-full object-cover">
                            @endif
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="flex flex-col h-full justify-between">
                            <div>
                                <h3 class="text-xl font-medium text-gray-800 mb-2">Kamar {{ $room->room_number }} - {{ $room->room_position }}</h3>
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <p class="text-sm text-gray-500">Tipe Kamar</p>
                                        <p class="font-medium">{{ $room->room_type }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Ukuran</p>
                                        <p class="font-medium">{{ $room->room_size ?? 'Tidak tersedia' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Harga Bulanan</p>
                                        <p class="font-medium text-blue-600">Rp. {{ number_format($room->price, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Tanggal Masuk</p>
                                        <p class="font-medium">{{ $room->pivot->start_date ?? date('d-m-Y') }}</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">Fasilitas Kamar</p>
                                    <div class="flex flex-wrap gap-2">
                                        @if(isset($room->facilities) && !empty($room->facilities))
                                            @foreach($room->facilities as $facility)
                                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $facility }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-gray-500 text-sm">Tidak ada informasi fasilitas</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button class="text-blue-500 text-sm hover:underline">
                                    <i class="fas fa-info-circle mr-1"></i> Lihat Detail Kamar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-home text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Anda belum memiliki kamar yang ditempati</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Tagihan Bulanan -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Tagihan Bulan Ini</h2>
            <i class="fas fa-file-invoice-dollar text-blue-500 text-xl"></i>
        </div>
        <div class="border-t pt-4">
            @if(isset($currentBill))
                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="font-medium">Periode: {{ $currentBill->period }}</h3>
                        <span class="text-sm @if($currentBill->status == 'lunas') text-green-600 @else text-red-600 @endif font-medium">
                            {{ ucfirst($currentBill->status) }}
                        </span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                        <div>
                            <p class="text-sm text-gray-500">Biaya Sewa</p>
                            <p class="font-medium">Rp. {{ number_format($currentBill->room_price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Biaya Tambahan</p>
                            <p class="font-medium">Rp. {{ number_format($currentBill->additional_cost, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Tagihan</p>
                            <p class="font-medium text-blue-600">Rp. {{ number_format($currentBill->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Jatuh Tempo: {{ $currentBill->due_date }}</p>
                        </div>
                        @if($currentBill->status !== 'lunas')
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">Bayar Sekarang</button>
                        @endif
                    </div>
                </div>
            @else
                <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-file-invoice text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada tagihan bulan ini</p>
                    </div>
                </div>
            @endif

            <!-- Riwayat Pembayaran -->
            <div class="mt-4">
                <h3 class="font-medium text-gray-800 mb-3">Riwayat Pembayaran</h3>
                @if(isset($paymentHistory) && count($paymentHistory) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bayar</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($paymentHistory as $payment)
                                <tr>
                                    <td class="px-4 py-2 whitespace-nowrap">{{ $payment->period }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap">Rp. {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap">{{ $payment->payment_date }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($payment->status == 'lunas') bg-green-100 text-green-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Belum ada riwayat pembayaran</p>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Notifikasi -->
        <div class="bg-white rounded-lg shadow-md p-6 md:col-span-1">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Notifikasi</h2>
                <i class="fas fa-bell text-blue-500 text-xl"></i>
            </div>
            <div class="border-t pt-4">
                <div class="space-y-4">
                    <div class="flex items-start p-3 bg-blue-50 rounded-lg">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-800">Pembayaran untuk bulan Oktober sudah jatuh tempo</p>
                            <p class="text-xs text-gray-500 mt-1">Baru saja</p>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-tag text-green-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-800">Ada pemeliharaan WiFi pada tanggal 15 Oktober</p>
                            <p class="text-xs text-gray-500 mt-1">1 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Baru -->
        <div class="bg-white rounded-lg shadow-md p-6 md:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Informasi Terbaru</h2>
                <i class="fas fa-newspaper text-blue-500 text-xl"></i>
            </div>
            <div class="border-t pt-4">
                <div class="space-y-4">
                    <div class="flex">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg mr-4 flex-shrink-0 overflow-hidden">
                            <img src="https://source.unsplash.com/random/100x100/?announcement" alt="Info" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Pembaruan Peraturan Kos</h3>
                            <p class="text-sm text-gray-600 mt-1">Ada beberapa pembaruan peraturan kos yang perlu diperhatikan oleh semua penghuni.</p>
                            <a href="#" class="text-blue-500 text-sm mt-1 inline-block">Lihat Detail</a>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg mr-4 flex-shrink-0 overflow-hidden">
                            <img src="https://source.unsplash.com/random/100x100/?wifi" alt="Info" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Peningkatan Kecepatan WiFi</h3>
                            <p class="text-sm text-gray-600 mt-1">Kami telah meningkatkan kecepatan WiFi untuk kenyamanan penghuni.</p>
                            <a href="#" class="text-blue-500 text-sm mt-1 inline-block">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keluhan dan Pemeliharaan -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Keluhan dan Pemeliharaan</h2>
            <a href="#" class="text-blue-500 text-sm">Ajukan Keluhan Baru</a>
        </div>
        <div class="border-t pt-4">
            <div class="space-y-4">
                @if(isset($complaints) && count($complaints) > 0)
                    @foreach($complaints as $complaint)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-medium text-gray-800">{{ $complaint->title }}</h3>
                                <span class="text-xs px-2 py-1 rounded-full
                                    @if($complaint->status == 'open') bg-yellow-100 text-yellow-800
                                    @elseif($complaint->status == 'in_progress') bg-blue-100 text-blue-800
                                    @elseif($complaint->status == 'resolved') bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">{{ $complaint->description }}</p>
                            <div class="flex justify-between items-center text-xs text-gray-500">
                                <span>Dilaporkan: {{ $complaint->created_at }}</span>
                                <a href="#" class="text-blue-500 hover:underline">Lihat Detail</a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <i class="fas fa-tools text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Belum ada keluhan yang diajukan</p>
                            <button class="text-blue-500 font-medium mt-2">Ajukan Keluhan Baru</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/resident-dashboard.js') }}"></script>
@endsection

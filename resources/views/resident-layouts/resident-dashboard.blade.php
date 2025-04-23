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
                                <a href="{{ route('resident.room-information') }}" class="text-blue-500 text-sm hover:underline">
                                    <i class="fas fa-info-circle mr-1"></i> Lihat Detail Kamar
                                </a>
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
                <div class="bg-white border border-blue-100 rounded-lg shadow-sm overflow-hidden">
                    <!-- Header Tagihan -->
                    <div class="flex justify-between items-center bg-gradient-to-r from-blue-50 to-blue-100 p-4 border-b border-blue-100">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt text-blue-500 mr-3 text-xl"></i>
                            <div>
                                <h3 class="font-medium text-gray-800">Periode: {{ $currentBill->period }}</h3>
                                <p class="text-xs text-gray-500">Jatuh Tempo: {{ $currentBill->due_date }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="px-3 py-1.5 rounded-full text-sm font-medium
                                @if($currentBill->status == 'lunas') bg-green-100 text-green-700 border border-green-200
                                @else bg-red-100 text-red-700 border border-red-200 @endif">
                                {{ ucfirst($currentBill->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Detail Tagihan -->
                    <div class="p-4">
                        <!-- Progres Pembayaran -->
                        @if($currentBill->status == 'lunas')
                            <div class="mb-3">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Pembayaran</span>
                                    <span class="text-green-600 font-medium">100% Complete</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                                </div>
                            </div>
                        @else
                            <div class="mb-3">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Pembayaran</span>
                                    <span class="text-{{ $currentBill->percent_paid > 0 ? 'blue' : 'red' }}-600 font-medium">
                                        {{ number_format($currentBill->percent_paid, 0) }}% Dibayar
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-{{ $currentBill->percent_paid > 0 ? 'blue' : 'red' }}-500 h-2 rounded-full transition-all duration-500"
                                        style="width: {{ $currentBill->percent_paid }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Total Tagihan Keseluruhan -->
                        <div class="mb-4 text-center p-2 bg-gray-100 border border-gray-200 rounded-lg">
                            <p class="text-sm text-gray-600">Total Tagihan Keseluruhan</p>
                            <p class="text-lg font-semibold text-gray-800">Rp. {{ number_format($currentBill->total, 0, ',', '.') }}</p>
                        </div>

                        <!-- Rincian Biaya -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-500">Biaya Sewa</p>
                                <p class="font-medium text-gray-800">Rp. {{ number_format($currentBill->room_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-green-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-500">Telah Dibayar</p>
                                <p class="font-medium text-green-700">Rp. {{ number_format($currentBill->paid_amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <p class="text-sm text-gray-500">Sisa Pembayaran</p>
                                <p class="font-medium text-blue-700">Rp. {{ number_format($currentBill->remaining_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex justify-end">
                            @if($currentBill->status !== 'lunas')
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm flex items-center">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    @if($currentBill->paid_amount > 0)
                                        Bayar Sisa
                                    @else
                                        Bayar Sekarang
                                    @endif
                                </button>
                            @else
                                <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm flex items-center" disabled>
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
                        <p class="text-gray-500">Belum ada tagihan bulan ini</p>
                    </div>
                </div>
            @endif

            <!-- Riwayat Pembayaran -->
            <div class="mt-6">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-medium text-gray-800">Riwayat Pembayaran</h3>
                    <a href="{{ route('resident.billing-overview') }}" class="text-blue-500 text-sm hover:underline">Lihat Semua</a>
                </div>
                @if(isset($paymentHistory) && count($paymentHistory) > 0)
                    <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bayar</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($paymentHistory as $payment)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $payment->period }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">Rp. {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $payment->payment_date }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 inline-flex text-xs font-medium rounded-full
                                            @if($payment->status == 'lunas') bg-green-100 text-green-800 border border-green-200
                                            @else bg-yellow-100 text-yellow-800 border border-yellow-200 @endif">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-sm bg-gray-50 p-4 rounded-lg text-center">Belum ada riwayat pembayaran</p>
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

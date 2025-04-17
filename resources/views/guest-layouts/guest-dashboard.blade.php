@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/guest-dashboard.css') }}">

<div class="container mx-auto">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg shadow-md p-6 mb-6 text-white">
        <h1 class="text-2xl font-bold mb-2">Selamat Datang di Kos Putra Putri Bu Rohman</h1>
        <p class="mb-4">Temukan kamar kos impian Anda dengan fasilitas terbaik dan lokasi strategis.</p>
        <a href="#" class="bg-white text-blue-700 hover:bg-blue-100 px-4 py-2 rounded-lg font-medium inline-block">Cari Kamar Sekarang</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Status Pengajuan Kamar -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Status Pengajuan Kamar</h2>
                <i class="fas fa-home text-blue-500 text-xl"></i>
            </div>
            <div class="border-t pt-4">
                @if(isset($application))
                    <div class="bg-white p-4 rounded-lg">
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                <i class="fas fa-building text-blue-500"></i>
                            </div>
                            <div>
                                <h3 class="font-medium">Kamar: {{ $application->room_number }}</h3>
                                <p class="text-sm text-gray-600">Diajukan pada: {{ $application->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center mb-4">
                            <span class="mr-2 text-sm">Status:</span>
                            @if($application->status == 'menunggu')
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">Menunggu Persetujuan</span>
                            @elseif($application->status == 'disetujui')
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Disetujui</span>
                            @elseif($application->status == 'ditolak')
                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">Ditolak</span>
                            @endif
                        </div>

                        @if($application->status == 'menunggu')
                            <p class="text-sm text-gray-600 mb-3">Pengajuan Anda sedang menunggu persetujuan dari admin.</p>
                        @elseif($application->status == 'disetujui')
                            <p class="text-sm text-gray-600 mb-3">Selamat! Pengajuan Anda telah disetujui.</p>
                        @elseif($application->status == 'ditolak')
                            <p class="text-sm text-gray-600 mb-3">Maaf, pengajuan Anda ditolak. {{ $application->admin_notes }}</p>
                        @endif

                        <a href="{{ route('resident.application.index') }}" class="text-blue-500 text-sm hover:underline">
                            <i class="fas fa-arrow-right mr-1"></i> Lihat Detail Pengajuan
                        </a>
                    </div>
                @else
                    <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <i class="fas fa-home text-gray-400 text-4xl mb-3"></i>
                            <p class="text-gray-500">Anda belum memiliki pengajuan kamar</p>
                            <a href="{{ route('resident.application.index') }}" class="text-blue-500 font-medium mt-2 inline-block">Ajukan Kamar</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pembayaran -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Pembayaran Terakhir</h2>
                <i class="fas fa-file-invoice text-blue-500 text-xl"></i>
            </div>
            <div class="border-t pt-4">
                <div class="flex items-center justify-center h-40 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-receipt text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">Belum ada riwayat pembayaran</p>
                    </div>
                </div>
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
                            <p class="text-sm text-gray-800">Selamat datang di Kos Putra Putri Bu Rohman</p>
                            <p class="text-xs text-gray-500 mt-1">Baru saja</p>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-tag text-green-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-800">Promo bulan ini: Diskon 10% untuk booking 3 bulan</p>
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
                            <img src="https://source.unsplash.com/random/100x100/?room" alt="Info" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Kamar Baru Tersedia</h3>
                            <p class="text-sm text-gray-600 mt-1">Kamar tipe premium dengan fasilitas lengkap baru saja ditambahkan.</p>
                            <a href="#" class="text-blue-500 text-sm mt-1 inline-block">Lihat Detail</a>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg mr-4 flex-shrink-0 overflow-hidden">
                            <img src="https://source.unsplash.com/random/100x100/?house" alt="Info" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Pembaruan Fasilitas</h3>
                            <p class="text-sm text-gray-600 mt-1">Kami telah meningkatkan WiFi dan menambahkan area belajar baru.</p>
                            <a href="#" class="text-blue-500 text-sm mt-1 inline-block">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekomendasi Kamar -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Rekomendasi Kamar</h2>
            <a href="{{ route('anyone.room-listing') }}" class="text-blue-500 text-sm">Lihat Semua</a>
        </div>
        <div class="border-t pt-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @if(isset($availableRooms) && $availableRooms->count() > 0)
                    @foreach($availableRooms as $room)
                        <!-- Kamar -->
                        <div class="bg-white border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition room-card card-animate">
                            <div class="h-40 bg-gray-200 relative">
                                @if($room->photos && !empty($room->photos))
                                    @php
                                        $firstPhoto = $room->photos[0] ?? null;
                                    @endphp
                                    @if($firstPhoto)
                                        <img src="{{ asset($firstPhoto) }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://source.unsplash.com/random/300x200/?room" alt="Kamar" class="w-full h-full object-cover">
                                    @endif
                                @else
                                    <img src="https://source.unsplash.com/random/300x200/?room" alt="Kamar" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute top-2 right-2 bg-blue-500 text-white px-2 py-1 rounded text-xs">{{ ucfirst($room->status) }}</div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-medium text-gray-800">Kamar {{ $room->room_number }} - {{ $room->room_position }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $room->room_type }} {{ $room->room_size ? '(' . $room->room_size . ')' : '' }}</p>
                                <p class="text-blue-600 font-bold mt-2">Rp. {{ number_format($room->price, 0, ',', '.') }} / bulan</p>
                                <a href="{{ route('anyone.room-detail', $room->id) }}" class="w-full mt-3 bg-blue-500 hover:bg-blue-600 text-white rounded py-1 text-sm block text-center">Lihat Detail</a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full p-4 text-center">
                        <p class="text-gray-500">Tidak ada kamar tersedia saat ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Panduan Pemesanan -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Panduan Pemesanan</h2>
        </div>
        <div class="border-t pt-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div class="p-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-search text-blue-500 text-xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-800 mb-2">1. Cari Kamar</h3>
                    <p class="text-sm text-gray-600">Pilih kamar yang sesuai dengan kebutuhan dan budget Anda</p>
                </div>
                <div class="p-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bookmark text-blue-500 text-xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-800 mb-2">2. Booking Kamar</h3>
                    <p class="text-sm text-gray-600">Isi formulir dan konfirmasi booking kamar yang Anda inginkan</p>
                </div>
                <div class="p-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-credit-card text-blue-500 text-xl"></i>
                    </div>
                    <h3 class="font-medium text-gray-800 mb-2">3. Bayar Deposit</h3>
                    <p class="text-sm text-gray-600">Lakukan pembayaran deposit untuk mengamankan kamar Anda</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

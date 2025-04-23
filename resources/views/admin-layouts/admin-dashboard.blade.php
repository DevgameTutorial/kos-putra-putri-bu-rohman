@extends('layouts.sidebar')

@section('container')
    <!-- Tambahkan CSS untuk admin dashboard -->
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">

    <div class="container mx-auto">
        <!-- Judul Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600">Selamat datang di panel kontrol admin Kos Putra Putri Bu Rohman</p>
        </div>

        <!-- Header Ringkasan Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <!-- Total Kamar -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-home text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Total Kamar</p>
                        <h3 class="font-bold text-2xl">{{ $totalKamar ?? '0' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Kamar Terisi -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-door-closed text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Kamar Terisi</p>
                        <h3 class="font-bold text-2xl">{{ $kamarTerisi ?? '0' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Kamar Kosong -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-door-open text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Kamar Kosong</p>
                        <h3 class="font-bold text-2xl">{{ $kamarKosong ?? '0' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Penghuni Aktif -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Penghuni Aktif</p>
                        <h3 class="font-bold text-2xl">{{ $penghuniAktif ?? '0' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Tagihan Belum Lunas -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-money-bill-wave text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Tagihan Belum Lunas</p>
                        <h3 class="font-bold text-2xl">{{ $tagihanBelumLunas ?? '0' }}</h3>
                    </div>
                </div>
            </div>

            <!-- Booking Menunggu -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Booking Menunggu</p>
                        <h3 class="font-bold text-2xl">{{ $bookingMenunggu ?? '0' }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Widget Modular -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Percakapan Pengguna -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Percakapan Pengguna</h2>
                    <a href="#" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
                </div>

                @if(isset($percakapanTerbaru) && count($percakapanTerbaru) > 0)
                    <div class="overflow-x-auto">
                        <div class="space-y-4">
                            @foreach($percakapanTerbaru as $pesan)
                            <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-500"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-medium text-gray-900">{{ $pesan->pengirim }}</h3>
                                        <p class="text-xs text-gray-500">{{ $pesan->waktu }}</p>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ $pesan->isi_pesan }}</p>
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($pesan->status == 'Belum Dibaca') bg-blue-100 text-blue-800
                                            @elseif($pesan->status == 'Dibaca') bg-gray-100 text-gray-800
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ $pesan->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada percakapan</p>
                @endif
            </div>

            <!-- Transaksi Pembayaran Terakhir -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Pembayaran Terakhir</h2>
                    <a href="{{ route('admin.billing.control') }}" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
                </div>

                @if(isset($pembayaranTerakhir) && count($pembayaranTerakhir) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Nama</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Kamar</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Tanggal</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Jumlah</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Status</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayaranTerakhir as $pembayaran)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $pembayaran->nama ?: 'Tidak diketahui' }}</td>
                                    <td class="px-4 py-3">{{ $pembayaran->kamar ?: '-' }}</td>
                                    <td class="px-4 py-3">{{ $pembayaran->tanggal }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($pembayaran->status == 'Menunggu') status-menunggu
                                            @elseif($pembayaran->status == 'Disetujui' || $pembayaran->status == 'Berhasil') status-berhasil
                                            @elseif($pembayaran->status == 'Ditolak') status-gagal
                                            @else status-menunggu @endif">
                                            {{ $pembayaran->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($pembayaran->resident_id)
                                            <a href="{{ route('admin.billing.manage', $pembayaran->resident_id) }}"
                                               class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-eye mr-1"></i> Lihat Detail
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                <i class="fas fa-eye mr-1"></i> Tidak tersedia
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada pembayaran tercatat</p>
                @endif
            </div>

            <!-- Keluhan Terbaru -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Keluhan Terbaru</h2>
                    <a href="#" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
                </div>

                @if(isset($keluhanTerbaru) && count($keluhanTerbaru) > 0)
                    <div class="space-y-3">
                        @foreach($keluhanTerbaru as $keluhan)
                        <div class="p-3 border border-gray-200 rounded-lg">
                            <div class="flex justify-between">
                                <p class="font-semibold">{{ $keluhan->nama }} (Kamar {{ $keluhan->kamar }})</p>
                                <span class="text-xs text-gray-500">{{ $keluhan->tanggal }}</span>
                            </div>
                            <p class="text-gray-700 mt-1">{{ $keluhan->deskripsi }}</p>
                            <div class="mt-2">
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if($keluhan->status == 'Baru') status-baru
                                    @elseif($keluhan->status == 'Diproses') status-menunggu
                                    @else status-selesai @endif">
                                    {{ $keluhan->status }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada keluhan terbaru</p>
                @endif
            </div>

            <!-- Notifikasi Belum Terbaca -->
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Notifikasi Belum Terbaca</h2>
                    <a href="#" class="text-blue-600 text-sm hover:underline">Tandai Semua Terbaca</a>
                </div>

                @if(isset($notifikasiBelumTerbaca) && count($notifikasiBelumTerbaca) > 0)
                    <div class="space-y-3">
                        @foreach($notifikasiBelumTerbaca as $notifikasi)
                        <div class="p-3 border-l-4
                            @if($notifikasi->tipe == 'booking') notif-booking
                            @elseif($notifikasi->tipe == 'pembayaran') notif-pembayaran
                            @elseif($notifikasi->tipe == 'keluhan') notif-keluhan
                            @else notif-umum @endif
                            rounded-r-lg">
                            <div class="flex justify-between">
                                <p class="font-semibold">{{ $notifikasi->judul }}</p>
                                <span class="text-xs text-gray-500">{{ $notifikasi->waktu }}</span>
                            </div>
                            <p class="text-gray-700 mt-1">{{ $notifikasi->pesan }}</p>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada notifikasi belum terbaca</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tambahkan JavaScript untuk admin dashboard -->
    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endsection

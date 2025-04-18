@extends('layouts.sidebar')

@section('container')
<div class="container mx-auto px-4 py-6">
    <!-- Tombol Kembali -->
    <div class="mb-4 flex justify-end">
        <button onclick="window.history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </button>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Bagian Foto dan Galeri -->
        <div class="w-full lg:w-7/12">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Tampilan Foto Utama -->
                <div id="mainPhotoContainer" class="relative h-96 bg-gray-900">
                    @if(!empty($room->photos) && count($room->photos) > 0)
                        <img id="mainPhoto" src="{{ asset($room->photos[0]) }}" alt="Foto Kamar {{ $room->room_number }}" class="w-full h-full object-contain">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <div class="text-center">
                                <i class="fas fa-home text-5xl mb-3"></i>
                                <p>Tidak ada foto tersedia</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Galeri -->
                @if(!empty($room->photos) && count($room->photos) > 0)
                    <div class="p-4 bg-gray-900">
                        <div class="flex space-x-2 overflow-x-auto pb-2">
                            @foreach($room->photos as $index => $photo)
                                <div class="thumbnail-item cursor-pointer min-w-24 h-20 rounded-md overflow-hidden border-2 {{ $index === 0 ? 'border-blue-500' : 'border-transparent' }}" data-index="{{ $index }}" data-photo="{{ asset($photo) }}">
                                    <img src="{{ asset($photo) }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Bagian Informasi Kamar -->
        <div class="w-full lg:w-5/12">
            <div class="bg-white rounded-lg shadow-md p-6 mb-3">
                <!-- Header dengan Nomor Kamar dan Status -->
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-bold text-gray-800">Kamar {{ $room->room_number }}</h1>
                    <div>
                        @if($room->status == 'tersedia')
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">Tersedia</span>
                        @elseif($room->status == 'terisi')
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terisi</span>
                        @elseif($room->status == 'perbaikan')
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Perbaikan</span>
                        @else
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ $room->status }}</span>
                        @endif
                    </div>
                </div>

                <!-- Harga dan Biaya -->
                <div class="mb-6">
                    <div class="text-3xl font-bold text-gray-800 mb-1">
                        Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-gray-500 text-sm font-normal">/bulan</span>
                    </div>
                    @if($room->deposit > 0)
                        <p class="text-gray-600">Deposit: Rp {{ number_format($room->deposit, 0, ',', '.') }}</p>
                    @endif
                </div>

                <!-- Informasi Dasar -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi Kamar</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <i class="fas fa-venus-mars text-blue-500 mr-2"></i>
                            <span class="text-gray-700">{{ ucfirst($room->room_type) }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                            <span class="text-gray-700">{{ ucfirst($room->room_position) }}</span>
                        </div>
                        @if($room->room_size)
                            <div class="flex items-center">
                                <i class="fas fa-expand-arrows-alt text-blue-500 mr-2"></i>
                                <span class="text-gray-700">{{ $room->room_size }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Fasilitas -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Fasilitas</h2>
                    @if(is_array($room->facilities) && count($room->facilities) > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($room->facilities as $facility)
                                <span class="bg-gray-100 text-gray-800 text-sm px-3 py-1 rounded-full">{{ $facility }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Tidak ada informasi fasilitas</p>
                    @endif
                </div>

                <!-- Deskripsi -->
                @if($room->description)
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h2>
                        <div class="text-gray-700 prose">
                            {{ $room->description }}
                        </div>
                    </div>
                @endif

                <!-- Catatan Tambahan -->
                @if($room->notes)
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">Catatan</h2>
                        <div class="text-gray-700 prose">
                            {{ $room->notes }}
                        </div>
                    </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="mt-8">
                    @if($room->status == 'tersedia')
                        <a href="https://wa.me/6289614774521?text=Halo%2C%20saya%20tertarik%20dengan%20Kamar%20{{ $room->room_number }}%20yang%20ada%20di%20website%20kos%20putra%20putri%20bu%20rohman.%20Apakah%20status%20kamar%20masih%20tersedia%3F" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg flex items-center justify-center font-medium">
                            <i class="fab fa-whatsapp mr-2 text-xl"></i>
                            Tanya Ketersediaan via WhatsApp
                        </a>
                    @elseif($room->status == 'terisi')
                        <div class="w-full bg-gray-500 text-white py-3 px-4 rounded-lg flex items-center justify-center font-medium cursor-not-allowed">
                            <i class="fas fa-ban mr-2 text-xl"></i>
                            Kamar Ini Sudah Terisi
                        </div>
                    @elseif($room->status == 'perbaikan')
                        <div class="w-full bg-yellow-500 text-white py-3 px-4 rounded-lg flex items-center justify-center font-medium cursor-not-allowed">
                            <i class="fas fa-tools mr-2 text-xl"></i>
                            Kamar Sedang Dalam Perbaikan
                        </div>
                    @else
                        <a href="https://wa.me/6289614774521?text=Halo%2C%20saya%20tertarik%20dengan%20Kamar%20{{ $room->room_number }}%20yang%20ada%20di%20website%20kos%20putra%20putri%20bu%20rohman.%20Apakah%20status%20kamar%20ini%20tersedia%3F" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg flex items-center justify-center font-medium">
                            <i class="fab fa-whatsapp mr-2 text-xl"></i>
                            Tanya Ketersediaan via WhatsApp
                        </a>
                    @endif
                </div>
            </div>

            <!-- Informasi Penghuni (hanya untuk admin dan superadmin) -->
            @if(Auth::check() && (Auth::user()->grant_access == 'admin' || Auth::user()->grant_access == 'superadmin') && $room->status == 'terisi' && isset($activeResident) && $activeResident)
            <div class="mb-6 bg-white p-4 rounded-lg border border-blue-100 resident-info-section">
                <h2 class="text-lg font-semibold text-blue-800 mb-3 flex items-center">
                    <i class="fas fa-user-check mr-2"></i> Informasi Penghuni
                </h2>
                <div class="space-y-3">
                    <div class="flex items-center p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-user text-blue-500 mr-2 w-5"></i>
                        <span class="text-gray-800 font-medium">{{ $activeResident->user->fullname }}</span>
                    </div>
                    <div class="flex items-center p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-phone text-blue-500 mr-2 w-5"></i>
                        <a href="tel:{{ $activeResident->user->phone_number }}" class="text-blue-600 hover:underline">{{ $activeResident->user->phone_number }}</a>
                    </div>
                    <div class="flex items-center p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-calendar-alt text-blue-500 mr-2 w-5"></i>
                        <span class="text-gray-800">Mulai tinggal: {{ \Carbon\Carbon::parse($activeResident->move_in_date)->format('d F Y') }}</span>
                    </div>
                    <div class="flex items-center p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-money-bill-wave text-blue-500 mr-2 w-5"></i>
                        <span class="text-gray-800">Biaya bulanan: <span class="font-medium">Rp {{ number_format($activeResident->monthly_price, 0, ',', '.') }}</span></span>
                    </div>
                    @if($activeResident->deposit > 0)
                    <div class="flex items-center p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-piggy-bank text-blue-500 mr-2 w-5"></i>
                        <span class="text-gray-800">Deposit: <span class="font-medium">Rp {{ number_format($activeResident->deposit, 0, ',', '.') }}</span></span>
                    </div>
                    @endif
                    @if($activeResident->notes)
                    <div class="flex items-start p-2 hover:bg-blue-100 rounded-md transition-colors">
                        <i class="fas fa-sticky-note text-blue-500 mr-2 w-5 mt-1"></i>
                        <span class="text-gray-800">{{ $activeResident->notes }}</span>
                    </div>
                    @endif
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.user.profile', ['userId' => $activeResident->user->id]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg resident-profile-button">
                        <i class="fas fa-id-card mr-2"></i> Lihat Profil Lengkap
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $activeResident->user->phone_number) }}" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg ml-2 resident-profile-button">
                        <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- JS untuk Galeri Foto -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dapatkan elemen-elemen yang dibutuhkan
        const thumbnails = document.querySelectorAll('.thumbnail-item');
        const mainPhoto = document.getElementById('mainPhoto');

        // Tambahkan event listener untuk setiap thumbnail
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                // Dapatkan URL foto dari data attribute
                const photoUrl = this.getAttribute('data-photo');

                // Perbarui foto utama
                mainPhoto.src = photoUrl;

                // Perbarui border pada thumbnail yang aktif
                thumbnails.forEach(item => {
                    item.classList.remove('border-blue-500');
                    item.classList.add('border-transparent');
                });
                this.classList.remove('border-transparent');
                this.classList.add('border-blue-500');
            });
        });
    });
</script>

<!-- CSS untuk halaman detail kamar -->
<link rel="stylesheet" href="{{ asset('css/room-detail.css') }}">
@endsection

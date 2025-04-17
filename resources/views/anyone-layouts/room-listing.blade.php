@extends('layouts.sidebar')

@section('container')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Kamar Tersedia</h1>
        </div>

        <!-- Filter dan Pencarian -->
        <div class="bg-white p-4 rounded-lg shadow-md mb-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" id="search" placeholder="Cari kamar..." class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex-1 md:flex-initial">
                    <select id="filterStatus" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                        <option value="perbaikan">Perbaikan</option>
                    </select>
                </div>
                <div class="flex-1 md:flex-initial">
                    <select id="filterType" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all">Semua Tipe</option>
                        <option value="putra">Putra</option>
                        <option value="putri">Putri</option>
                        <option value="putra atau putri">Putra Atau Putri</option>
                    </select>
                </div>
                <div class="flex-1 md:flex-initial">
                    <select id="filterPrice" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all">Semua Harga</option>
                        <option value="low">< Rp 500.000</option>
                        <option value="medium">Rp 500.000 - Rp 1.000.000</option>
                        <option value="high">> Rp 1.000.000</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Daftar Kamar - Grid Card Layout -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <div id="roomGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @forelse($rooms as $room)
                    <div class="room-card bg-gray-900 border border-gray-800 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300">
                        <!-- Header Card dengan Status -->
                        <div class="relative">
                            <div class="h-40 bg-gray-800 flex items-center justify-center">
                                @if(!empty($room->photos) && count($room->photos) > 0)
                                    <img src="{{ asset($room->photos[0]) }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-gray-400 flex flex-col items-center">
                                        <i class="fas fa-home text-4xl mb-2"></i>
                                        <span>Tidak ada foto</span>
                                    </div>
                                @endif
                            </div>
                            <div class="absolute top-2 right-2">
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

                        <!-- Informasi Kamar -->
                        <div class="p-4 flex flex-col flex-grow">
                            <!-- Nomor dan Tipe Kamar -->
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-xl font-bold text-white">Kamar {{ $room->room_number }}</h3>
                                <span class="text-sm font-medium text-gray-300">{{ ucfirst($room->room_type) }}</span>
                            </div>

                            <!-- Detail Kamar -->
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-map-marker-alt text-blue-400 w-5"></i>
                                    <span>{{ ucfirst($room->room_position) }}</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-expand-arrows-alt text-blue-400 w-5"></i>
                                    <span>{{ $room->room_size ?? 'Tidak ada info ukuran' }}</span>
                                </div>

                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-tag text-blue-400 w-5"></i>
                                    <span class="font-semibold text-white">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Fasilitas -->
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 uppercase mb-2">FASILITAS:</p>
                                <div class="flex flex-wrap gap-1">
                                    @if(is_array($room->facilities) && count($room->facilities) > 0)
                                        @foreach($room->facilities as $facility)
                                            <span class="inline-block bg-gray-800 text-blue-400 text-xs px-2 py-1 rounded mb-1">{{ $facility }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-gray-500 text-sm">Tidak ada fasilitas</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Spacer untuk mendorong tombol aksi ke bawah -->
                            <div class="flex-grow"></div>

                            <!-- Tombol Aksi -->
                            <div class="mt-3 pt-3 border-t border-gray-700 flex">
                                <a href="{{ route('anyone.room-detail', ['id' => $room->id]) }}" class="w-full flex justify-center items-center py-2 rounded text-blue-400 hover:text-blue-300 room-action-btn bg-gray-800 hover:bg-gray-700">
                                    <i class="fas fa-info-circle mr-2"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <i class="fas fa-info-circle text-gray-400 text-4xl mb-2"></i>
                        <p>Tidak ada data kamar yang tersedia</p>
                    </div>
                @endforelse
            </div>

            <!-- Pesan tidak ada data untuk hasil filter -->
            <div id="noDataMessage" class="hidden text-center py-8 text-gray-500">
                <i class="fas fa-search text-gray-400 text-4xl mb-2"></i>
                <p>Tidak ada kamar yang sesuai dengan filter</p>
            </div>

            <!-- Pagination -->
            <div class="mt-6 px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">{{ $rooms->count() ? 1 : 0 }}</span> sampai <span class="font-medium">{{ $rooms->count() }}</span> dari <span class="font-medium">{{ $rooms->count() }}</span> kamar
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Link ke CSS dan JS -->
    <link rel="stylesheet" href="{{ asset('css/room-listing.css') }}">
    <script src="{{ asset('js/room-listing.js') }}" defer></script>
@endsection

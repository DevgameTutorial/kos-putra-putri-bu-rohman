@extends('layouts.sidebar')

@section('container')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Kamar</h1>
            <a href="{{ route('admin.manage-room') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Kamar
            </a>
        </div>

        <!-- Flash Messages untuk notifikasi -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" id="flash-success">
                <p class="font-bold">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" id="flash-error">
                <p class="font-bold">Error</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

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
                            <div class="mt-3 pt-3 border-t border-gray-700 flex gap-2">
                                <a href="{{ route('anyone.room-detail', ['id' => $room->id]) }}" class="flex-1 flex justify-center items-center py-2 px-1 rounded text-green-400 hover:text-green-300 room-action-btn">
                                    <i class="fas fa-eye mr-1"></i> Lihat
                                </a>
                                <a href="{{ route('admin.edit-room', ['id' => $room->id]) }}" class="flex-1 flex justify-center items-center py-2 px-1 rounded text-blue-400 hover:text-blue-300 room-action-btn">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <button class="flex-1 flex justify-center items-center py-2 px-1 rounded text-red-400 hover:text-red-300 room-action-btn delete-room" data-id="{{ $room->id }}">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>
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

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-md mx-auto">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Konfirmasi Hapus</h3>
            <p class="mb-6 text-gray-700">Apakah Anda yakin ingin menghapus kamar ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end space-x-3">
                <button id="cancelDelete" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">Batal</button>
                <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Hapus</button>
            </div>
        </div>
    </div>

    <!-- CSRF Token untuk Ajax Request -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Link ke CSS dan JS -->
    <link rel="stylesheet" href="{{ asset('css/room-management.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/room-management.js') }}" defer></script>

    <!-- Script untuk menampilkan notifikasi dari parameter URL -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk mendapatkan parameter dari URL
            function getUrlParameter(name) {
                name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
                var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
                var results = regex.exec(location.search);
                return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
            }

            // Cek apakah ada parameter status=success
            const status = getUrlParameter('status');
            let message = getUrlParameter('message');

            // Pastikan semua karakter khusus terdecode dengan benar
            if (message) {
                // Decode tambahan jika masih ada karakter URL encoded
                message = message.replace(/\+/g, ' ');
                // Decode spasi yang mungkin masih dalam bentuk %20
                message = message.replace(/%20/g, ' ');
                message = message.replace(/%21/g, '!');
                message = message.replace(/%3F/g, '?');
                message = message.replace(/%2C/g, ',');
                message = message.replace(/%2F/g, '/');
            }

            console.log('URL Status:', status);
            console.log('URL Message:', message);

            if (status === 'success' && message) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: message,
                    confirmButtonText: 'OK',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (window.history && window.history.pushState) {
                        const newUrl = window.location.protocol + "//" + window.location.host +
                                    window.location.pathname;
                        window.history.pushState({path: newUrl}, '', newUrl);
                    }
                });

                event.preventDefault();
                return false;
            }

            // Cek juga flash message dari session
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonText: 'OK'
            });
            @endif

            @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                confirmButtonText: 'OK'
            });
            @endif
        });
    </script>
@endsection

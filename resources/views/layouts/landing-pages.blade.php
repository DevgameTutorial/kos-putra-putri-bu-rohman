@php
    use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'public/css/**', 'public/js/**'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Putra Putri Bu Rohman</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/landing-pages.css') }}">
    <!-- Footer CSS -->
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">
    <!-- Header/Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <h1 class="text-2xl font-bold text-blue-700">Kos Putra Putri Bu Rohman</h1>
            </div>
            <nav class="hidden md:flex items-center space-x-8">
                <a href="#beranda" class="text-blue-700 hover:text-blue-900">Beranda</a>
                <a href="#fasilitas" class="text-blue-700 hover:text-blue-900">Fasilitas</a>
                <a href="#kamar" class="text-blue-700 hover:text-blue-900">Ketersediaan Kamar</a>
                <a href="#testimoni" class="text-blue-700 hover:text-blue-900">Testimoni</a>
                <a href="#hubungi" class="text-blue-700 hover:text-blue-900">Hubungi Kami</a>

                <!-- Tombol Login dengan Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                        <span>Akun</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute right-0 mt-2 py-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-800 hover:bg-blue-50 transition duration-150">Masuk</a>
                        <a href="{{ route('register') }}" class="block px-4 py-2 text-gray-800 hover:bg-blue-50 transition duration-150">Daftar</a>
                    </div>
                </div>
            </nav>
            <button class="md:hidden text-blue-700" id="mobileMenuButton">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden px-4 py-2 bg-white shadow-md" id="mobileMenu">
            <nav class="flex flex-col space-y-3">
                <a href="#beranda" class="text-blue-700 hover:text-blue-900">Beranda</a>
                <a href="#fasilitas" class="text-blue-700 hover:text-blue-900">Fasilitas</a>
                <a href="#kamar" class="text-blue-700 hover:text-blue-900">Ketersediaan Kamar</a>
                <a href="#testimoni" class="text-blue-700 hover:text-blue-900">Testimoni</a>
                <a href="#hubungi" class="text-blue-700 hover:text-blue-900">Hubungi Kami</a>
                <div class="border-t border-gray-200 pt-3">
                    <a href="{{ route('login') }}" class="block py-2 text-blue-700 hover:text-blue-900">Masuk</a>
                    <a href="{{ route('register') }}" class="block py-2 text-blue-700 hover:text-blue-900">Daftar</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="relative bg-blue-700 text-white">
        <div class="container mx-auto px-4 py-20 md:py-32">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Kos Nyaman dan Strategis di Bogor</h1>
                <p class="text-xl mb-8">Kos Putra Putri Bu Rohman menyediakan tempat tinggal yang nyaman dengan fasilitas lengkap untuk mahasiswa dan pekerja.</p>
                <p class="text-lg mb-6">Lokasi: Perumahan Griya Bukit Jaya Blok K2 Nomor 1, Bojong Nangka, Gunung Putri, Bogor, Jawa Barat</p>
                <a href="#hubungi" class="inline-block bg-white text-blue-700 font-medium py-3 px-6 rounded-lg shadow-md hover:bg-gray-100 transition duration-300">Hubungi Sekarang</a>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-white" style="clip-path: polygon(0 100%, 100% 100%, 100% 0);"></div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-16">Fasilitas Lengkap</h2>

            <div class="mb-16">
                <h3 class="text-2xl font-semibold mb-8 text-center">Fasilitas Kamar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6.878V6a2.25 2.25 0 012.25-2.25h7.5A2.25 2.25 0 0118 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 004.5 9v.878m13.5-3A2.25 2.25 0 0119.5 9v.878m0 0a2.246 2.246 0 00-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0121 12v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6c0-.98.626-1.813 1.5-2.122" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Kasur</h4>
                        <p class="text-gray-600">Kasur nyaman untuk istirahat yang berkualitas</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3a48.394 48.394 0 00-7.255.512C3.16 3.746 2.038 5.139 2.038 6.741" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Lemari Pakaian</h4>
                        <p class="text-gray-600">Lemari pakaian untuk menyimpan barang-barang pribadi</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75A.75.75 0 1112.75 12a.75.75 0 01-.75.75zm0 0v-3M15 12.75a.75.75 0 11-.75-.75.75.75 0 01.75.75zm0 0v-3M9 12.75a.75.75 0 11-.75-.75.75.75 0 01.75.75zm0 0v-3" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Meja</h4>
                        <p class="text-gray-600">Meja belajar atau kerja yang nyaman</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Kipas Angin</h4>
                        <p class="text-gray-600">Kipas angin untuk menjaga sirkulasi udara kamar</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-2xl font-semibold mb-8 text-center">Fasilitas Umum</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Wi-Fi</h4>
                        <p class="text-gray-600">Koneksi internet cepat dan stabil</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Ruang Santai/Teras</h4>
                        <p class="text-gray-600">Area bersantai yang nyaman untuk berkumpul</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Kompor & Alat Masak</h4>
                        <p class="text-gray-600">Fasilitas memasak lengkap untuk kebutuhan sehari-hari</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                        <div class="text-blue-700 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-medium mb-2">Dispenser Air</h4>
                        <p class="text-gray-600">Dispenser air untuk kebutuhan air minum</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ketersediaan Kamar Section -->
    <section id="kamar" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4">Ketersediaan Kamar</h2>
            <p class="text-center text-xl mb-4">Harga sewa mulai dari Rp 750.000/bulan</p>

            @php
                $availableRooms = $rooms->where('status', 'tersedia')->count();
            @endphp

            <div class="flex justify-center mb-12">
                <div class="inline-flex items-center bg-blue-100 text-blue-800 rounded-full px-4 py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="font-medium">Tersedia {{ $availableRooms }} kamar</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($rooms as $room)
                <!-- Kamar {{ $room->room_number }} -->
                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition duration-300 flex flex-col h-full">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="mb-auto">
                            <h3 class="text-xl font-semibold mb-2">Kamar {{ $room->room_number }}</h3>
                            <p class="text-gray-700 mb-4">{{ ucwords($room->room_position) }}</p>
                            <div class="flex justify-between items-center mb-4">
                                @if($room->status == 'tersedia')
                                <span class="bg-green-100 text-green-800 font-medium py-1 px-3 rounded-full text-sm">Tersedia</span>
                                @else
                                <span class="bg-red-100 text-red-800 font-medium py-1 px-3 rounded-full text-sm">Terisi</span>
                                @endif
                                <span class="text-blue-700 font-semibold">Rp {{ number_format($room->price, 0, ',', '.') }}/bulan</span>
                            </div>

                            @if(!empty($room->facilities))
                            <div class="border-t pt-3 mt-2">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Fasilitas Kamar:</h4>
                                <div class="flex flex-wrap gap-1">
                                    @foreach(is_array($room->facilities) ? $room->facilities : json_decode($room->facilities, true) ?? [] as $facility)
                                    <span class="inline-block bg-blue-50 text-blue-600 text-xs px-2 py-1 rounded mb-1">{{ $facility }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            @if($room->description)
                            <div class="text-gray-600 text-sm mt-3">
                                {{ Str::limit($room->description, 100) }}
                            </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-3 border-t">
                            <a href="{{ route('anyone.room-detail', $room->id) }}" class="block text-center w-full bg-blue-100 hover:bg-blue-200 text-blue-700 py-1.5 px-4 rounded text-sm transition duration-300">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8">
                    <p class="text-gray-500">Tidak ada data kamar tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimoni" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-16">Apa Kata Penghuni Kos</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimoni 1 -->
                <div class="bg-gray-50 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-xl mr-4">A</div>
                        <div>
                            <h4 class="font-semibold">Ahmad</h4>
                            <p class="text-gray-600 text-sm">Mahasiswa</p>
                        </div>
                    </div>
                    <div class="mb-4 text-yellow-400">
                        ★★★★★
                    </div>
                    <p class="text-gray-700">"Kos yang sangat nyaman dan bersih. Fasilitas lengkap dan pemilik kos sangat ramah. Lokasi strategis dekat dengan kampus."</p>
                </div>

                <!-- Testimoni 2 -->
                <div class="bg-gray-50 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-xl mr-4">B</div>
                        <div>
                            <h4 class="font-semibold">Budi</h4>
                            <p class="text-gray-600 text-sm">Karyawan</p>
                        </div>
                    </div>
                    <div class="mb-4 text-yellow-400">
                        ★★★★☆
                    </div>
                    <p class="text-gray-700">"Saya sudah tinggal di sini selama 2 tahun dan sangat puas. Lingkungan tenang dan nyaman untuk istirahat setelah bekerja."</p>
                </div>

                <!-- Testimoni 3 -->
                <div class="bg-gray-50 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-xl mr-4">C</div>
                        <div>
                            <h4 class="font-semibold">Cindy</h4>
                            <p class="text-gray-600 text-sm">Mahasiswa</p>
                        </div>
                    </div>
                    <div class="mb-4 text-yellow-400">
                        ★★★★★
                    </div>
                    <p class="text-gray-700">"Wi-Fi cepat dan stabil, cocok untuk kuliah online. Kamar bersih dan nyaman. Bu Rohman sangat perhatian dengan penghuni kos."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="hubungi" class="py-20 bg-blue-700 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-16">Hubungi Kami</h2>

            <div class="max-w-3xl mx-auto">
                <div class="bg-white text-gray-800 rounded-lg p-8 shadow-lg">
                    <div class="mb-8">
                        <h3 class="text-2xl font-semibold mb-4">Informasi Kontak</h3>
                        <p class="flex items-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-700 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            Perumahan Griya Bukit Jaya Blok K2 Nomor 1, Bojong Nangka, Gunung Putri, Bogor, Jawa Barat
                        </p>
                        <p class="flex items-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-700 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            +62 812 3456 7890
                        </p>
                        <p class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-700 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            info@kospueraputrburohman.com
                        </p>
                    </div>

                    <form id="contactForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="name" class="block text-gray-700 mb-2">Nama</label>
                                <input type="text" id="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="phone" class="block text-gray-700 mb-2">No. Telepon</label>
                                <input type="tel" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="block text-gray-700 mb-2">Pesan</label>
                            <textarea id="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-700 text-white font-medium py-3 px-6 rounded-lg hover:bg-blue-800 transition duration-300">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.footer')

    <!-- JavaScript -->
    <script src="{{ asset('js/landing-pages.js') }}"></script>
    <!-- Footer JavaScript -->
    <script src="{{ asset('js/footer.js') }}"></script>
</body>
</html>

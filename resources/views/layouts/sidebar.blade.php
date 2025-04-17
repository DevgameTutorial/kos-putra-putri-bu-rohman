<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Putra Putri Bu Rohman</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="bg-blue-700 text-white w-64 min-h-screen p-5">
            <div class="mb-8">
                <h1 class="text-2xl font-bold">Kos Bu Rohman</h1>
                <p class="text-sm text-blue-200">Portal Pengguna</p>
            </div>

            <!-- User Info (Jika login) -->
            @auth
            <div class="mb-8 p-4 bg-blue-600 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white text-xl font-bold">
                        {{ substr(Auth::user()->fullname, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold">{{ Auth::user()->fullname }}</h3>
                        <p class="text-xs text-blue-200">{{ Auth::user()->grant_access }}</p>
                    </div>
                </div>
            </div>
            @endauth

            <nav>
                <ul class="space-y-3">
                    @auth
                        @if(Auth::user()->grant_access === 'admin' || Auth::user()->grant_access === 'super admin')
                            <!-- Menu untuk Admin -->
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-home mr-3 w-5 text-center"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.room-management') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-door-open mr-3 w-5 text-center"></i>
                                    <span>Manajemen Kamar</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.resident-approval') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-users-cog mr-3 w-5 text-center"></i>
                                    <span>Manajemen Pengajuan Penghuni</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.billing.control') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-money-bill-wave mr-3 w-5 text-center"></i>
                                    <span>Pembayaran & Tagihan penghuni</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-tools mr-3 w-5 text-center"></i>
                                    <span>Keluhan</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-bell mr-3 w-5 text-center"></i>
                                    <span>Notifikasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-user mr-3 w-5 text-center"></i>
                                    <span>Profil</span>
                                </a>
                            </li>
                        @elseif(Auth::user()->grant_access === 'penghuni kos')
                            <!-- Menu untuk Penghuni Kos -->
                            <li>
                                <a href="{{ route('resident.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-home mr-3 w-5 text-center"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('resident.room-information') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-bed mr-3 w-5 text-center"></i>
                                    <span>Informasi Kamar</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-file-invoice-dollar mr-3 w-5 text-center"></i>
                                    <span>Tagihan & Pembayaran</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-tools mr-3 w-5 text-center"></i>
                                    <span>Keluhan & Pemeliharaan</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-bell mr-3 w-5 text-center"></i>
                                    <span>Notifikasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-user mr-3 w-5 text-center"></i>
                                    <span>Profil</span>
                                </a>
                            </li>
                        @else
                            <!-- Menu untuk Pengguna Biasa -->
                            <li>
                                <a href="{{ route('guest.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-home mr-3 w-5 text-center"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('anyone.room-listing') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-search mr-3 w-5 text-center"></i>
                                    <span>Cari Kamar</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('resident.application.index') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-user-check mr-3 w-5 text-center"></i>
                                    <span>Pengajuan Penghuni</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-file-invoice mr-3 w-5 text-center"></i>
                                    <span>Pembayaran</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-bell mr-3 w-5 text-center"></i>
                                    <span>Notifikasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-user mr-3 w-5 text-center"></i>
                                    <span>Profil</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('logout') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
                                <span>Keluar</span>
                            </a>
                        </li>
                    @else
                        <!-- Menu untuk Tamu (belum login) -->
                        <li>
                            <a href="{{ route('guest.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-home mr-3 w-5 text-center"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('anyone.room-listing') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-search mr-3 w-5 text-center"></i>
                                <span>Cari Kamar</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-sign-in-alt mr-3 w-5 text-center"></i>
                                <span>Masuk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="flex items-center p-3 rounded-lg hover:bg-blue-600 transition-colors">
                                <i class="fas fa-user-plus mr-3 w-5 text-center"></i>
                                <span>Daftar</span>
                            </a>
                        </li>
                    @endauth
                </ul>
            </nav>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @yield('container')
        </main>
    </div>

    <!-- JS -->
    <script src="{{ asset('js/sidebar.js') }}"></script>
</body>
</html>

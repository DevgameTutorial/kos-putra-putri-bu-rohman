@extends('layouts.sidebar')

@section('container')
    <div class="flex flex-row justify-between items-center mb-4 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 pl-6">Manajemen Tagihan Penghuni</h1>
    </div>
    <!-- Konten -->
    <div class="bg-white rounded-lg shadow-md p-2 sm:p-4 md:p-6 mx-auto w-[450px] sm:w-[600px] md:w-[800px] lg:w-[1000px]">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-3 py-2 sm:px-4 sm:py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 sm:px-4 sm:py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Filter dan Pencarian -->
        <div class="flex flex-col md:flex-row justify-between mb-4 sm:mb-5 gap-3">
            <div class="mb-3 md:mb-0">
                <label for="room-filter" class="sr-only">Filter Tipe Kamar</label>
                <select id="room-filter" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 w-full md:w-auto">
                    <option value="">Semua Tipe Kamar</option>
                    <option value="putra">Kamar Putra</option>
                    <option value="putri">Kamar Putri</option>
                    <option value="putra atau putri">Kamar Putra atau Putri</option>
                </select>
            </div>
            <div class="mb-3 md:mb-0">
                <label for="status-filter" class="sr-only">Filter Status</label>
                <select id="status-filter" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 w-full md:w-auto">
                    <option value="">Semua Status</option>
                    <option value="ada-tagihan">Ada Tagihan</option>
                    <option value="tidak-ada-tagihan">Tidak Ada Tagihan</option>
                </select>
            </div>
            <div class="relative w-full md:w-auto md:min-w-[250px]">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fas fa-search text-gray-500"></i>
                </div>
                <input type="search" id="search" class="block w-full p-2.5 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Cari nama penghuni...">
            </div>
        </div>

        <!-- Tabel Penghuni dan Tagihan -->
        <div class="overflow-x-auto w-full shadow-sm border border-gray-200 rounded-lg">
            <table class="w-full text-sm text-left text-gray-500 table-fixed min-w-full">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[180px] sm:w-[200px]">Nama Penghuni</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[120px] sm:w-[140px]">No. Kamar</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[120px] sm:w-auto">Tanggal Masuk</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[120px] sm:w-auto">Biaya Bulanan</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[120px] sm:w-auto">Total Biaya Masuk</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[120px] sm:w-auto">Total Sisa Tagihan</th>
                        <th scope="col" class="px-4 sm:px-6 py-3 w-[100px] sm:w-auto">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($residents as $resident)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 sm:px-6 py-3 font-medium text-gray-900 truncate max-w-[180px] sm:max-w-[200px]">
                                {{ $resident->user->fullname }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap max-w-[120px] sm:max-w-[140px]" data-type="{{ $resident->room->room_type ?? '' }}">
                                {{ $resident->room->room_number }}
                                <span class="hidden">{{ $resident->room->room_type ?? '' }}</span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                {{ $resident->move_in_date->format('d M Y') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                Rp {{ number_format($resident->monthly_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                @php
                                    $totalPaidAmount = $resident->monthlyBills->sum('paid_amount');
                                @endphp
                                Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                @php
                                    $totalAmount = $resident->monthlyBills->sum('total_amount');
                                    $totalPaid = $resident->monthlyBills->sum('paid_amount');
                                    $remainingAmount = $totalAmount - $totalPaid;
                                @endphp
                                Rp {{ number_format($remainingAmount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 whitespace-nowrap">
                                <a href="{{ route('admin.billing.manage', $resident->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">
                                    <i class="fas fa-edit"></i> Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b">
                            <td colspan="7" class="px-4 sm:px-6 py-4 text-center">Tidak ada data penghuni aktif</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Script untuk pencarian dan filter -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('search');
            const roomFilter = document.getElementById('room-filter');
            const statusFilter = document.getElementById('status-filter');
            const rows = document.querySelectorAll('tbody tr');

            // Fungsi pencarian dan filter
            function filterTable() {
                const searchTerm = search.value.toLowerCase();
                const roomFilterValue = roomFilter.value.toLowerCase();
                const statusFilterValue = statusFilter.value.toLowerCase();

                rows.forEach(row => {
                    const name = row.querySelector('td:first-child').textContent.toLowerCase();
                    const roomType = row.querySelector('td:nth-child(2)').getAttribute('data-type') || '';
                    const remainingAmount = row.querySelector('td:nth-child(6)').textContent.trim();
                    const hasRemainingAmount = !remainingAmount.includes('Rp 0');

                    let matchesStatusFilter = true;
                    if (statusFilterValue === 'ada-tagihan') {
                        matchesStatusFilter = hasRemainingAmount;
                    } else if (statusFilterValue === 'tidak-ada-tagihan') {
                        matchesStatusFilter = !hasRemainingAmount;
                    }

                    const matchesSearch = name.includes(searchTerm);
                    const matchesRoomFilter = roomFilterValue === '' || roomType === roomFilterValue;

                    if (matchesSearch && matchesRoomFilter && matchesStatusFilter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            // Event listener untuk pencarian
            search.addEventListener('input', filterTable);

            // Event listener untuk filter kamar
            roomFilter.addEventListener('change', filterTable);

            // Event listener untuk filter status
            statusFilter.addEventListener('change', filterTable);

            // Inisialisasi filter
            filterTable();
        });
    </script>
@endsection

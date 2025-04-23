@extends('layouts.sidebar')

@section('container')
<link rel="stylesheet" href="{{ asset('css/resident-aproval.css') }}">

<div class="px-4 w-full min-w-[320px] max-w-[450px] sm:max-w-[640px] md:max-w-[768px] lg:max-w-[1024px] xl:max-w-[1200px] 2xl:max-w-[1400px] mx-auto transition-all duration-300">
    <h1 class="mt-4 text-2xl font-bold">Persetujuan Penghuni Kos</h1>

    <!-- Statistik Pengajuan -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        <div class="bg-yellow-500 text-white rounded-lg shadow-md">
            <div class="p-3">
                <div class="flex justify-between items-center">
                    <div>Menunggu</div>
                    <div class="text-2xl font-bold">{{ $pendingApplicationsCount }}</div>
                </div>
            </div>
        </div>
        <div class="bg-green-500 text-white rounded-lg shadow-md">
            <div class="p-3">
                <div class="flex justify-between items-center">
                    <div>Disetujui</div>
                    <div class="text-2xl font-bold">{{ $approvedApplicationsCount }}</div>
                </div>
            </div>
        </div>
        <div class="bg-red-500 text-white rounded-lg shadow-md">
            <div class="p-3">
                <div class="flex justify-between items-center">
                    <div>Ditolak</div>
                    <div class="text-2xl font-bold">{{ $rejectedApplicationsCount }}</div>
                </div>
            </div>
        </div>
        <div class="bg-blue-500 text-white rounded-lg shadow-md">
            <div class="p-3">
                <div class="flex justify-between items-center">
                    <div>Total</div>
                    <div class="text-2xl font-bold">{{ $pendingApplicationsCount + $approvedApplicationsCount + $rejectedApplicationsCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md mb-4 overflow-hidden">
        <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">Filter Pengajuan</span>
            </div>
        </div>
        <div class="p-3">
            <form id="filter-form" class="filter-form" method="GET" action="{{ route('admin.resident-approval') }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm filter-input" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm filter-input" id="date_from" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm filter-input" id="date_to" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                        <input type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm filter-input" id="search" name="search"
                               placeholder="Nama, email, nomor kamar" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="flex flex-wrap justify-end gap-2 filter-buttons">
                    <a href="{{ route('admin.resident-approval') }}" class="inline-flex items-center px-3 py-1.5 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                        </svg>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Pengajuan -->
    <div class="bg-white rounded-lg shadow-md mb-4 overflow-hidden">
        <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9v-1h5v2H5a1 1 0 01-1-1zm7 1h4a1 1 0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">Daftar Pengajuan Penghuni Kos</span>
            </div>
        </div>
        <div class="p-3">
            <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Telp</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kamar</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($applications as $index => $application)
                                <tr>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">{{ $applications->firstItem() + $index }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $application->user->fullname }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">{{ $application->user->email }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">{{ $application->user->phone_number ?? '-' }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">{{ $application->room_number }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">{{ $application->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($application->status == 'menunggu')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                        @elseif ($application->status == 'disetujui')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Disetujui</span>
                                        @elseif ($application->status == 'ditolak')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium">
                                        <div class="flex flex-wrap gap-1">
                                            <button type="button" class="view-details-btn inline-flex items-center px-2 py-1 border border-transparent text-xs font-medium rounded bg-blue-100 text-blue-700 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                    data-id="{{ $application->id }}">
                                                <svg class="h-3 w-3 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                </svg>
                                                Detail
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-2 whitespace-nowrap text-sm text-gray-500 text-center">Tidak ada data pengajuan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-3 flex justify-center">
                {{ $applications->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pengajuan -->
<div id="detailModal" class="fixed inset-0 flex items-center justify-center z-50 hidden">
    <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeModal()"></div>
    <div class="relative bg-white rounded-lg w-full max-w-3xl mx-4 sm:mx-auto overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center px-4 py-3 border-b sticky top-0 bg-white">
            <h5 class="text-lg font-medium">Detail Pengajuan Penghuni</h5>
            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" onclick="closeModal()">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h6 class="font-medium text-gray-900 pb-2 mb-2 border-b">Informasi Pengguna</h6>
                    <table class="w-full">
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500" style="width: 120px">Nama Lengkap</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-name"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">Email</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-email"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">No. Telepon</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-phone"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">Jenis Kelamin</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-gender"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">Alamat</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-address"></span></td>
                        </tr>
                    </table>
                </div>
                <div>
                    <h6 class="font-medium text-gray-900 pb-2 mb-2 border-b">Informasi Kamar</h6>
                    <table class="w-full">
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500" style="width: 120px">No. Kamar</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-room"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">Tipe Kamar</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-type"></span></td>
                        </tr>
                        <tr>
                            <td class="py-1 text-sm font-medium text-gray-500">Harga</td>
                            <td class="py-1 text-sm text-gray-900">: <span id="detail-price"></span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                <h6 class="font-medium text-gray-900 pb-2 mb-2 border-b">Informasi Pengajuan</h6>
                <table class="w-full">
                    <tr>
                        <td class="py-1 text-sm font-medium text-gray-500" style="width: 120px">Tanggal Pengajuan</td>
                        <td class="py-1 text-sm text-gray-900">: <span id="detail-date"></span></td>
                    </tr>
                    <tr>
                        <td class="py-1 text-sm font-medium text-gray-500">Status</td>
                        <td class="py-1 text-sm text-gray-900">: <span id="detail-status"></span></td>
                    </tr>
                    <tr>
                        <td class="py-1 text-sm font-medium text-gray-500">Metode Pembayaran</td>
                        <td class="py-1 text-sm text-gray-900">: <span id="detail-payment-method"></span></td>
                    </tr>
                    <tr>
                        <td class="py-1 text-sm font-medium text-gray-500">Catatan</td>
                        <td class="py-1 text-sm text-gray-900">: <span id="detail-notes"></span></td>
                    </tr>
                </table>
            </div>

            <div class="mt-3">
                <h6 class="font-medium text-gray-900 pb-2 mb-2 border-b">Bukti Pengajuan</h6>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-2">Bukti Percakapan:</p>
                        <div id="conversation-proof-container" class="proof-gallery"></div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-2">Bukti Pembayaran:</p>
                        <div id="payment-proof-container" class="proof-gallery"></div>
                    </div>
                </div>
            </div>

            <div id="process-form-container" class="mt-3 pt-2 border-t">
                <h6 class="mb-2 font-medium text-gray-900">Proses Pengajuan</h6>
                <form id="process-form">
                    @csrf
                    <input type="hidden" id="application_id" name="application_id">
                    <input type="hidden" id="action" name="action">

                    <div class="mb-3">
                        <label for="admin_notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Admin</label>
                        <textarea class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 text-sm" id="admin_notes" name="admin_notes" rows="2"
                                placeholder="Masukkan catatan untuk pengajuan ini (opsional)"></textarea>
                    </div>

                    <div class="flex flex-wrap justify-end gap-2">
                        <button type="button" id="confirm-approve-btn" class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Setujui
                        </button>
                        <button type="button" id="confirm-reject-btn" class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 flex justify-end sticky bottom-0 bg-white">
            <button type="button" class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500" onclick="closeModal()">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Image Viewer -->
<div id="imageViewerModal" class="image-viewer-modal">
    <span class="image-viewer-close" onclick="closeImageViewer()">&times;</span>
    <div class="image-viewer-content">
        <img id="imageViewer" src="" alt="Bukti Pengajuan">
    </div>
    <div class="image-viewer-nav image-viewer-prev" onclick="changeImage(-1)">&#10094;</div>
    <div class="image-viewer-nav image-viewer-next" onclick="changeImage(1)">&#10095;</div>
</div>

<script>
// Script untuk auto-submit filter saat perubahan terjadi
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const filterInputs = document.querySelectorAll('.filter-input');

    // Menerapkan event listener untuk setiap elemen filter
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            filterForm.submit();
        });
    });

    // Khusus untuk input search, gunakan debounce untuk delay submit
    const searchInput = document.getElementById('search');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                filterForm.submit();
            }, 500); // Delay 500ms setelah berhenti mengetik
        });
    }
});
</script>

<script src="{{ asset('js/resident-aproval.js') }}"></script>
@endsection
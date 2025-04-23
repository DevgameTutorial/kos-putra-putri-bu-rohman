@extends('layouts.sidebar')

@section('container')
    <div class="flex flex-row justify-between items-center mb-4 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 pl-6">Detail Tagihan Penghuni</h1>
        <div>
            <a href="{{ route('admin.billing.control') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-1.5 sm:py-2 px-3 sm:px-4 rounded mr-2">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>
    <!-- Konten -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-5 md:p-6 mx-auto w-[450px] sm:w-[600px] md:w-[800px] lg:w-[1000px] overflow-hidden">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Informasi Penghuni -->
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-blue-50 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-semibold mb-2 sm:mb-3">Informasi Penghuni</h2>
                    <p><span class="font-medium">Nama:</span> {{ $resident->user->fullname }}</p>
                    <p><span class="font-medium">Email:</span> {{ $resident->user->email }}</p>
                    <p><span class="font-medium">No. Telepon:</span> {{ $resident->user->phone_number }}</p>

                    <!-- Tombol Lihat Profil Pengguna -->
                    <div class="mt-3">
                        <a href="{{ route('admin.user.profile', $resident->user->id) }}" class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white py-1.5 px-3 rounded text-sm">
                            <i class="fas fa-user mr-2"></i> Lihat Profil Pengguna
                        </a>
                    </div>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-semibold mb-2 sm:mb-3">Informasi Kamar</h2>
                    <p><span class="font-medium">No. Kamar:</span> {{ $resident->room->room_number }}</p>
                    <p><span class="font-medium">Tipe Kamar:</span> {{ $resident->room->room_type }}</p>
                    <p><span class="font-medium">Tanggal Masuk:</span> {{ $resident->move_in_date->format('d M Y') }}</p>
                    <p><span class="font-medium">Biaya Bulanan:</span> Rp {{ number_format($resident->monthly_price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Form Tambah Tagihan Baru -->
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-gray-50 rounded-lg">
            <h2 class="text-base sm:text-lg font-semibold mb-2 sm:mb-3">Buat Tagihan Baru</h2>
            <form action="{{ route('admin.billing.create') }}" method="POST">
                @csrf
                <input type="hidden" name="room_resident_id" value="{{ $resident->id }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">
                    <div>
                        <label for="billing_month" class="block text-sm font-medium text-gray-700 mb-1">Bulan Tagihan</label>
                        <input type="month" id="billing_month" name="billing_month" required
                            class="w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="total_amount" class="block text-sm font-medium text-gray-700 mb-1">Total Tagihan (Rp)</label>
                        <input type="number" id="total_amount" name="total_amount" required value="{{ $resident->monthly_price }}"
                            class="w-full p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 sm:px-4 rounded-lg text-sm">
                            <i class="fas fa-plus mr-1"></i> Tambah Tagihan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Daftar Tagihan -->
        <div>
            <h2 class="text-base sm:text-lg font-semibold mb-2 sm:mb-3">Daftar Tagihan</h2>
            <div class="overflow-x-auto rounded-lg">
                <table class="w-full text-sm text-left text-gray-500 min-w-full">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Bulan</th>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Total Tagihan</th>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Sudah Dibayar</th>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Sisa</th>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Status</th>
                            <th scope="col" class="px-4 sm:px-6 py-2 sm:py-3">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resident->monthlyBills as $bill)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    {{ $bill->billing_month->format('F Y') }}
                                </td>
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    Rp {{ number_format($bill->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    Rp {{ number_format($bill->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    Rp {{ number_format(max(0, $bill->total_amount - $bill->paid_amount), 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    @if($bill->status == 'lunas')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Lunas</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="px-4 sm:px-6 py-2 sm:py-4 whitespace-nowrap">
                                    <button type="button" onclick="openDetailModal({{ $bill->id }}, {{ $bill->total_amount }}, {{ $bill->paid_amount }}, '{{ $bill->status }}')" class="text-blue-600 hover:text-blue-900 mr-2">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </button>
                                    <button type="button" onclick="confirmDelete({{ $bill->id }})" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white border-b">
                                <td colspan="6" class="px-4 sm:px-6 py-2 sm:py-4 text-center">Belum ada tagihan untuk penghuni ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Detail Tagihan -->
    <div id="detailModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-4 sm:p-6 mx-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Detail Tagihan</h3>
                <button type="button" onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Informasi Tagihan -->
            <div class="mb-4 border-b pb-4">
                <h4 class="text-md font-medium mb-2">Informasi Tagihan</h4>
                <div class="grid grid-cols-2 gap-2">
                    <p class="text-sm text-gray-600">Bulan:</p>
                    <p class="text-sm" id="detail_month"></p>

                    <p class="text-sm text-gray-600">Total Tagihan:</p>
                    <p class="text-sm" id="detail_total_amount"></p>

                    <p class="text-sm text-gray-600">Sudah Dibayar:</p>
                    <p class="text-sm" id="detail_paid_amount"></p>

                    <p class="text-sm text-gray-600">Sisa:</p>
                    <p class="text-sm" id="detail_remaining"></p>

                    <p class="text-sm text-gray-600">Status:</p>
                    <p class="text-sm" id="detail_status"></p>
                </div>
            </div>

            <!-- Informasi Transaksi -->
            <div id="transaction_info">
                <h4 class="text-md font-medium mb-2">Informasi Transaksi</h4>
                <div class="grid grid-cols-2 gap-2">
                    <p class="text-sm text-gray-600">Order ID:</p>
                    <p class="text-sm" id="detail_order_id">-</p>

                    <p class="text-sm text-gray-600">Metode Pembayaran:</p>
                    <p class="text-sm" id="detail_payment_method">-</p>

                    <p class="text-sm text-gray-600">Waktu Pembayaran:</p>
                    <p class="text-sm" id="detail_paid_at">-</p>
                </div>
            </div>

            <!-- Formulir Pembayaran (jika belum lunas) -->
            <div id="payment_form" class="mt-4 pt-4 border-t">
                <form id="editForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="edit_paid_amount" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Dibayar (Rp)</label>
                        <input type="number" id="edit_paid_amount" name="paid_amount" required
                            class="w-full p-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex justify-end">
                        <button type="button" onclick="closeDetailModal()" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded mr-2">
                            Tutup
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-4 sm:p-6 mx-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Konfirmasi Hapus</h3>
                <button type="button" onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="mb-4">Apakah Anda yakin ingin menghapus tagihan ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end">
                <button type="button" onclick="closeDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded mr-2">
                    Batal
                </button>
                <form id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk modal detail
        function openDetailModal(billId, totalAmount, paidAmount, status) {
            // Set action form
            document.getElementById('editForm').action = '{{ url("admin/billing") }}/' + billId + '/update';

            // Set nilai untuk tampilan detail
            document.getElementById('detail_month').textContent = new Date().toLocaleString('id-ID', { month: 'long', year: 'numeric' });
            document.getElementById('detail_total_amount').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID');
            document.getElementById('detail_paid_amount').textContent = 'Rp ' + paidAmount.toLocaleString('id-ID');
            document.getElementById('detail_remaining').textContent = 'Rp ' + Math.max(0, totalAmount - paidAmount).toLocaleString('id-ID');

            // Set status
            if (status === 'lunas') {
                document.getElementById('detail_status').innerHTML = '<span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Lunas</span>';

                // Ambil data transaksi jika lunas
                fetch('{{ url("admin/billing") }}/' + billId + '/transaction-info')
                    .then(response => response.json())
                    .then(data => {
                        if (data.transaction) {
                            document.getElementById('detail_order_id').textContent = data.transaction.order_id || '-';
                            document.getElementById('detail_payment_method').textContent = data.transaction.payment_method || '-';
                            document.getElementById('detail_paid_at').textContent = data.transaction.paid_at || '-';
                        }
                    });

                // Tampilkan info transaksi, sembunyikan form pembayaran
                document.getElementById('transaction_info').style.display = 'block';
                document.getElementById('payment_form').style.display = 'none';
            } else {
                document.getElementById('detail_status').innerHTML = '<span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Belum Lunas</span>';

                // Sembunyikan info transaksi, tampilkan form pembayaran
                document.getElementById('transaction_info').style.display = 'none';
                document.getElementById('payment_form').style.display = 'block';

                // Set nilai input pembayaran
                document.getElementById('edit_paid_amount').value = paidAmount;
            }

            // Tampilkan modal
            document.getElementById('detailModal').classList.remove('hidden');
            document.getElementById('detailModal').classList.add('flex');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.remove('flex');
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Fungsi untuk modal konfirmasi hapus
        function confirmDelete(billId) {
            document.getElementById('deleteForm').action = '{{ url("admin/billing") }}/' + billId + '/delete';
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('flex');
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection

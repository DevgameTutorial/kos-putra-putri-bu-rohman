@extends('layouts.sidebar')

@section('container')
<!-- CSS Khusus untuk halaman ini -->
<link rel="stylesheet" href="{{ asset('css/resident-application.css') }}">

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">

<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-blue-700 mb-6 border-b pb-3">Permohonan Penghuni Kos</h1>

    @if(session('success'))
        <div id="success-message" data-message="{{ session('success') }}" class="hidden"></div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 bg-blue-50 p-4 rounded-lg info-box">
        <h3 class="text-lg font-semibold text-blue-700 mb-2">Informasi Penting</h3>
        <p class="text-gray-700">
            Halaman ini digunakan untuk pengguna yang sudah melakukan percakapan dengan pemilik kos
            dan telah melakukan pembayaran untuk mengubah status menjadi "penghuni kos".
            Mohon isi formulir ini dengan lengkap dan lampirkan bukti-bukti yang diperlukan.
        </p>
    </div>

    @if(isset($existingApplication))
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-check-circle text-blue-500 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Anda Sudah Mengajukan Permohonan</h2>
                    <p class="text-sm text-gray-600">Pengajuan dikirim pada {{ $existingApplication->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="mb-4 p-4 rounded-lg {{ $existingApplication->status == 'menunggu' ? 'bg-yellow-50 border border-yellow-200' : ($existingApplication->status == 'disetujui' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200') }}">
                <div class="flex items-center">
                    <div class="mr-3">
                        @if($existingApplication->status == 'menunggu')
                            <i class="fas fa-clock text-yellow-500 text-xl"></i>
                        @elseif($existingApplication->status == 'disetujui')
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                        @else
                            <i class="fas fa-times-circle text-red-500 text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Status:
                            <span class="{{ $existingApplication->status == 'menunggu' ? 'text-yellow-600' : ($existingApplication->status == 'disetujui' ? 'text-green-600' : 'text-red-600') }}">
                                {{ ucfirst($existingApplication->status) }}
                            </span>
                        </h3>
                        @if($existingApplication->status == 'menunggu')
                            <p class="text-sm text-gray-600">Pengajuan Anda sedang diproses oleh admin. Harap tunggu konfirmasi selanjutnya.</p>
                        @elseif($existingApplication->status == 'disetujui')
                            <p class="text-sm text-gray-600">Selamat! Pengajuan Anda telah disetujui. Anda resmi menjadi penghuni kos.</p>
                        @else
                            <p class="text-sm text-gray-600">Maaf, pengajuan Anda ditolak. Silakan lihat catatan admin untuk informasi lebih lanjut.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border rounded-lg overflow-hidden mb-4">
                <div class="bg-gray-50 border-b px-4 py-3">
                    <h3 class="font-semibold text-gray-700">Detail Pengajuan</h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Nomor Kamar</h4>
                            <p class="font-semibold text-gray-800">{{ $existingApplication->room_number }}</p>
                        </div>
                        @if($roomData)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Tipe Kamar</h4>
                            <p class="font-semibold text-gray-800">{{ $roomData->room_type }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Harga per Bulan</h4>
                            <p class="font-semibold text-gray-800">Rp {{ number_format($roomData->price, 0, ',', '.') }}</p>
                        </div>
                        @endif
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Tanggal Pengajuan</h4>
                            <p class="font-semibold text-gray-800">{{ $existingApplication->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Metode Pembayaran</h4>
                            <p class="font-semibold text-gray-800">{{ $existingApplication->payment_method == 'deposit' ? 'Deposit' : 'Pembayaran Lunas' }}</p>
                        </div>
                    </div>

                    @if($existingApplication->additional_info)
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Informasi Tambahan</h4>
                        <p class="text-gray-800">{{ $existingApplication->additional_info }}</p>
                    </div>
                    @endif

                    @if($existingApplication->admin_notes && $existingApplication->status != 'menunggu')
                    <div class="mt-4 p-3 rounded {{ $existingApplication->status == 'disetujui' ? 'bg-green-50' : 'bg-red-50' }}">
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Catatan Admin</h4>
                        <p class="text-gray-800">{{ $existingApplication->admin_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <h3 class="font-semibold text-gray-700 mb-3">Bukti yang Diunggah</h3>

                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-600 mb-2">Bukti Percakapan</h4>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        @foreach($existingApplication->conversation_proof as $proof)
                            <div class="border rounded-lg overflow-hidden p-1">
                                @if(Str::endsWith($proof, '.pdf'))
                                    <a href="{{ asset($proof) }}" target="_blank" class="block p-3 bg-gray-100 rounded text-center">
                                        <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                                        <p class="text-xs mt-1 text-gray-600">Lihat PDF</p>
                                    </a>
                                @else
                                    <a href="{{ asset($proof) }}" data-lightbox="conversation-proof" class="block">
                                        <img src="{{ asset($proof) }}" alt="Bukti Percakapan" class="w-full h-24 object-cover rounded">
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-600 mb-2">Bukti Pembayaran</h4>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        @foreach($existingApplication->payment_proof as $proof)
                            <div class="border rounded-lg overflow-hidden p-1">
                                @if(Str::endsWith($proof, '.pdf'))
                                    <a href="{{ asset($proof) }}" target="_blank" class="block p-3 bg-gray-100 rounded text-center">
                                        <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                                        <p class="text-xs mt-1 text-gray-600">Lihat PDF</p>
                                    </a>
                                @else
                                    <a href="{{ asset($proof) }}" data-lightbox="payment-proof" class="block">
                                        <img src="{{ asset($proof) }}" alt="Bukti Pembayaran" class="w-full h-24 object-cover rounded">
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8">
                @if($existingApplication->status == 'menunggu')
                    <a href="{{ route('resident.application.cancel', $existingApplication->id) }}" class="btn bg-red-600 hover:bg-red-700 text-white" onclick="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini? Data pengajuan akan dihapus.')">
                        Batalkan Pengajuan
                    </a>
                @elseif($existingApplication->status == 'ditolak')
                    <a href="{{ route('resident.application.cancel', $existingApplication->id) }}" class="btn btn-primary" onclick="return confirm('Apakah Anda yakin ingin mencoba lagi? Pengajuan ini akan dihapus.')">
                        Ajukan Kembali
                    </a>
                @endif
            </div>
        </div>
    @else
        <form action="{{ route('resident.application.store') }}" method="POST" enctype="multipart/form-data" id="residentApplicationForm">
            @csrf

            <div class="mb-6">
                <label for="room_number" class="block mb-2 text-sm font-medium text-gray-700">Pilih Kamar <span class="text-red-500">*</span></label>

                @if(count($availableRooms) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($availableRooms as $room)
                        <div class="room-selection-card">
                            <input type="radio" id="room_{{ $room->id }}" name="room_number" value="{{ $room->room_number }}"
                                class="hidden room-radio" {{ old('room_number') == $room->room_number ? 'checked' : '' }}>
                            <label for="room_{{ $room->id }}" class="room-card p-4 border rounded-lg block cursor-pointer h-full transition-all">
                                <h3 class="font-bold text-lg">Kamar {{ $room->room_number }}</h3>
                                <div class="mt-2 flex gap-2 flex-wrap">
                                    <span class="badge bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $room->room_type }}</span>
                                    <span class="badge bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ $room->room_position }}</span>
                                    @if($room->room_size)
                                    <span class="badge bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">{{ $room->room_size }}</span>
                                    @endif
                                </div>
                                <div class="mt-3 text-lg font-semibold text-green-700">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}/bulan
                                </div>
                                @if($room->deposit > 0)
                                <div class="text-sm text-gray-600">
                                    Deposit: Rp {{ number_format($room->deposit, 0, ',', '.') }}
                                </div>
                                @endif
                                @if($room->facilities)
                                <div class="mt-2 text-sm">
                                    <strong>Fasilitas:</strong>
                                    <p>{{ is_array($room->facilities) ? implode(', ', $room->facilities) : $room->facilities }}</p>
                                </div>
                                @endif
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Klik pada kamar yang sesuai dengan yang telah Anda bayarkan.</p>
                @else
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700">
                        Maaf, saat ini tidak ada kamar yang tersedia. Silakan hubungi pemilik kos untuk informasi lebih lanjut.
                    </div>
                @endif
            </div>

            <!-- Metode Pembayaran -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran <span class="text-red-500">*</span></label>
                <p class="text-xs text-gray-500 mb-2">Pilih metode pembayaran yang Anda gunakan.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="payment-selection-card">
                        <input type="radio" id="payment_deposit" name="payment_method" value="deposit"
                            class="hidden payment-radio" {{ old('payment_method') == 'deposit' ? 'checked' : '' }}>
                        <label for="payment_deposit" class="payment-card p-4 border rounded-lg block cursor-pointer h-full transition-all">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-wallet text-blue-500 mr-2"></i>
                                <h3 class="font-semibold">Deposit</h3>
                            </div>
                            <p class="text-sm text-gray-600">Pembayaran awal berupa deposit sebagai tanda jadi.</p>
                        </label>
                    </div>
                    <div class="payment-selection-card">
                        <input type="radio" id="payment_full" name="payment_method" value="lunas"
                            class="hidden payment-radio" {{ old('payment_method') == 'lunas' ? 'checked' : '' }}>
                        <label for="payment_full" class="payment-card p-4 border rounded-lg block cursor-pointer h-full transition-all">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                                <h3 class="font-semibold">Pembayaran Penuh</h3>
                            </div>
                            <p class="text-sm text-gray-600">Pembayaran seluruh biaya sewa pertama.</p>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Bukti Percakapan - Multiple Photos -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Percakapan (Maksimal 5 foto) <span class="text-red-500">*</span></label>
                <p class="text-xs text-gray-500 mb-2">Unggah screenshot percakapan dengan pemilik kos. Format: JPG, PNG, PDF. Maks 5MB per file.</p>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mt-2">
                    <!-- Input Bukti Percakapan 1 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #1</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="conversation_proof_1" name="conversation_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                        <div id="conversationPreview1" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 1" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('conversation_proof_1', 'conversationPreview1')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Percakapan 2 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #2</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="conversation_proof_2" name="conversation_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="conversationPreview2" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 2" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('conversation_proof_2', 'conversationPreview2')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Percakapan 3 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #3</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="conversation_proof_3" name="conversation_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="conversationPreview3" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 3" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('conversation_proof_3', 'conversationPreview3')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Percakapan 4 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #4</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="conversation_proof_4" name="conversation_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="conversationPreview4" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 4" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('conversation_proof_4', 'conversationPreview4')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Percakapan 5 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #5</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="conversation_proof_5" name="conversation_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="conversationPreview5" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 5" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('conversation_proof_5', 'conversationPreview5')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @error('conversation_proof')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('conversation_proof.*')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bukti Pembayaran - Multiple Photos -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran (Maksimal 5 foto) <span class="text-red-500">*</span></label>
                <p class="text-xs text-gray-500 mb-2">Unggah bukti transfer atau pembayaran lainnya. Format: JPG, PNG, PDF. Maks 5MB per file.</p>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mt-2">
                    <!-- Input Bukti Pembayaran 1 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #1</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="payment_proof_1" name="payment_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                        <div id="paymentPreview1" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 1" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('payment_proof_1', 'paymentPreview1')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Pembayaran 2 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #2</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="payment_proof_2" name="payment_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="paymentPreview2" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 2" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('payment_proof_2', 'paymentPreview2')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Pembayaran 3 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #3</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="payment_proof_3" name="payment_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="paymentPreview3" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 3" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('payment_proof_3', 'paymentPreview3')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Pembayaran 4 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #4</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="payment_proof_4" name="payment_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="paymentPreview4" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 4" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('payment_proof_4', 'paymentPreview4')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Input Bukti Pembayaran 5 -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                            <p class="text-xs font-medium text-gray-700 mb-1">Bukti #5</p>
                            <p class="text-xs text-gray-500">(jpg, png, jpeg, pdf)</p>
                        </div>
                        <input type="file" id="payment_proof_5" name="payment_proof[]" accept="image/jpeg,image/png,image/jpg,application/pdf" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="paymentPreview5" class="mt-2 relative hidden">
                            <img src="#" alt="Preview 5" class="h-16 w-full object-cover rounded border border-gray-200">
                            <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('payment_proof_5', 'paymentPreview5')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @error('payment_proof')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                @error('payment_proof.*')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="additional_info" class="block mb-2 text-sm font-medium text-gray-700">Informasi Tambahan</label>
                <textarea id="additional_info" name="additional_info" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Tambahkan informasi lain yang perlu diketahui pemilik kos...">{{ old('additional_info') }}</textarea>
            </div>

            <div class="flex justify-end items-center mt-8">
                <button type="submit" class="btn btn-primary" id="submitButton">
                    Kirim Permohonan
                </button>
            </div>
        </form>
    @endif

    <!-- Loading overlay untuk proses upload -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-5 rounded-lg shadow-lg text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-500 mx-auto mb-4"></div>
            <p class="text-gray-700">Sedang mengunggah file dan memproses data...</p>
            <p class="text-gray-500 text-sm mt-2">Mohon tunggu, jangan tutup halaman ini.</p>
        </div>
    </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

<!-- Lightbox2 untuk galeri foto -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<!-- Tambahkan JavaScript untuk halaman ini -->
<script src="{{ asset('js/resident-application.js') }}"></script>

<!-- Tambahkan Font Awesome jika belum ada -->
<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>

<!-- Script tambahan untuk loading overlay dan SweetAlert -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('residentApplicationForm');
        const submitButton = document.getElementById('submitButton');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const successMessage = document.getElementById('success-message');

        // Cek apakah ada pesan sukses
        if (successMessage) {
            const message = successMessage.getAttribute('data-message');
            Swal.fire({
                title: 'Berhasil!',
                text: message,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika user mengklik OK, refresh halaman
                    window.location.reload();
                }
            });
        }

        if (form) {
            form.addEventListener('submit', function() {
                // Cek apakah form valid (akan dihandle oleh resident-application.js)
                // Jika sampai ke sini berarti validasi client-side telah lolos
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                loadingOverlay.classList.remove('hidden');
            });
        }
    });
</script>
@endsection
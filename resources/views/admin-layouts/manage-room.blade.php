@extends('layouts.sidebar')

@section('container')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                {{ isset($room) ? 'Edit Kamar' : 'Tambah Kamar Baru' }}
            </h1>
            <div class="flex space-x-3">
                @if(isset($room))
                <a href="{{ route('anyone.room-detail', ['id' => $room->id]) }}" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-eye mr-2"></i> Lihat Detail
                </a>
                @endif
                <a href="{{ route('admin.room-management') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <!-- Flash Messages untuk menampilkan notifikasi jika ada -->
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

            <form action="{{ isset($room) ? route('admin.update-room', $room->id) : route('admin.store-room') }}" method="POST" enctype="multipart/form-data" id="roomForm" onsubmit="return false;">
                @csrf
                @if(isset($room))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informasi Dasar -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Dasar</h2>

                        <div class="mb-4">
                            <label for="room_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kamar <span class="text-red-500">*</span></label>
                            <input type="number" id="room_number" name="room_number" min="1" step="1" value="{{ $room->room_number ?? old('room_number') }}" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('room_number')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Kamar <span class="text-red-500">*</span></label>
                            <select id="type" name="type" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Pilih Tipe</option>
                                <option value="putra" {{ (isset($room) && ($room->room_type == 'putra' || $room->type == 'putra')) || old('type') == 'putra' ? 'selected' : '' }}>Putra</option>
                                <option value="putri" {{ (isset($room) && ($room->room_type == 'putri' || $room->type == 'putri')) || old('type') == 'putri' ? 'selected' : '' }}>Putri</option>
                                <option value="putra atau putri" {{ (isset($room) && ($room->room_type == 'putra atau putri' || $room->type == 'putra-putri')) || old('type') == 'putra atau putri' || old('type') == 'putra-putri' ? 'selected' : '' }}>Putra atau Putri</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="floor" class="block text-sm font-medium text-gray-700 mb-1">Posisi Kamar</label>
                            <div class="mt-2 space-y-2">
                                <div class="flex items-center">
                                    <input type="radio" id="floor_top" name="floor" value="atas" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" {{ (isset($room) && ($room->room_position == 'kamar atas' || $room->floor == 'atas')) || old('floor') == 'atas' ? 'checked' : (!isset($room) && old('floor') === null ? 'checked' : '') }}>
                                    <label for="floor_top" class="ml-2 text-sm text-gray-700">Kamar Atas</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" id="floor_bottom" name="floor" value="bawah" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" {{ (isset($room) && ($room->room_position == 'kamar bawah' || $room->floor == 'bawah')) || old('floor') == 'bawah' ? 'checked' : '' }}>
                                    <label for="floor_bottom" class="ml-2 text-sm text-gray-700">Kamar Bawah</label>
                                </div>
                            </div>
                            @error('floor')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="size" class="block text-sm font-medium text-gray-700 mb-1">Ukuran (m²)</label>
                            <input type="text" id="size" name="size" value="{{ isset($room) ? ($room->room_size ?? $room->size) : old('size') }}" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: 3x4">
                            @error('size')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select id="status" name="status" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="available" {{ (isset($room) && $room->status == 'tersedia') || old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="occupied" {{ (isset($room) && $room->status == 'terisi') || old('status') == 'occupied' ? 'selected' : '' }}>Terisi</option>
                                <option value="maintenance" {{ (isset($room) && $room->status == 'perbaikan') || old('status') == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Informasi Harga dan Fasilitas -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Harga dan Fasilitas</h2>
                        <!-- Harga -->
                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga per Bulan (Rp) <span class="text-red-500">*</span></label>
                            <input type="text" id="price" name="price" value="{{ $room->price ?? old('price') }}" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="deposit" class="block text-sm font-medium text-gray-700 mb-1">Deposit (Rp)</label>
                            <input type="text" id="deposit" name="deposit" value="{{ $room->deposit ?? old('deposit') }}" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('deposit')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fasilitas -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas</label>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="flex items-center">
                                    <input type="checkbox" id="bathroom_outside" name="facilities[]" value="Kamar Mandi Luar" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Kamar Mandi Luar', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Kamar Mandi Luar', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="bathroom_outside" class="ml-2 text-sm text-gray-700">Kamar Mandi Luar</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="fan" name="facilities[]" value="Kipas" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Kipas', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Kipas', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="fan" class="ml-2 text-sm text-gray-700">Kipas Angin</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="bathroom" name="facilities[]" value="Kamar Mandi Dalam" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Kamar Mandi Dalam', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Kamar Mandi Dalam', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="bathroom" class="ml-2 text-sm text-gray-700">Kamar Mandi Dalam</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="wifi" name="facilities[]" value="WiFi" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('WiFi', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('WiFi', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="wifi" class="ml-2 text-sm text-gray-700">WiFi</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="wardrobe" name="facilities[]" value="Lemari" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Lemari', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Lemari', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="wardrobe" class="ml-2 text-sm text-gray-700">Lemari</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="desk" name="facilities[]" value="Meja" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Meja', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Meja', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="desk" class="ml-2 text-sm text-gray-700">Meja</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="bed" name="facilities[]" value="Kasur" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Kasur', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Kasur', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="bed" class="ml-2 text-sm text-gray-700">Kasur</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="dispenser" name="facilities[]" value="Dispenser" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Dispenser', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Dispenser', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="dispenser" class="ml-2 text-sm text-gray-700">Dispenser</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="stove" name="facilities[]" value="Kompor" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ (isset($room) && in_array('Kompor', $room->facilities ?? [])) || (is_array(old('facilities')) && in_array('Kompor', old('facilities'))) ? 'checked' : '' }}>
                                    <label for="stove" class="ml-2 text-sm text-gray-700">Kompor</label>
                                </div>
                            </div>
                            @error('facilities')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="other_facilities" class="block text-sm font-medium text-gray-700 mb-1">Fasilitas Lainnya</label>
                            <input type="text" id="other_facilities" name="other_facilities" value="@php
                                $standardFacilities = ['Kamar Mandi Luar', 'Kipas', 'Kamar Mandi Dalam', 'WiFi', 'Lemari', 'Meja', 'Kasur', 'Dispenser', 'Kompor'];
                                $otherFacilities = [];

                                if (isset($room) && is_array($room->facilities)) {
                                    $otherFacilities = array_filter($room->facilities, function($facility) use ($standardFacilities) {
                                        return !in_array($facility, $standardFacilities);
                                    });
                                }

                                echo old('other_facilities', implode(', ', $otherFacilities));
                            @endphp" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Pisahkan dengan koma">
                            @error('other_facilities')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="mt-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Tambahan</h2>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $room->description ?? old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kamar (Maksimal 5 foto)</label>

                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mt-2">
                            <!-- Input File 1 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                                    <p class="text-xs font-medium text-gray-700 mb-1">Foto #1</p>
                                    <p class="text-xs text-gray-500">(jpg, png, jpeg)</p>
                                </div>
                                <input type="file" id="photo1" name="photo1" accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div id="photoPreview1" class="mt-2 relative {{ isset($room) && isset($room->photos[0]) ? '' : 'hidden' }}">
                                    <img src="{{ isset($room) && isset($room->photos[0]) ? asset($room->photos[0]) : '#' }}" alt="Preview 1" class="h-16 w-full object-cover rounded border border-gray-200">
                                    @if(isset($room) && isset($room->photos[0]))
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="deletePhoto({{ json_encode($room->photos[0]) }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @else
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('photo1', 'photoPreview1')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Input File 2 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                                    <p class="text-xs font-medium text-gray-700 mb-1">Foto #2</p>
                                    <p class="text-xs text-gray-500">(jpg, png, jpeg)</p>
                                </div>
                                <input type="file" id="photo2" name="photo2" accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div id="photoPreview2" class="mt-2 relative {{ isset($room) && isset($room->photos[1]) ? '' : 'hidden' }}">
                                    <img src="{{ isset($room) && isset($room->photos[1]) ? asset($room->photos[1]) : '#' }}" alt="Preview 2" class="h-16 w-full object-cover rounded border border-gray-200">
                                    @if(isset($room) && isset($room->photos[1]))
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="deletePhoto({{ json_encode($room->photos[1]) }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @else
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('photo2', 'photoPreview2')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Input File 3 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                                    <p class="text-xs font-medium text-gray-700 mb-1">Foto #3</p>
                                    <p class="text-xs text-gray-500">(jpg, png, jpeg)</p>
                                </div>
                                <input type="file" id="photo3" name="photo3" accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div id="photoPreview3" class="mt-2 relative {{ isset($room) && isset($room->photos[2]) ? '' : 'hidden' }}">
                                    <img src="{{ isset($room) && isset($room->photos[2]) ? asset($room->photos[2]) : '#' }}" alt="Preview 3" class="h-16 w-full object-cover rounded border border-gray-200">
                                    @if(isset($room) && isset($room->photos[2]))
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="deletePhoto({{ json_encode($room->photos[2]) }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @else
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('photo3', 'photoPreview3')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Input File 4 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                                    <p class="text-xs font-medium text-gray-700 mb-1">Foto #4</p>
                                    <p class="text-xs text-gray-500">(jpg, png, jpeg)</p>
                                </div>
                                <input type="file" id="photo4" name="photo4" accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div id="photoPreview4" class="mt-2 relative {{ isset($room) && isset($room->photos[3]) ? '' : 'hidden' }}">
                                    <img src="{{ isset($room) && isset($room->photos[3]) ? asset($room->photos[3]) : '#' }}" alt="Preview 4" class="h-16 w-full object-cover rounded border border-gray-200">
                                    @if(isset($room) && isset($room->photos[3]))
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="deletePhoto({{ json_encode($room->photos[3]) }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @else
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('photo4', 'photoPreview4')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Input File 5 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-image text-2xl text-blue-500 mb-1"></i>
                                    <p class="text-xs font-medium text-gray-700 mb-1">Foto #5</p>
                                    <p class="text-xs text-gray-500">(jpg, png, jpeg)</p>
                                </div>
                                <input type="file" id="photo5" name="photo5" accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div id="photoPreview5" class="mt-2 relative {{ isset($room) && isset($room->photos[4]) ? '' : 'hidden' }}">
                                    <img src="{{ isset($room) && isset($room->photos[4]) ? asset($room->photos[4]) : '#' }}" alt="Preview 5" class="h-16 w-full object-cover rounded border border-gray-200">
                                    @if(isset($room) && isset($room->photos[4]))
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="deletePhoto({{ json_encode($room->photos[4]) }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @else
                                    <button type="button" class="absolute bottom-0 right-0 bg-red-500 text-white rounded-bl-lg p-1 text-xs transition duration-300 opacity-100" style="z-index: 50; padding: 6px; font-size: 0.85rem;" onclick="resetFileInput('photo5', 'photoPreview5')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            @error('photo1')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @error('photo2')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @error('photo3')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @error('photo4')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @error('photo5')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Menambahkan field hidden untuk menyimpan data foto yang dihapus -->
                    <input type="hidden" id="deleted_photos" name="deleted_photos" value="">

                    {{-- <!-- Bagian upload lama disembunyikan -->
                    <div class="hidden">
                        <label for="photos" class="block text-sm font-medium text-gray-700 mb-2">Foto Kamar (Lama)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition duration-300 text-center relative" id="upload-container">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-cloud-upload-alt text-3xl text-blue-500 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700 mb-1">Klik atau seret foto ke sini</p>
                                <p class="text-xs text-gray-500">Maksimal 5 foto (format: jpg, png, jpeg)</p>
                            </div>
                            <input type="file" id="photos" name="photos[]" multiple accept="image/jpeg,image/png,image/jpg" class="absolute top-0 left-0 w-full h-full opacity-0 cursor-pointer z-10">
                        </div>
                    </div>

                    <!-- Preview container lama disembunyikan -->
                    <div id="photoPreviewContainer" class="hidden mb-6">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Preview Foto Upload</h4>
                        <div id="photoPreview" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                    </div> --}}

                    <div class="mb-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Internal</label>
                        <textarea id="notes" name="notes" rows="2" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $room->notes ?? old('notes') }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Catatan ini hanya akan terlihat oleh admin</p>
                        @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="reset" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 mr-3">
                        Reset
                    </button>
                    <button type="button" id="submitButton" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700">
                        {{ isset($room) ? 'Perbarui Kamar' : 'Simpan Kamar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Link ke CSS dan JS -->
    <link rel="stylesheet" href="{{ asset('css/manage-room.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/manage-room.js') }}" defer></script>

    <!-- Meta untuk CSRF token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Script untuk menampilkan flash message jika ada -->
    @if(session('success') || session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
    @endif
@endsection

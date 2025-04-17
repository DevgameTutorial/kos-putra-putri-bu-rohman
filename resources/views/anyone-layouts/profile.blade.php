@extends('layouts.sidebar')

@section('container')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-blue-700 mb-6 border-b pb-3">
            @if(isset($viewOnly) && $viewOnly)
                Profil Pengguna: {{ $user->fullname }}
            @else
                Profil Pengguna
            @endif
        </h1>

        <div class="flex space-x-3">
            @if(isset($viewOnly) && $viewOnly)
                <a href="{{ route('profile.print', ['userId' => $user->id]) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
                    <i class="fas fa-print mr-2"></i> Cetak
                </a>
                <a href="{{ url()->previous() }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            @else
                <a href="{{ route('profile.print', ['userId' => Auth::id()]) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
                    <i class="fas fa-print mr-2"></i> Cetak
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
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

    @if(isset($viewOnly) && $viewOnly)
        <div class="flex flex-col md:flex-row gap-6 profile-form-container">
            <div class="md:w-1/3 profile-sidebar">
                <div class="mb-6">
                    <div class="mb-3 text-center profile-photo-container">
                        <div class="w-32 h-32 mx-auto rounded-full bg-blue-500 flex items-center justify-center text-white text-4xl font-bold overflow-hidden">
                            @if($user->profile && $user->profile->profile_picture)
                                <img src="{{ asset($user->profile->profile_picture) }}" alt="Foto Profil" class="w-full h-full object-cover cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto Profil {{ $user->fullname }}')">
                            @else
                                {{ substr($user->fullname ?? 'User', 0, 1) }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                    <p class="text-gray-700 font-medium bg-gray-100 p-2 rounded-md">
                        @if($user->grant_access == 'penghuni kos')
                            <span class="text-green-600"><i class="fas fa-home mr-1"></i> Penghuni Kos</span>
                        @elseif($user->grant_access == 'admin')
                            <span class="text-purple-600"><i class="fas fa-user-cog mr-1"></i> Admin</span>
                        @elseif($user->grant_access == 'superadmin')
                            <span class="text-red-600"><i class="fas fa-user-shield mr-1"></i> Super Admin</span>
                        @else
                            <span class="text-blue-600"><i class="fas fa-user mr-1"></i> Pengguna Umum</span>
                        @endif
                    </p>
                </div>

                @if($user->grant_access == 'penghuni kos')
                <div class="mb-6">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Nomor Kamar</label>
                    <p class="text-gray-700 font-medium bg-gray-100 p-2 rounded-md">
                        @php
                            $activeRoom = $user->residentHistory()
                                ->where('status', 'aktif')
                                ->whereNull('move_out_date')
                                ->with('room')
                                ->first();
                        @endphp

                        @if($activeRoom && $activeRoom->room)
                            {{ $activeRoom->room->room_number }}
                            <small class="block text-xs text-gray-500 mt-1">
                                Ditempati sejak: {{ \Carbon\Carbon::parse($activeRoom->move_in_date)->format('d F Y') }}
                            </small>
                        @else
                            Belum ditentukan
                        @endif
                    </p>
                </div>
                @endif
            </div>

            <div class="md:w-2/3 profile-main-content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->fullname }}</p>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->phone_number }}</p>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <p class="bg-gray-100 p-2 rounded-md">
                            @if(!$user->profile || !$user->profile->gender)
                                Belum diisi
                            @elseif($user->profile->gender == 'laki-laki')
                                Laki-laki
                            @elseif($user->profile->gender == 'perempuan')
                                Perempuan
                            @else
                                {{ $user->profile->gender }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Alamat Asal</label>
                    <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->address ?? 'Belum diisi' }}</p>
                </div>

                @if($user->grant_access != 'pengguna biasa')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nomor KTP</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->id_card_number ?? 'Belum diisi' }}</p>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Tanggal Lahir</label>
                        <p class="bg-gray-100 p-2 rounded-md">
                            {{ $user->profile && $user->profile->birth_date ? $user->profile->birth_date->format('d F Y') : 'Belum diisi' }}
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Foto KTP</label>
                    @if($user->profile && $user->profile->id_card_photo)
                        <div class="my-2">
                            <img src="{{ asset($user->profile->id_card_photo) }}" alt="Foto KTP" class="h-24 object-cover rounded-md cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto KTP {{ $user->fullname }}')">
                        </div>
                    @else
                        <p class="bg-gray-100 p-2 rounded-md">Belum diunggah</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nomor KK</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->family_card_number ?? 'Belum diisi' }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Foto KK</label>
                    @if($user->profile && $user->profile->family_card_photo)
                        <div class="my-2">
                            <img src="{{ asset($user->profile->family_card_photo) }}" alt="Foto KK" class="h-24 object-cover rounded-md cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto KK {{ $user->fullname }}')">
                        </div>
                    @else
                        <p class="bg-gray-100 p-2 rounded-md">Belum diunggah</p>
                    @endif
                </div>

                <h3 class="text-lg font-semibold mt-8 mb-4 border-b pb-2">Kontak Darurat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nama Kontak Darurat</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->emergency_name ?: 'Belum diisi' }}</p>
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon Darurat</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->emergency_phone ?: 'Belum diisi' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Hubungan Keluarga</label>
                        <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->emergency_relationship ?: 'Belum diisi' }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Alamat Kontak Darurat</label>
                    <p class="bg-gray-100 p-2 rounded-md">{{ $user->profile->emergency_address ?: 'Belum diisi' }}</p>
                </div>
                @endif
            </div>
        </div>
    @else
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col md:flex-row gap-6 profile-form-container">
                <div class="md:w-1/3 profile-sidebar">
                    <div class="mb-6">
                        <div class="mb-3 text-center profile-photo-container">
                            <div class="w-32 h-32 mx-auto rounded-full bg-blue-500 flex items-center justify-center text-white text-4xl font-bold overflow-hidden">
                                @if(Auth::user()->profile && Auth::user()->profile->profile_picture)
                                    <img src="{{ asset(Auth::user()->profile->profile_picture) }}" alt="Foto Profil" class="w-full h-full object-cover cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto Profil Saya')">
                                @else
                                    {{ substr(Auth::user()->fullname ?? 'User', 0, 1) }}
                                @endif
                            </div>
                        </div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Foto Profil</label>
                        <div class="file-input-container w-full">
                            <input type="file" name="profile_picture" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="file-input-button w-full text-center">Pilih File</div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB</p>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                        <p class="text-gray-700 font-medium bg-gray-100 p-2 rounded-md">
                            @if(Auth::user()->grant_access == 'penghuni kos')
                                <span class="text-green-600"><i class="fas fa-home mr-1"></i> Penghuni Kos</span>
                            @elseif(Auth::user()->grant_access == 'admin')
                                <span class="text-purple-600"><i class="fas fa-user-cog mr-1"></i> Admin</span>
                            @elseif(Auth::user()->grant_access == 'superadmin')
                                <span class="text-red-600"><i class="fas fa-user-shield mr-1"></i> Super Admin</span>
                            @else
                                <span class="text-blue-600"><i class="fas fa-user mr-1"></i> Pengguna Umum</span>
                            @endif
                        </p>
                    </div>

                    @if(Auth::user()->grant_access == 'penghuni kos')
                    <div class="mb-6">
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nomor Kamar</label>
                        <p class="text-gray-700 font-medium bg-gray-100 p-2 rounded-md">
                            @php
                                $activeRoom = Auth::user()->residentHistory()
                                    ->where('status', 'aktif')
                                    ->whereNull('move_out_date')
                                    ->with('room')
                                    ->first();
                            @endphp

                            @if($activeRoom && $activeRoom->room)
                                {{ $activeRoom->room->room_number }}
                                <small class="block text-xs text-gray-500 mt-1">
                                    Ditempati sejak: {{ \Carbon\Carbon::parse($activeRoom->move_in_date)->format('d F Y') }}
                                </small>
                            @else
                                Belum ditentukan
                            @endif
                        </p>
                    </div>
                    @endif
                </div>

                <div class="md:w-2/3 profile-main-content">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="fullname" class="block mb-1 text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="fullname" name="fullname" value="{{ old('fullname', Auth::user()->fullname ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label for="email" class="block mb-1 text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon <span class="text-red-500">*</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone_number ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label for="gender" class="block mb-1 text-sm font-medium text-gray-700">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select id="gender" name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="laki-laki" {{ old('gender', Auth::user()->profile->gender ?? '') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="perempuan" {{ old('gender', Auth::user()->profile->gender ?? '') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block mb-1 text-sm font-medium text-gray-700">Alamat Asal <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('address', Auth::user()->profile->address ?? '') }}</textarea>
                    </div>

                    @if(Auth::user()->grant_access != 'pengguna biasa')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="id_card_number" class="block mb-1 text-sm font-medium text-gray-700">Nomor KTP <span class="text-red-500">*</span></label>
                            <input type="text" id="id_card_number" name="id_card_number" value="{{ old('id_card_number', Auth::user()->profile->id_card_number ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label for="birth_date" class="block mb-1 text-sm font-medium text-gray-700">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', Auth::user()->profile->birth_date ? Auth::user()->profile->birth_date->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="id_card_photo" class="block mb-1 text-sm font-medium text-gray-700">Foto KTP</label>
                        @if(Auth::user()->profile && Auth::user()->profile->id_card_photo)
                            <div class="my-2">
                                <img src="{{ asset(Auth::user()->profile->id_card_photo) }}" alt="Foto KTP" class="h-16 object-cover rounded-md cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto KTP Saya')">
                            </div>
                        @endif
                        <div class="file-input-container w-full">
                            <input type="file" id="id_card_photo" name="id_card_photo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="file-input-button w-full text-center">Pilih File</div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="family_card_number" class="block mb-1 text-sm font-medium text-gray-700">Nomor KK <span class="text-red-500">*</span></label>
                            <input type="text" id="family_card_number" name="family_card_number" value="{{ old('family_card_number', Auth::user()->profile->family_card_number ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="family_card_photo" class="block mb-1 text-sm font-medium text-gray-700">Foto KK</label>
                        @if(Auth::user()->profile && Auth::user()->profile->family_card_photo)
                            <div class="my-2">
                                <img src="{{ asset(Auth::user()->profile->family_card_photo) }}" alt="Foto KK" class="h-16 object-cover rounded-md cursor-pointer hover:opacity-90" onclick="openImageModal(this.src, 'Foto KK Saya')">
                            </div>
                        @endif
                        <div class="file-input-container w-full">
                            <input type="file" id="family_card_photo" name="family_card_photo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div class="file-input-button w-full text-center">Pilih File</div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB</p>
                    </div>

                    <h3 class="text-lg font-semibold mt-8 mb-4 border-b pb-2">Kontak Darurat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="emergency_name" class="block mb-1 text-sm font-medium text-gray-700">Nama Kontak Darurat</label>
                            <input type="text" id="emergency_name" name="emergency_name" value="{{ old('emergency_name', Auth::user()->profile->emergency_name ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="emergency_phone" class="block mb-1 text-sm font-medium text-gray-700">Nomor Telepon Darurat</label>
                            <input type="text" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone', Auth::user()->profile->emergency_phone ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="emergency_relationship" class="block mb-1 text-sm font-medium text-gray-700">Hubungan Keluarga</label>
                            <select id="emergency_relationship" name="emergency_relationship" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Hubungan</option>
                                <option value="orangtua" {{ old('emergency_relationship', Auth::user()->profile->emergency_relationship ?? '') == 'orangtua' ? 'selected' : '' }}>Orang Tua</option>
                                <option value="saudara" {{ old('emergency_relationship', Auth::user()->profile->emergency_relationship ?? '') == 'saudara' ? 'selected' : '' }}>Saudara</option>
                                <option value="suami/istri" {{ old('emergency_relationship', Auth::user()->profile->emergency_relationship ?? '') == 'suami/istri' ? 'selected' : '' }}>Suami/Istri</option>
                                <option value="kerabat" {{ old('emergency_relationship', Auth::user()->profile->emergency_relationship ?? '') == 'kerabat' ? 'selected' : '' }}>Kerabat</option>
                                <option value="lainnya" {{ old('emergency_relationship', Auth::user()->profile->emergency_relationship ?? '') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="emergency_address" class="block mb-1 text-sm font-medium text-gray-700">Alamat Kontak Darurat</label>
                        <textarea id="emergency_address" name="emergency_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('emergency_address', Auth::user()->profile->emergency_address ?? '') }}</textarea>
                    </div>
                    @endif

                    <h3 class="text-lg font-semibold mt-8 mb-4 border-b pb-2">Ubah Password</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="current_password" class="block mb-1 text-sm font-medium text-gray-700">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="new_password" class="block mb-1 text-sm font-medium text-gray-700">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="new_password_confirmation" class="block mb-1 text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>

<!-- Modal untuk menampilkan gambar yang diperbesar -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50 p-4">
    <div class="relative max-w-4xl w-full">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 id="imageModalTitle" class="text-lg font-semibold text-gray-800"></h3>
                <button type="button" onclick="closeImageModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 bg-gray-100 flex justify-center">
                <img id="modalImage" src="" alt="Gambar Diperbesar" class="max-h-[70vh] max-w-full object-contain">
            </div>
        </div>
    </div>
</div>

<!-- Include profile CSS and JS -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<script src="{{ asset('js/profile.js') }}"></script>

@endsection

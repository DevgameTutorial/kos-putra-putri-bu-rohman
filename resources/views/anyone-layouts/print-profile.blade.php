{{--
    Template ini hanya sebagai referensi yang bisa digunakan untuk pengembangan lanjutan
    Saat ini, fitur cetak menggunakan FPDF yang tidak menggunakan template blade ini
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil {{ $user->fullname }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12pt;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .title {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .data-row {
            margin-bottom: 5px;
        }
        .data-row .label {
            display: inline-block;
            width: 200px;
            vertical-align: top;
        }
        .data-row .separator {
            display: inline-block;
            width: 10px;
            text-align: center;
        }
        .data-row .value {
            display: inline-block;
            vertical-align: top;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-style: italic;
            font-size: 10pt;
        }
        .profile-photo {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            border: 1px solid #ddd;
            border-radius: 50%;
            overflow: hidden;
        }
        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-initial {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background-color: #4a86e8;
            color: white;
            font-size: 50px;
            line-height: 100px;
            text-align: center;
        }
        .id-card-image {
            max-width: 100%;
            max-height: 250px;
            margin-top: 10px;
            border: 1px solid #ddd;
        }
        .profile-section {
            margin-bottom: 30px;
        }
        .profile-photo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .page {
            page-break-after: always;
        }
        .last-page {
            page-break-after: avoid;
        }
        @media print {
            body {
                padding: 0;
                margin: 15mm 15mm 15mm 15mm;
            }
        }
    </style>
</head>
<body>
    <!-- HALAMAN 1: DATA PRIBADI -->
    <div class="page">
        <div class="header">
            <div class="title">INFORMASI PROFIL PENGHUNI</div>
            <div class="subtitle">KOS PUTRA PUTRI BU ROHMAN</div>
        </div>

        <div class="profile-photo-container">
            @if($user->profile && $user->profile->profile_picture)
                <div class="profile-photo">
                    <img src="{{ public_path($user->profile->profile_picture) }}" alt="Foto Profil">
                </div>
            @else
                <div class="profile-initial">
                    {{ substr($user->fullname ?? 'U', 0, 1) }}
                </div>
            @endif
        </div>

        <div class="profile-section">
            <div class="section-title">Data Pribadi:</div>
            <div class="data-row">
                <div class="label">Nama Lengkap</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->fullname }}</div>
            </div>
            <div class="data-row">
                <div class="label">Email</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->email }}</div>
            </div>
            <div class="data-row">
                <div class="label">Nomor Telepon</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->phone_number }}</div>
            </div>
            <div class="data-row">
                <div class="label">Jenis Kelamin</div>
                <div class="separator">:</div>
                <div class="value">
                    @if(!$user->profile || !$user->profile->gender)
                        Belum diisi
                    @elseif($user->profile->gender == 'laki-laki')
                        Laki-laki
                    @elseif($user->profile->gender == 'perempuan')
                        Perempuan
                    @else
                        {{ $user->profile->gender }}
                    @endif
                </div>
            </div>
            <div class="data-row">
                <div class="label">Alamat Asal</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->address ?? 'Belum diisi' }}</div>
            </div>
        </div>

        @if($user->grant_access != 'pengguna biasa')
        <div class="profile-section">
            <div class="section-title">Data Identitas:</div>
            <div class="data-row">
                <div class="label">Nomor KTP</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->id_card_number ?? 'Belum diisi' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Tanggal Lahir</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile && $user->profile->birth_date ? $user->profile->birth_date->format('d F Y') : 'Belum diisi' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Nomor KK</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->family_card_number ?? 'Belum diisi' }}</div>
            </div>
        </div>
        @endif

        @if($user->grant_access == 'penghuni kos')
        @php
            $activeRoom = $user->residentHistory()
                ->where('status', 'aktif')
                ->whereNull('move_out_date')
                ->with('room')
                ->first();
        @endphp
        @if($activeRoom && $activeRoom->room)
        <div class="profile-section">
            <div class="section-title">Informasi Kamar:</div>
            <div class="data-row">
                <div class="label">Nomor Kamar</div>
                <div class="separator">:</div>
                <div class="value">{{ $activeRoom->room->room_number }}</div>
            </div>
            <div class="data-row">
                <div class="label">Ditempati sejak</div>
                <div class="separator">:</div>
                <div class="value">{{ \Carbon\Carbon::parse($activeRoom->move_in_date)->format('d F Y') }}</div>
            </div>
        </div>
        @endif
        @endif

        @if($user->profile && ($user->profile->emergency_name || $user->profile->emergency_phone))
        <div class="profile-section">
            <div class="section-title">Kontak Darurat:</div>
            <div class="data-row">
                <div class="label">Nama Kontak Darurat</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->emergency_name ?: 'Belum diisi' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Nomor Telepon Darurat</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->emergency_phone ?: 'Belum diisi' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Hubungan Keluarga</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->emergency_relationship ?: 'Belum diisi' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Alamat Kontak Darurat</div>
                <div class="separator">:</div>
                <div class="value">{{ $user->profile->emergency_address ?: 'Belum diisi' }}</div>
            </div>
        </div>
        @endif

        <div class="footer">
            Dicetak pada: {{ date('d/m/Y H:i:s') }}
        </div>
    </div>

    <!-- KTP di halaman terpisah -->
    @if($user->grant_access != 'pengguna biasa' && $user->profile && $user->profile->id_card_photo)
    <div class="page">
        <div class="header">
            <div class="title">KARTU TANDA PENDUDUK (KTP)</div>
            <div class="subtitle">{{ $user->fullname }}</div>
        </div>

        <div class="section-title">Data KTP:</div>
        <div class="data-row">
            <div class="label">Nomor KTP</div>
            <div class="separator">:</div>
            <div class="value">{{ $user->profile->id_card_number ?? 'Belum diisi' }}</div>
        </div>

        <div style="text-align: center; margin: 20px 0;">
            <img src="{{ public_path($user->profile->id_card_photo) }}" alt="Foto KTP" class="id-card-image">
        </div>

        <div class="footer">
            Dicetak pada: {{ date('d/m/Y H:i:s') }}
        </div>
    </div>
    @endif

    <!-- KK di halaman terpisah -->
    @if($user->grant_access != 'pengguna biasa' && $user->profile && $user->profile->family_card_photo)
    <div class="last-page">
        <div class="header">
            <div class="title">KARTU KELUARGA (KK)</div>
            <div class="subtitle">{{ $user->fullname }}</div>
        </div>

        <div class="section-title">Data KK:</div>
        <div class="data-row">
            <div class="label">Nomor KK</div>
            <div class="separator">:</div>
            <div class="value">{{ $user->profile->family_card_number ?? 'Belum diisi' }}</div>
        </div>

        <div style="text-align: center; margin: 20px 0;">
            <img src="{{ public_path($user->profile->family_card_photo) }}" alt="Foto KK" class="id-card-image">
        </div>

        <div class="footer">
            Dicetak pada: {{ date('d/m/Y H:i:s') }}
        </div>
    </div>
    @endif
</body>
</html>
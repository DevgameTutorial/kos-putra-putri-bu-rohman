<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna yang sedang login
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Pastikan user memiliki profile
        $user = Auth::user();
        $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);

        return view('anyone-layouts.profile', compact('profile'));
    }

    /**
     * Menampilkan halaman profil pengguna lain (untuk admin)
     *
     * @param  int  $userId
     * @return \Illuminate\View\View
     */
    public function viewUserProfile($userId)
    {
        // Cek apakah yang mengakses adalah admin
        if (Auth::user()->grant_access != 'admin' && Auth::user()->grant_access != 'superadmin') {
            return redirect()->route('profile')->with('error', 'Anda tidak memiliki akses untuk melihat profil pengguna lain');
        }

        // Cari user yang ingin dilihat
        $user = User::with('profile')->findOrFail($userId);
        $profile = $user->profile ?? UserProfile::firstOrCreate(['user_id' => $userId]);

        // Ubah flag untuk menunjukkan bahwa ini adalah profil orang lain (view only)
        $viewOnly = true;

        return view('anyone-layouts.profile', compact('user', 'profile', 'viewOnly'));
    }

    /**
     * Memperbarui profil pengguna
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Set aturan validasi berdasarkan jenis akses
        $rules = [
            'fullname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'required|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gender' => 'required|string|in:laki-laki,perempuan',
            'address' => 'required|string',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ];

        // Tambahkan validasi untuk pengguna dengan akses lebih
        if ($user->grant_access != 'pengguna biasa') {
            $additionalRules = [
                'birth_date' => 'required|date',
                'id_card_number' => 'required|string|max:20',
                'id_card_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'family_card_number' => 'required|string|max:20',
                'family_card_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'emergency_name' => 'nullable|string|max:255',
                'emergency_phone' => 'nullable|string|max:20',
                'emergency_relationship' => 'nullable|string|max:50',
                'emergency_address' => 'nullable|string',
            ];

            $rules = array_merge($rules, $additionalRules);
        }

        // Validasi data input
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Perbarui informasi dasar user
        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone_number = $request->phone;

        // Cari atau buat profil user
        $userProfile = UserProfile::firstOrCreate(['user_id' => $user->id]);

        // Update data profil user dasar
        $userProfile->gender = $request->gender;
        $userProfile->address = $request->address;

        // Pastikan direktori penyimpanan ada
        $this->ensureDirectoriesExist($user->uid);

        // Upload dan simpan foto profil jika ada
        if ($request->hasFile('profile_picture')) {
            // Hapus foto lama jika ada
            if ($userProfile->profile_picture && File::exists(public_path($userProfile->profile_picture))) {
                File::delete(public_path($userProfile->profile_picture));
            }

            // Simpan foto baru
            $profilePicturePath = $this->saveProfileImage($request->file('profile_picture'), $user->uid, 'user-photo', 'profile');
            $userProfile->profile_picture = $profilePicturePath;
        }

        // Update data tambahan untuk pengguna dengan akses lebih
        if ($user->grant_access != 'pengguna biasa') {
            $userProfile->birth_date = $request->birth_date;
            $userProfile->id_card_number = $request->id_card_number;
            $userProfile->family_card_number = $request->family_card_number;
            $userProfile->emergency_name = $request->emergency_name;
            $userProfile->emergency_phone = $request->emergency_phone;
            $userProfile->emergency_relationship = $request->emergency_relationship;
            $userProfile->emergency_address = $request->emergency_address;

            // Upload dan simpan foto KTP jika ada
            if ($request->hasFile('id_card_photo')) {
                // Hapus foto lama jika ada
                if ($userProfile->id_card_photo && File::exists(public_path($userProfile->id_card_photo))) {
                    File::delete(public_path($userProfile->id_card_photo));
                }

                // Simpan foto baru
                $idCardPhotoPath = $this->saveProfileImage($request->file('id_card_photo'), $user->uid, 'user-card-identity', 'ktp');
                $userProfile->id_card_photo = $idCardPhotoPath;
            }

            // Upload dan simpan foto KK jika ada
            if ($request->hasFile('family_card_photo')) {
                // Hapus foto lama jika ada
                if ($userProfile->family_card_photo && File::exists(public_path($userProfile->family_card_photo))) {
                    File::delete(public_path($userProfile->family_card_photo));
                }

                // Simpan foto baru
                $familyCardPhotoPath = $this->saveProfileImage($request->file('family_card_photo'), $user->uid, 'user-family-card', 'kk');
                $userProfile->family_card_photo = $familyCardPhotoPath;
            }
        }

        // Update password jika diinputkan
        if ($request->filled('current_password') && $request->filled('new_password')) {
            // Verifikasi password saat ini
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                    ->withInput();
            }

            // Set password baru
            $user->password = Hash::make($request->new_password);
        }

        // Simpan perubahan
        $user->save();
        $userProfile->save();

        // Redirect dengan pesan sukses
        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * Memastikan direktori penyimpanan ada
     *
     * @param string $uid
     * @return void
     */
    private function ensureDirectoriesExist($uid)
    {
        // Buat direktori images jika belum ada
        $imagesPath = public_path('images');
        if (!File::exists($imagesPath)) {
            File::makeDirectory($imagesPath, 0755, true);
        }

        // Buat direktori user-profile jika belum ada
        $userProfilePath = $imagesPath . '/user-profile';
        if (!File::exists($userProfilePath)) {
            File::makeDirectory($userProfilePath, 0755, true);
        }

        // Buat direktori untuk uid pengguna jika belum ada
        $userUidPath = $userProfilePath . '/' . $uid;
        if (!File::exists($userUidPath)) {
            File::makeDirectory($userUidPath, 0755, true);
        }

        // Buat direktori untuk foto profil jika belum ada
        $userPhotoPath = $userUidPath . '/user-photo';
        if (!File::exists($userPhotoPath)) {
            File::makeDirectory($userPhotoPath, 0755, true);
        }

        // Buat direktori untuk foto KTP jika belum ada
        $userIdentityPath = $userUidPath . '/user-card-identity';
        if (!File::exists($userIdentityPath)) {
            File::makeDirectory($userIdentityPath, 0755, true);
        }

        // Buat direktori untuk foto KK jika belum ada
        $userFamilyCardPath = $userUidPath . '/user-family-card';
        if (!File::exists($userFamilyCardPath)) {
            File::makeDirectory($userFamilyCardPath, 0755, true);
        }
    }

    /**
     * Menyimpan gambar profil
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $uid
     * @param string $type
     * @param string $filename
     * @return string
     */
    private function saveProfileImage($file, $uid, $type, $filename)
    {
        // Dapatkan ekstensi file
        $extension = $file->getClientOriginalExtension();

        // Path relatif dan absolut untuk penyimpanan file
        $relativePath = 'images/user-profile/' . $uid . '/' . $type . '/' . $filename . '.' . $extension;
        $absolutePath = public_path($relativePath);

        // Simpan file
        $file->move(dirname($absolutePath), basename($absolutePath));

        return $relativePath;
    }

    /**
     * Mencetak informasi profil pengguna ke PDF
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function printProfile(Request $request, $userId = null)
    {
        // Jika userId tidak disediakan, gunakan ID pengguna yang sedang login
        if (!$userId) {
            $userId = Auth::id();
        } else {
            // Verifikasi apakah pengguna saat ini berhak melihat profil pengguna lain
            if (Auth::id() != $userId && Auth::user()->grant_access != 'admin' && Auth::user()->grant_access != 'superadmin') {
                return redirect()->route('profile')->with('error', 'Anda tidak memiliki akses untuk mencetak profil pengguna lain');
            }
        }

        // Cari user yang ingin dicetak
        $user = User::with('profile')->findOrFail($userId);

        // Jika user tidak ditemukan, redirect kembali dengan pesan error
        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan');
        }

        // Pastikan user memiliki profil
        $profile = $user->profile ?? UserProfile::firstOrCreate(['user_id' => $userId]);

        // Buat PDF menggunakan template Blade yang ada
        $pdf = PDF::loadView('anyone-layouts.print-profile', [
            'user' => $user,
            'profile' => $profile
        ]);

        // Set paper size dan orientation
        $pdf->setPaper('A4', 'portrait');

        // Download PDF dengan nama yang sesuai
        return $pdf->download('Profil_' . $user->fullname . '.pdf');
    }
}

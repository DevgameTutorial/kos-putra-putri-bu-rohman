<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('layouts.register');
    }

    public function register(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|min:3',
            'email' => 'required|string|email|unique:users',
            'phone_number' => 'required|string|min:10|max:15|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Email ini sudah digunakan.',
            'phone_number.unique' => 'Nomor telepon ini sudah digunakan.',
            'fullname.required' => 'Nama lengkap wajib diisi.',
            'fullname.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.min' => 'Nomor telepon minimal 10 digit.',
            'phone_number.max' => 'Nomor telepon maksimal 15 digit.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Pendaftaran gagal. Silakan periksa data yang Anda masukkan.');
        }

        try {
            // Buat UID 8 digit acak yang unik
            $uid = $this->generateUniqueUID();

            // Buat pengguna baru
            $user = User::create([
                'uid' => $uid,
                'fullname' => $request->fullname,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'password' => Hash::make($request->password),
                'grant_access' => 'pengguna biasa',
                'status' => 'aktif',
            ]);

            // Redirect dengan pesan sukses (tidak login otomatis)
            return redirect()->route('register')
                ->with('success', 'Pendaftaran akun telah berhasil, silahkan lanjutkan masuk menggunakan akun yang telah anda buat');
        } catch (\Exception $e) {
            // Tangkap error dan kirim pesan error
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Terjadi kesalahan saat mendaftarkan akun. Silakan coba lagi.');
        }
    }

    /**
     * Menghasilkan UID 8 digit yang unik
     */
    private function generateUniqueUID()
    {
        do {
            // Hasilkan 8 digit angka acak
            $uid = sprintf('%08d', mt_rand(0, 99999999));
        } while (User::where('uid', $uid)->exists()); // Periksa apakah UID sudah ada

        return $uid;
    }

    public function showLoginForm()
    {
        return view('layouts.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.'
        ]);

        // Mengambil nilai checkbox "remember me"
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Jika pengguna adalah penghuni kos, cek dan buat tagihan bulanan jika perlu
            if (Auth::user()->grant_access === 'penghuni kos') {
                $this->checkAndCreateMonthlyBills(Auth::user());
            }

            // Periksa jenis akses pengguna
            if (Auth::user()->grant_access === 'admin' || Auth::user()->grant_access === 'super admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk!');
            } elseif (Auth::user()->grant_access === 'penghuni kos') {
                return redirect()->route('resident.dashboard')->with('success', 'Berhasil masuk!');
            }

            // Untuk pengguna biasa
            return redirect()->route('guest.dashboard')->with('success', 'Berhasil masuk!');
        }

        return back()
            ->withInput($request->except('password'))
            ->with('error', 'Email atau password yang Anda masukkan salah.');
    }

    /**
     * Memeriksa dan membuat tagihan bulanan yang belum ada untuk penghuni kos
     *
     * @param \App\Models\User $user
     * @return void
     */
    private function checkAndCreateMonthlyBills($user)
    {
        // Cek apakah pengguna memiliki kamar yang sedang ditempati
        $roomResident = RoomResident::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->first();

        if (!$roomResident) {
            return; // Pengguna tidak memiliki kamar aktif
        }

        // Ambil tanggal mulai huni
        $moveInDate = Carbon::parse($roomResident->move_in_date);

        // Ambil tagihan bulanan terakhir
        $lastBill = ResidentMonthlyBill::where('room_resident_id', $roomResident->id)
            ->orderBy('billing_month', 'desc')
            ->first();

        // Tentukan tanggal awal untuk pembuatan tagihan
        $startDate = $lastBill ? Carbon::parse($lastBill->billing_month)->addMonth() : $moveInDate;

        // Tentukan tanggal akhir (bulan saat ini)
        $endDate = Carbon::now()->startOfMonth();

        // Jika tanggal awal lebih besar dari tanggal akhir, tidak perlu membuat tagihan baru
        if ($startDate > $endDate) {
            return;
        }

        // Loop dari tanggal awal hingga tanggal akhir, dengan interval bulanan
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            // Cek apakah tagihan untuk bulan ini sudah ada
            $existingBill = ResidentMonthlyBill::where('room_resident_id', $roomResident->id)
                ->whereYear('billing_month', $currentDate->year)
                ->whereMonth('billing_month', $currentDate->month)
                ->first();

            // Jika belum ada, buat tagihan baru
            if (!$existingBill) {
                ResidentMonthlyBill::create([
                    'room_resident_id' => $roomResident->id,
                    'billing_month' => $currentDate->format('Y-m-d'),
                    'total_amount' => $roomResident->monthly_price,
                    'paid_amount' => 0,
                    'status' => 'belum lunas'
                ]);
            }

            // Pindah ke bulan berikutnya
            $currentDate->addMonth();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

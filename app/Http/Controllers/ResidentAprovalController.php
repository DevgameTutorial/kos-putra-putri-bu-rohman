<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResidentApplication;
use App\Models\User;
use App\Models\RoomManagement;
use App\Models\RoomResident;
use App\Models\ResidentMonthlyBill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ResidentAprovalController extends Controller
{
    /**
     * Menampilkan halaman persetujuan penghuni kos
     */
    public function index(Request $request)
    {
        try {
            // Buat query dasar
            $query = ResidentApplication::with(['user']);

            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan rentang tanggal
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Filter berdasarkan pencarian (nama, email, nomor kamar)
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('room_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($userQuery) use ($search) {
                          $userQuery->where('fullname', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%")
                                   ->orWhere('phone_number', 'like', "%{$search}%");
                      });
                });
            }

            // Urutkan berdasarkan status (menunggu, disetujui, ditolak) dan tanggal
            $applications = $query->orderByRaw("CASE WHEN status = 'menunggu' THEN 1 WHEN status = 'disetujui' THEN 2 ELSE 3 END")
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();

            // Hitung jumlah pengajuan berdasarkan status
            $pendingApplicationsCount = ResidentApplication::where('status', 'menunggu')->count();
            $approvedApplicationsCount = ResidentApplication::where('status', 'disetujui')->count();
            $rejectedApplicationsCount = ResidentApplication::where('status', 'ditolak')->count();

            return view('admin-layouts.resident-aproval', [
                'applications' => $applications,
                'pendingApplicationsCount' => $pendingApplicationsCount,
                'approvedApplicationsCount' => $approvedApplicationsCount,
                'rejectedApplicationsCount' => $rejectedApplicationsCount
            ]);
        } catch (\Exception $e) {
            Log::error('Error pada halaman persetujuan penghuni: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data');
        }
    }

    /**
     * Menampilkan detail pengajuan penghuni
     */
    public function show($id)
    {
        try {
            // Cari pengajuan berdasarkan ID
            $application = ResidentApplication::findOrFail($id);

            // Ambil data user (dengan relasi profile)
            $user = User::with('profile')->findOrFail($application->user_id);

            // Ambil data kamar
            $room = RoomManagement::where('room_number', $application->room_number)->first();

            // Pastikan gambar bukti dapat diakses
            $conversationProof = $application->conversation_proof;
            $paymentProof = $application->payment_proof;

            // Jika conversation_proof dan payment_proof adalah string JSON, dekode menjadi array
            if (is_string($conversationProof)) {
                $application->conversation_proof = json_decode($conversationProof, true) ?? [];
            }

            if (is_string($paymentProof)) {
                $application->payment_proof = json_decode($paymentProof, true) ?? [];
            }

            // Untuk debugging
            Log::debug('Detail Aplikasi:', [
                'id' => $application->id,
                'user_id' => $application->user_id,
                'room_number' => $application->room_number,
                'status' => $application->status,
                'conversation_proof' => $application->conversation_proof,
                'payment_proof' => $application->payment_proof
            ]);

            // Return response JSON untuk AJAX
            return response()->json([
                'success' => true,
                'application' => $application,
                'user' => $user,
                'room' => $room
            ]);
        } catch (\Exception $e) {
            Log::error('Error saat mengambil detail pengajuan penghuni: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memproses pengajuan (menyetujui atau menolak)
     */
    public function process(Request $request)
    {
        try {
            // Validasi request
            $validated = $request->validate([
                'application_id' => 'required|integer|exists:resident_application,id',
                'action' => 'required|string|in:approve,reject',
                'admin_notes' => 'nullable|string|max:500'
            ], [
                'application_id.required' => 'ID pengajuan wajib diisi',
                'application_id.exists' => 'Pengajuan tidak ditemukan',
                'action.required' => 'Aksi wajib diisi',
                'action.in' => 'Aksi tidak valid',
                'admin_notes.max' => 'Catatan admin maksimal 500 karakter'
            ]);

            // Cari pengajuan berdasarkan ID
            $application = ResidentApplication::lockForUpdate()->findOrFail($validated['application_id']);

            // Mulai transaksi database
            DB::beginTransaction();

            // Pastikan pengajuan masih dalam status menunggu
            if ($application->status !== 'menunggu') {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan ini sudah diproses sebelumnya dengan status ' . ucfirst($application->status)
                ], 400);
            }

            // Ambil data user
            $user = User::findOrFail($application->user_id);

            // Proses berdasarkan aksi
            if ($validated['action'] === 'approve') {
                // Cari data kamar dan periksa ketersediaan
                $room = RoomManagement::where('room_number', $application->room_number)
                    ->lockForUpdate()
                    ->first();

                if (!$room) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Kamar dengan nomor ' . $application->room_number . ' tidak ditemukan.'
                    ], 404);
                }

                // Pastikan kamar masih tersedia
                if ($room->status !== 'tersedia') {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Kamar dengan nomor ' . $room->room_number . ' sudah terisi. Silakan tolak pengajuan ini dan beri tahu pengguna.'
                    ], 400);
                }

                // Ubah status aplikasi menjadi disetujui
                $application->status = 'disetujui';

                // Ubah status akses pengguna menjadi "penghuni kos"
                $user->grant_access = 'penghuni kos';
                $user->save();

                // Ubah status kamar menjadi "terisi"
                $room->status = 'terisi';
                $room->current_user_id = $user->id;
                $room->save();

                // Tambahkan pengguna ke tabel room_resident
                $roomResident = new RoomResident();
                $roomResident->user_id = $user->id;
                $roomResident->room_id = $room->id;
                $roomResident->move_in_date = now()->format('Y-m-d'); // Tanggal masuk hari ini
                $roomResident->monthly_price = $room->price;
                $roomResident->deposit = $room->deposit;
                $roomResident->status = 'aktif';
                $roomResident->save();

                // Tambahkan billing bulanan
                $billing = new ResidentMonthlyBill();
                $billing->room_resident_id = $roomResident->id;
                $billing->billing_month = now()->format('Y-m-d');
                $billing->total_amount = $room->price;

                // Cek metode pembayaran dari aplikasi
                if ($application->payment_method === 'deposit') {
                    // Jika deposit, maka paid_amount adalah deposit dan status belum lunas
                    $billing->paid_amount = $room->deposit;
                    $billing->status = 'belum lunas';
                } else if ($application->payment_method === 'lunas') {
                    // Jika lunas, maka paid_amount adalah harga penuh dan status lunas
                    $billing->paid_amount = $room->price;
                    $billing->status = 'lunas';
                }

                $billing->save();

                $message = 'Pengajuan penghuni kos berhasil disetujui.';
            } else {
                // Ubah status aplikasi menjadi ditolak
                $application->status = 'ditolak';
                $message = 'Pengajuan penghuni kos berhasil ditolak.';
            }

            // Update catatan admin dan tanggal pemrosesan
            $application->admin_notes = $validated['admin_notes'] ?? null;
            $application->processed_at = now();
            $application->processed_by = Auth::id();
            $application->save();

            // Commit transaksi
            DB::commit();

            // Log aktivitas
            Log::info('Pengajuan penghuni diproses: ', [
                'admin_id' => Auth::id(),
                'application_id' => $application->id,
                'action' => $validated['action'],
                'status' => $application->status
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'application' => $application
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tangani error validasi
            Log::warning('Validasi error saat memproses pengajuan: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Tangani error jika pengajuan atau user tidak ditemukan
            Log::warning('Data tidak ditemukan saat memproses pengajuan: ' . $e->getMessage());
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            // Tangani error lainnya
            Log::error('Error saat memproses pengajuan penghuni: ' . $e->getMessage());
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pengajuan: ' . $e->getMessage()
            ], 500);
        }
    }
}

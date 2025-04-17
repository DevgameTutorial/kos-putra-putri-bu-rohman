<?php

namespace App\Http\Controllers;

use App\Models\RoomManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomManagementController extends Controller
{
    /**
     * Menampilkan daftar semua kamar
     */
    public function index()
    {
        // Mengambil semua data kamar dari database
        $rooms = RoomManagement::all();

        return view('admin-layouts.room-management', compact('rooms'));
    }

    /**
     * Menghapus kamar berdasarkan ID
     */
    public function destroy($id)
    {
        try {
            $room = RoomManagement::findOrFail($id);

            // Hapus foto-foto kamar jika ada
            if (!empty($room->photos)) {
                foreach ($room->photos as $photo) {
                    if (file_exists(public_path($photo))) {
                        unlink(public_path($photo));
                    }
                }

                // Hapus direktori foto kamar jika ada
                $dirPath = public_path('images/room-management/' . $room->room_number);
                if (is_dir($dirPath)) {
                    $this->deleteDirectory($dirPath);
                }
            }

            // Hapus data kamar dari database
            $room->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kamar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus direktori dan seluruh isinya secara rekursif
     */
    private function deleteDirectory($dirPath)
    {
        if (!is_dir($dirPath)) {
            return false;
        }

        $files = array_diff(scandir($dirPath), ['.', '..']);

        foreach ($files as $file) {
            $path = $dirPath . '/' . $file;

            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } else {
                unlink($path);
            }
        }

        return rmdir($dirPath);
    }
}

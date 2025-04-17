<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;

class RoomListingController extends Controller
{
    /**
     * Menampilkan daftar kamar yang tersedia untuk pengguna.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua kamar, urutkan berdasarkan nomor kamar dari yang terkecil
        $rooms = RoomManagement::orderBy('room_number', 'asc')->get();

        return view('anyone-layouts.room-listing', compact('rooms'));
    }

    /**
     * Menampilkan detail kamar berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $room = RoomManagement::findOrFail($id);
        return view('anyone-layouts.room-detail', compact('room'));
    }
}

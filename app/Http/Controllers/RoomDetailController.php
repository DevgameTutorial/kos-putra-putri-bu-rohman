<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;

class RoomDetailController extends Controller
{
    /**
     * Menampilkan detail kamar berdasarkan ID
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Ambil data kamar berdasarkan ID
        $room = RoomManagement::findOrFail($id);

        // Pastikan photos tersedia sebagai array
        if (empty($room->photos)) {
            $room->photos = [];
        }

        return view('anyone-layouts.room-detail', compact('room'));
    }
}

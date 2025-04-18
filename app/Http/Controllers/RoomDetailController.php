<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;
use App\Models\RoomResident;
use Illuminate\Support\Facades\Auth;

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

        // Jika kamar terisi, cari data penghuni yang aktif untuk ditampilkan bagi admin dan superadmin
        $activeResident = null;
        if ($room->status == 'terisi' && (Auth::check() && (Auth::user()->grant_access == 'admin' || Auth::user()->grant_access == 'superadmin'))) {
            $activeResident = RoomResident::where('room_id', $id)
                ->where('status', 'aktif')
                ->whereNull('move_out_date')
                ->with('user')
                ->first();
        }

        return view('anyone-layouts.room-detail', compact('room', 'activeResident'));
    }
}

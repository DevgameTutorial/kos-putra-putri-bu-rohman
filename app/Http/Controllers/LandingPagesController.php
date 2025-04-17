<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomManagement;

class LandingPagesController extends Controller
{
    public function index()
    {
        // Ambil semua data kamar dari database
        $rooms = RoomManagement::all();

        // Tampilkan view landing-pages dengan data kamar
        return view('layouts.landing-pages', compact('rooms'));
    }
}

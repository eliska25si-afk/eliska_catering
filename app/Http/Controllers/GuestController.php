<?php

namespace App\Http\Controllers;

use App\Models\MenuMakanan;
use App\Models\PaketCatering;

class GuestController extends Controller
{
    // Halaman utama (guest): daftar menu beserta gambar pertamanya
    public function home()
    {
        $menus = MenuMakanan::with('images')->latest()->get();
        $pakets = PaketCatering::with('images')->latest()->get();

        return view('guest.home', compact('menus', 'pakets'));
    }

    // Detail menu (guest): menampilkan SEMUA gambar dalam carousel
    public function show(MenuMakanan $menu)
    {
        $menu->load('images');

        return view('guest.show', compact('menu'));
    }

    // Detail paket (guest): semua gambar dalam carousel
    public function showPaket(PaketCatering $paket)
    {
        $paket->load('images');

        return view('guest.show-paket', compact('paket'));
    }
}


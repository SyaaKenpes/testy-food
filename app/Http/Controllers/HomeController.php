<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\CardMakanan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $makanans = Galeri::latest()
            ->take(8)
            ->get();

        $tentang = Profile::first();
        $cardMakanans = CardMakanan::where('is_active', 1)
            ->orderBy('urutan', 'asc')
            ->get();

        $mainBerita = Berita::where('status', 'published')
            ->where('is_featured', 1)
            ->first();

        $beritaPendukung = Berita::where('status', 'published')
            ->where('is_featured', 0)
            ->orderBy('urutan', 'asc')
            ->take(4)
            ->get();

        return view('welcome', compact('makanans', 'mainBerita', 'beritaPendukung', 'tentang', 'cardMakanans'));
    }
}
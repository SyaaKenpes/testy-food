<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;

class DashboardController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest('id')
            ->paginate(5, ['*'], 'galeri_page');

        $beritaTerbaru = Berita::where('status', 'published')
            ->latest('id')
            ->paginate(5, ['*'], 'berita_page');

        $pesans = Kontak::latest()
            ->paginate(5, ['*'], 'pesan_page');

        return view('admin.dashboard.index', compact('galeris', 'beritaTerbaru', 'pesans'));
    }
}
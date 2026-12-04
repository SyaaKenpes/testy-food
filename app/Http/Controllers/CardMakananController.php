<?php

namespace App\Http\Controllers;

use App\Models\CardMakanan;
use Illuminate\Http\Request;

class CardMakananController extends Controller
{
    public function index()
    {
        // Mengambil card makanan yang aktif dan diurutkan
        $cardMakanans = CardMakanan::where('is_active', 1)
                            ->orderBy('urutan', 'asc')
                            ->take(4)
                            ->get();

        return view('card_makanan', compact('card_makanans'));
    }
}
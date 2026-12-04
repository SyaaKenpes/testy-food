<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CardMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CardMakananController extends Controller
{
    public function index()
    {
        // Urutkan berdasarkan is_active (yang aktif di atas) lalu berdasarkan urutan
        $cards = CardMakanan::orderBy('is_active', 'desc')
                            ->orderBy('urutan', 'asc')
                            ->get();
                            
        return view('admin.card_makanan.index', compact('cards'));
    }

    public function create()
    {
        return view('admin.card_makanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'img' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'urutan' => 'required|integer|min:1|max:4', // Batasi urutan antara 1 sampai 4
        ]);

        $isActive = $request->has('is_active') ? 1 : 0;

        // Jika diaktifkan, cek batas maksimal 4 card aktif
        if ($isActive == 1) {
            $activeCount = CardMakanan::where('is_active', 1)->count();
            if ($activeCount >= 4) {
                return redirect()->back()->withInput()->with('error', 'Peringatan: Maksimal hanya 4 kartu yang boleh diaktifkan untuk ditampilkan di web publik!');
            }

            // Cek apakah nomor urutan sudah digunakan oleh card aktif lain
            $existingUrutan = CardMakanan::where('is_active', 1)->where('urutan', $request->urutan)->exists();
            if ($existingUrutan) {
                return redirect()->back()->withInput()->with('error', 'Peringatan: Nomor urutan ' . $request->urutan . ' sudah digunakan oleh menu aktif lain!');
            }
        }

        // Upload Gambar
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img/card'), $filename);

        CardMakanan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'img' => 'img/card/' . $filename,
            'is_active' => $isActive,
            // Jika tidak aktif, urutan bisa diset 0 atau sesuai input
            'urutan' => $isActive == 1 ? $request->urutan : 0, 
        ]);

        return redirect()->route('admin.card-makanan.index')->with('success', 'Card makanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $card = CardMakanan::findOrFail($id);
        return view('admin.card_makanan.edit', compact('card'));
    }

    public function update(Request $request, $id)
    {
        $card = CardMakanan::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'urutan' => 'required|integer|min:0|max:4',
        ]);

        $isActiveBaru = $request->has('is_active') ? 1 : 0;

        // Cek kuota jika dari nonaktif menjadi aktif
        if ($card->is_active == 0 && $isActiveBaru == 1) {
            $activeCount = CardMakanan::where('is_active', 1)->count();
            if ($activeCount >= 4) {
                return redirect()->back()->withInput()->with('error', 'Peringatan: Maksimal hanya 4 kartu yang boleh diaktifkan!');
            }
        }

        // Cek duplikasi urutan jika statusnya aktif
        if ($isActiveBaru == 1) {
            $existingUrutan = CardMakanan::where('is_active', 1)
                                ->where('urutan', $request->urutan)
                                ->where('id', '!=', $id)
                                ->exists();
            if ($existingUrutan) {
                return redirect()->back()->withInput()->with('error', 'Peringatan: Nomor urutan ' . $request->urutan . ' sudah digunakan oleh menu aktif lain!');
            }
        }

        // Proses gambar jika ada yang baru
        if ($request->hasFile('img')) {
            if (File::exists(public_path($card->img))) {
                File::delete(public_path($card->img));
            }
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/card'), $filename);
            $card->img = 'img/card/' . $filename;
        }

        $card->judul = $request->judul;
        $card->deskripsi = $request->deskripsi;
        $card->is_active = $isActiveBaru;
        $card->urutan = $isActiveBaru == 1 ? $request->urutan : 0; // Jika nonaktif, urutan otomatis jadi 0
        $card->save();

        return redirect()->route('admin.card-makanan.index')->with('success', 'Card makanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $card = CardMakanan::findOrFail($id);
        if (File::exists(public_path($card->img))) {
            File::delete(public_path($card->img));
        }
        $card->delete();

        return redirect()->route('admin.card-makanan.index')->with('success', 'Card makanan berhasil dihapus!');
    }
}       
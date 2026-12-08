<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class TentangController extends Controller
{
    // Menampilkan halaman edit tentang kami
    public function index()
    {
        // Mengambil data profil pertama
        $tentang = Profile::first();
        return view('admin.tentang', compact('tentang'));
    }

    // Memperbarui data tentang kami (Tanpa Upload Gambar)
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $tentang = Profile::findOrFail($id);

        // Hanya memperbarui data judul dan deskripsi
        $tentang->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.tentang.index')->with('success', 'Halaman Tentang Kami berhasil diperbarui!');
    }
}
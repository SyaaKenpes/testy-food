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
        $tentang = Profile::first();
        return view('admin.tentang', compact('tentang'));
    }

    // Memperbarui data tentang kami (Tanpa Upload Gambar)
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'visi_deskripsi' => 'nullable|string',
            'misi_deskripsi' => 'nullable|string',
        ]);

        $tentang = Profile::findOrFail($id);

        $tentang->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'visi_deskripsi' => $validated['visi_deskripsi'] ?? null,
            'misi_deskripsi' => $validated['misi_deskripsi'] ?? null,
        ]);

        return redirect()->route('admin.tentang.index')
            ->with('success', 'Halaman Tentang Kami berhasil diperbarui!');
    }
}
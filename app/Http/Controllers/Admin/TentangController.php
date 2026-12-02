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

    // Memperbarui data tentang kami
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $tentang = Profile::findOrFail($id);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika admin mengupload gambar baru
        if ($request->hasFile('img')) {
            if ($tentang->img && file_exists(public_path($tentang->img))) {
                unlink(public_path($tentang->img));
            }

            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/tentang'), $filename);
            $data['img'] = 'img/tentang/' . $filename;
        }

        $tentang->update($data);

        return redirect()->route('admin.tentang.index')->with('success', 'Halaman Tentang Kami berhasil diperbarui!');
    }
}
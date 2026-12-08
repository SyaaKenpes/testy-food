<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class TentangApiController extends Controller
{
    /**
     * Menampilkan data tentang kami untuk admin
     */
    public function index()
    {
        $tentang = Profile::first();

        if (!$tentang) {
            return response()->json([
                'success' => false,
                'message' => 'Data profil Tentang Kami belum tersedia.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data Tentang Kami',
            'data' => $tentang
        ], 200);
    }

    /**
     * Mengedit / memperbarui data tentang kami
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $tentang = Profile::find($id);

        if (!$tentang) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        $tentang->update([
            'judul' => $request->filled('judul') ? $request->judul : $tentang->judul,
            'deskripsi' => $request->filled('deskripsi') ? $request->deskripsi : $tentang->deskripsi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Halaman Tentang Kami berhasil diperbarui!',
            'data' => $tentang
        ], 200);
    }
}
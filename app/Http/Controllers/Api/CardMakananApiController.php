<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CardMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CardMakananApiController extends Controller
{
    /**
     * Menampilkan daftar semua card makanan (Read - List)
     */
    public function index()
    {
        $cards = CardMakanan::orderBy('is_active', 'desc')
                            ->orderBy('urutan', 'asc')
                            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data card makanan',
            'data' => $cards
        ], 200);
    }

    /**
     * Menambah card makanan baru (Create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'img' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'urutan' => 'required|integer|min:1|max:4',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active') ? 1 : 0;

        if ($isActive === 1) {
            $activeCount = CardMakanan::where('is_active', 1)->count();
            if ($activeCount >= 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peringatan: Maksimal hanya 4 kartu yang boleh diaktifkan!',
                ], 422);
            }

            $existingUrutan = CardMakanan::where('is_active', 1)
                                ->where('urutan', $validated['urutan'])
                                ->exists();
            if ($existingUrutan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peringatan: Nomor urutan ' . $validated['urutan'] . ' sudah digunakan oleh menu aktif lain!',
                ], 422);
            }
        }

        $destinationPath = public_path('img/card');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($destinationPath, $filename);

        $card = CardMakanan::create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'img' => 'img/card/' . $filename,
            'is_active' => $isActive,
            'urutan' => $isActive === 1 ? $validated['urutan'] : 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Card makanan berhasil ditambahkan!',
            'data' => $card
        ], 201);
    }

    /**
     * Menampilkan detail satu card makanan (Read - Detail)
     */
    public function show($id)
    {
        $card = CardMakanan::find($id);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Card makanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail card makanan ditemukan',
            'data' => $card
        ], 200);
    }

    /**
     * Memperbarui card makanan (Update)
     */
    public function update(Request $request, $id)
    {
        $card = CardMakanan::find($id);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Card makanan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'urutan' => 'required|integer|min:0|max:4',
            'is_active' => 'nullable|boolean',
        ]);

        $isActiveBaru = $request->has('is_active')
            ? ($request->boolean('is_active') ? 1 : 0)
            : (int) $card->is_active;

        if ((int) $card->is_active === 0 && $isActiveBaru === 1) {
            $activeCount = CardMakanan::where('is_active', 1)->count();
            if ($activeCount >= 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peringatan: Maksimal hanya 4 kartu yang boleh diaktifkan!',
                ], 422);
            }
        }

        if ($isActiveBaru === 1) {
            $existingUrutan = CardMakanan::where('is_active', 1)
                                ->where('urutan', $validated['urutan'])
                                ->where('id', '!=', $id)
                                ->exists();
            if ($existingUrutan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peringatan: Nomor urutan ' . $validated['urutan'] . ' sudah digunakan oleh menu aktif lain!',
                ], 422);
            }
        }

        if ($request->hasFile('img')) {
            if ($card->img && File::exists(public_path($card->img))) {
                File::delete(public_path($card->img));
            }

            $destinationPath = public_path('img/card');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
            $card->img = 'img/card/' . $filename;
        }

        $card->judul = $validated['judul'];
        $card->deskripsi = $validated['deskripsi'];
        $card->is_active = $isActiveBaru;
        $card->urutan = $isActiveBaru === 1 ? $validated['urutan'] : 0;
        $card->save();

        return response()->json([
            'success' => true,
            'message' => 'Card makanan berhasil diperbarui!',
            'data' => $card
        ], 200);
    }

    /**
     * Menghapus card makanan (Delete)
     */
    public function destroy($id)
    {
        $card = CardMakanan::find($id);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Card makanan tidak ditemukan.',
            ], 404);
        }

        if ($card->img && File::exists(public_path($card->img))) {
            File::delete(public_path($card->img));
        }

        $card->delete();

        return response()->json([
            'success' => true,
            'message' => 'Card makanan berhasil dihapus!',
        ], 200);
    }
}
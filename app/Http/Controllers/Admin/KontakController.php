<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontaks = Kontak::latest()->get();

        return view('admin.kontak.index', compact('kontaks'));
    }

    public function baca($id)
    {
        $kontak = Kontak::findOrFail($id);

        if (!$kontak->is_read) {
            $kontak->update(['is_read' => 1]);
        }

        return response()->json([
            'id' => $kontak->id,
            'nama' => $kontak->nama,
            'email' => $kontak->email,
            'subject' => $kontak->subject,
            'pesan' => $kontak->pesan,
            'tanggal' => $kontak->created_at?->format('d M Y, H:i'),
        ]);
    }

    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();

        return redirect()->route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus!');
    }
}
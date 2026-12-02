<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    // Menampilkan daftar pesan masuk dari pengunjung
    public function index()
    {
        // Tandai pesan yang belum terbaca
        Kontak::where('is_read', 0)->update(['is_read' => 1]);

        $kontaks = Kontak::latest()->get();
        return view('admin.kontak.index', compact('kontaks'));
    }

    // Menghapus pesan
    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();

        return redirect()->route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus!');
    }
}
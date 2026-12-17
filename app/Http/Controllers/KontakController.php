<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function kontak()
    {
        return view('kontak');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi input dari user
        $request->validate([
            'subject'   => 'required|string|max:255',
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'pesan'     => 'required|string|max:1000',
        ]);

        Kontak::create([
            'subject'   => $request->subject,
            'nama'      => $request->nama,
            'email'     => $request->email,
            'pesan'     => $request->pesan,
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil terkirim! Terima kasih telah menghubungi kami.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kontak $kontak)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kontak $kontak)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kontak $kontak)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kontak $kontak)
    {
        //
    }
}

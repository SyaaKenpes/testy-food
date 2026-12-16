<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Menampilkan daftar berita tayang dan draft di panel admin
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $baseQuery = Berita::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
                });
            });

        $beritas = (clone $baseQuery)
            ->where('status', 'published')
            ->orderBy('is_featured', 'desc')
            ->orderBy('urutan', 'asc')
            ->get();

        $drafts = (clone $baseQuery)
            ->where('status', 'draft')
            ->latest()
            ->get();

        return view('admin.berita.index', compact('beritas', 'drafts', 'search'));
    }

    // Menampilkan form tambah berita
    public function create()
    {
        return view('admin.berita.create');
    }

    // Menyimpan berita baru (sebagai draft atau langsung dipublikasikan)
    public function store(Request $request)
    {
        $action = $request->input('action', 'publish'); // 'draft' atau 'publish'
        $isDraft = $action === 'draft';

        if ($isDraft) {
            $request->validate([
                'judul' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);
        } else {
            $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
                'is_featured' => 'nullable|boolean',
                'urutan' => 'nullable|integer|min:1',
            ]);
        }

        $imagePath = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/berita'), $filename);
            $imagePath = 'img/berita/' . $filename;
        }

        if ($isDraft) {
            Berita::create([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'img' => $imagePath,
                'is_featured' => 0,
                'status' => 'draft',
                'urutan' => null,
            ]);

            return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil disimpan ke draft!');
        }

        $isFeatured = $request->has('is_featured') ? 1 : 0;

        // Jika berita ini diset sebagai featured (utama), reset berita tayang featured sebelumnya jadi 0
        if ($isFeatured == 1) {
            Berita::where('status', 'published')->where('is_featured', 1)->update(['is_featured' => 0]);
            $urutan = null;
        } else {
            // Otomatis tentukan urutan paling akhir (max + 1) jika tidak dipilih
            if ($request->filled('urutan')) {
                $urutan = $request->urutan;
            } else {
                $maxUrutan = Berita::where('status', 'published')->where('is_featured', 0)->max('urutan');
                $urutan = $maxUrutan ? $maxUrutan + 1 : 1;
            }
        }

        Berita::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'img' => $imagePath,
            'is_featured' => $isFeatured,
            'status' => 'published',
            'urutan' => $urutan,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // Menampilkan form edit berita
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    // Memperbarui berita atau mempublikasikan draft
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);
        $action = $request->input('action', 'update'); // 'draft', 'publish', atau 'update'
        $isPublishingDraft = ($berita->status === 'draft' && $action === 'publish');
        $willBePublished = ($berita->status === 'published') || $isPublishingDraft;

        if ($willBePublished) {
            $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'img' => ($berita->img || $request->hasFile('img'))
                    ? 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
                    : 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
                'is_featured' => 'nullable|boolean',
                'urutan' => 'nullable|integer|min:1',
            ]);
        } else {
            $request->validate([
                'judul' => 'nullable|string|max:255',
                'deskripsi' => 'nullable|string',
                'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);
        }

        $imagePath = $berita->img;
        if ($request->hasFile('img')) {
            if ($berita->img && file_exists(public_path($berita->img))) {
                unlink(public_path($berita->img));
            }

            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/berita'), $filename);
            $imagePath = 'img/berita/' . $filename;
        }

        // Jika masih disimpan sebagai draft
        if ($berita->status === 'draft' && !$isPublishingDraft) {
            $berita->update([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'img' => $imagePath,
                'is_featured' => 0,
                'status' => 'draft',
                'urutan' => null,
            ]);

            return redirect()->route('admin.berita.index')->with('success', 'Draft berita berhasil diperbarui!');
        }

        $isFeatured = $request->has('is_featured') ? 1 : 0;

        if ($isFeatured == 1) {
            Berita::where('id', '!=', $id)
                ->where('status', 'published')
                ->where('is_featured', 1)
                ->update(['is_featured' => 0]);
            $urutan = null;
        } else {
            if ($isPublishingDraft) {
                $maxUrutan = Berita::where('status', 'published')->where('is_featured', 0)->max('urutan');
                $urutan = $maxUrutan ? $maxUrutan + 1 : 1;
            } else {
                $urutan = $request->filled('urutan')
                    ? $request->urutan
                    : ($berita->urutan ?? ((Berita::where('status', 'published')->where('is_featured', 0)->max('urutan') ?? 0) + 1));
            }
        }

        $berita->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'img' => $imagePath,
            'is_featured' => $isFeatured,
            'status' => 'published',
            'urutan' => $urutan,
        ]);

        $message = $isPublishingDraft ? 'Draft berita berhasil dipublikasikan!' : 'Berita berhasil diperbarui!';
        return redirect()->route('admin.berita.index')->with('success', $message);
    }

    // Menghapus berita
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->img && file_exists(public_path($berita->img))) {
            unlink(public_path($berita->img));
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}
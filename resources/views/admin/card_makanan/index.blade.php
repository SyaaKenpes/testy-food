@extends('admin.layouts.app')

@section('header-title', 'Kelola Menu / Card Makanan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Card Makanan (Maksimal 4 Tampil)</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola foto, judul, deskripsi, dan status centang untuk halaman publik.</p>
        </div>
        <!-- Tombol Pindah ke Halaman Tambah -->
        <a href="{{ route('admin.card-makanan.create') }}" 
            class="bg-amber-500 hover:bg-amber-600 text-black font-bold px-4 py-2.5 rounded-xl transition shadow-md flex items-center gap-2 text-sm cursor-pointer">
            <i class="fa-solid fa-plus"></i> Tambah Menu
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                    <th class="py-3 px-4 font-semibold">No</th>
                    <th class="py-3 px-4 font-semibold">Foto</th>
                    <th class="py-3 px-4 font-semibold">Judul</th>
                    <th class="py-3 px-4 font-semibold">Deskripsi</th>
                    <th class="py-3 px-4 font-semibold text-center">Urutan</th>
                    <th class="py-3 px-4 font-semibold text-center">Tampil di Web (Aktif)</th>
                    <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                @forelse ($cards as $index => $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="py-4 px-4">
                            <img src="{{ asset($item->img) }}" alt="Foto" class="w-12 h-12 rounded-full object-cover shadow-sm border">
                        </td>
                        <td class="py-4 px-4 font-bold text-gray-800">{{ $item->judul }}</td>
                        <td class="py-4 px-4 max-w-xs truncate">{{ $item->deskripsi }}</td>
                        <td class="py-4 px-4 text-center font-semibold">{{ $item->urutan }}</td>
                        <td class="py-4 px-4 text-center">
                            @if ($item->is_active)
                                <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold">Aktif</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-bold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-3">
                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.card-makanan.edit', $item->id) }}" 
                                    class="text-amber-500 hover:text-amber-600 font-medium font-medium text-sm" title="Edit">
                                    Edit
                                </a>
                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.card-makanan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium text-sm cursor-pointer" title="Hapus">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-400">Belum ada data card makanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
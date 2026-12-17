@extends('admin.layouts.app')

@section('header-title', 'Kelola Menu / Card Makanan')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
            <!-- Kiri: Judul -->
            <div class="lg:w-1/3">
                <h2 class="text-xl font-bold text-gray-800">Daftar Card Makanan (Maksimal 4 Tampil)</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola foto, judul, deskripsi, dan status centang untuk halaman publik.</p>
            </div>

            <!-- Tengah: Form Pencarian -->
            <div class="flex-1 flex justify-center">
                <form action="{{ route('admin.card-makanan.index') }}" method="GET" class="flex items-center gap-2 w-full max-w-md">
                    <div class="relative flex-1">
                        <span class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Cari judul atau deskripsi..."
                            class="w-full pl-9 pr-3 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition"
                        >
                    </div>

                    <button
                        type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-4 py-2 rounded-xl shadow-sm text-sm cursor-pointer shrink-0 transition-transform duration-300 hover:scale-105"
                    >
                        Cari
                    </button>

                    @if (!empty($search))
                        <a
                            href="{{ route('admin.card-makanan.index') }}"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-3.5 py-2 rounded-xl transition-transform duration-300 hover:scale-105 text-sm shrink-0"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Kanan: Tombol Pindah ke Halaman Tambah -->
            <div class="lg:w-1/3 flex lg:justify-end">
                <a
                    href="{{ route('admin.card-makanan.create') }}"
                    class="bg-amber-500 hover:bg-amber-600 text-black font-bold px-5 py-2.5 rounded-xl shadow-md flex items-center justify-center space-x-2 text-sm cursor-pointer shrink-0 transition-transform duration-300 hover:scale-105"
                >
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Menu Baru</span>
                </a>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto lg:overflow-visible">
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
                        <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-[1.02]">
                            <td class="py-4 px-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                            <td class="py-4 px-4">
                                <img src="{{ asset($item->img) }}" alt="Foto"
                                    class="w-12 h-12 rounded-full object-cover shadow-sm border transition-transform duration-300 hover:scale-110">
                            </td>
                            <td class="py-4 px-4 font-bold text-gray-800">{{ $item->judul }}</td>
                            <td class="py-4 px-4 max-w-xs truncate">{{ $item->deskripsi }}</td>
                            <td class="py-4 px-4 text-center font-semibold">{{ $item->urutan }}</td>
                            <td class="py-4 px-4 text-center">
                                @if ($item->is_active)
                                    <span
                                        class="inline-block bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold transition-transform duration-300 transition-transform duration-300 hover:scale-105">Aktif</span>
                                @else
                                    <span
                                        class="inline-block bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-bold transition-transform duration-300 hover:scale-105">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.card-makanan.edit', $item->id) }}"
                                        class="inline-block text-black hover:text-gray-600 font-semibold transition-transform duration-300 hover:scale-105"
                                        title="Edit">
                                        Edit
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.card-makanan.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-block text-red-600 hover:underline font-medium text-sm cursor-pointer transition-transform duration-300 hover:scale-105"
                                            title="Hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-400">
                                @if (!empty($search))
                                    Tidak ada card makanan yang cocok dengan kata kunci "{{ $search }}".
                                @else
                                    Belum ada data card makanan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
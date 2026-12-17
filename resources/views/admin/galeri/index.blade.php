@extends('admin.layouts.app')

@section('header-title', 'Kelola Galeri')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-12">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Daftar Galeri Makanan</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola foto-foto galeri yang tampil di halaman Home dan Galeri.</p>
            </div>
            <form action="{{ route('admin.galeri.index') }}" method="GET" class="flex items-center gap-2 w-full max-w-md">
                <div class="relative flex-1">
                    <span
                        class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></span>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="Cari judul galeri..."
                        class="w-full pl-9 pr-3 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition">
                </div>

                <button type="submit"
                    class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-4 py-2 rounded-xl shadow-sm text-sm cursor-pointer shrink-0 transition-transform duration-300 hover:scale-105">
                    Cari
                </button>

                @if (!empty($search))
                    <a href="{{ route('admin.galeri.index') }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-3.5 py-2 rounded-xl transition-transform duration-300 hover:scale-105 text-sm shrink-0">
                        Reset
                    </a>
                @endif
            </form>
            <a href="{{ route('admin.galeri.create') }}"
                class="bg-amber-500 hover:bg-amber-600 text-black font-bold px-5 py-2.5 rounded-xl shadow-md flex items-center space-x-2 shrink-0 transition-transform duration-300 hover:scale-105">
                <span>+ Tambah Galeri Baru</span>
            </a>
        </div>


        <div class="overflow-x-auto lg:overflow-visible">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Judul / Keterangan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse ($galeris as $index => $galeri)
                        <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-[1.02]">
                            <td class="py-4 px-4 font-medium text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-4">
                                <img src="{{ asset($galeri->img) }}" alt="{{ $galeri->judul }}"
                                    class="w-20 h-14 object-cover rounded-lg shadow-sm border border-gray-200 transition-transform duration-300 hover:scale-110">
                            </td>
                            <td class="py-4 px-4 font-semibold text-gray-900">{{ $galeri->judul }}</td>
                            <td class="py-4 px-4 text-center space-x-3">
                                <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                                    class="inline-block text-black hover:text-gray-600 font-semibold transition-transform duration-300 hover:scale-105">Edit</a>
                                <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-block text-red-500 hover:text-red-700 font-semibold cursor-pointer transition-transform duration-300 hover:scale-105">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada data galeri makanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
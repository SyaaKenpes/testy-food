@extends('admin.layouts.app')

@section('header-title', 'Kelola Berita')

@section('content')
    <div class="max-w-7xl mx-auto space-y-8 mb-12">
        <!-- TABEL 1: BERITA TAYANG -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Daftar Berita Tasty Food</h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola berita utama (hot news) dan berita pendukung yang sudah tayang.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('admin.berita.index') }}" method="GET" class="flex items-center gap-2">
                        <div class="relative flex-1 sm:w-64">
                            <span
                                class="fa-solid fa-magnifying-glass text-gray-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></span>
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                placeholder="Cari judul atau isi berita..."
                                class="w-full pl-9 pr-3 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition">
                        </div>

                        <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-4 py-2 rounded-xl transition-transform duration-300 hover:scale-105 text-sm cursor-pointer shrink-0">
                            Cari
                        </button>

                        @if (!empty($search))
                            <a href="{{ route('admin.berita.index') }}"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-3.5 py-2 rounded-xl transition-transform duration-300 hover:scale-105 text-sm shrink-0">
                                Reset
                            </a>
                        @endif
                    </form>
                    <a href="{{ route('admin.berita.create') }}"
                        class="bg-amber-500 hover:bg-amber-600 text-black font-bold px-5 py-2.5 rounded-xl transition-transform duration-300 hover:scale-105 shadow-sm shrink-0">
                        + Tambah Berita Baru
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto lg:overflow-visible">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Gambar</th>
                            <th class="py-3 px-4">Judul Berita</th>
                            <th class="py-3 px-4 text-center">Status Utama</th>
                            <th class="py-3 px-4 text-center">Urutan Pendukung</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($beritas as $index => $berita)
                            <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-[1.02]">
                                <td class="py-4 px-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    @if ($berita->img)
                                        <img src="{{ asset($berita->img) }}" alt="{{ $berita->judul }}"
                                            class="w-16 h-12 object-cover rounded-lg shadow-sm transition-transform duration-300 hover:scale-110">
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">{{ $berita->judul }}</td>
                                <td class="py-4 px-4 text-center">
                                    @if ($berita->is_featured == 1)
                                        <span class="inline-block bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold px-3 py-1 rounded-full transition-transform duration-300 hover:scale-105">
                                            Hot News (Utama)
                                        </span>
                                    @else
                                        <span class="inline-block bg-gray-900 text-white text-xs font-semibold px-3 py-1 rounded-full transition-transform duration-300 hover:scale-105">
                                            Pendukung
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-gray-700">
                                    {{ $berita->urutan ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-center space-x-2">
                                    <a href="{{ route('admin.berita.edit', $berita->id) }}"
                                        class="inline-block text-black hover:text-gray-600 font-semibold transition-transform duration-300 hover:scale-105">Edit</a>
                                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-block text-red-600 hover:text-red-800 font-semibold cursor-pointer transition-transform duration-300 hover:scale-105">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">Belum ada data berita tayang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 2: DRAFT BERITA -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900">Draft Berita</h2>
                <p class="text-sm text-gray-500 mt-1">Rancangan berita yang belum dipublikasikan dan tidak tampil di halaman publik.</p>
            </div>

            <div class="overflow-x-auto lg:overflow-visible">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Gambar</th>
                            <th class="py-3 px-4">Judul Berita</th>
                            <th class="py-3 px-4 text-center">Status Utama</th>
                            <th class="py-3 px-4 text-center">Urutan Pendukung</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($drafts as $index => $draft)
                            <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-[1.02]">
                                <td class="py-4 px-4 text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    @if ($draft->img)
                                        <img src="{{ asset($draft->img) }}" alt="{{ $draft->judul ?? 'Draft' }}"
                                            class="w-16 h-12 object-cover rounded-lg shadow-sm transition-transform duration-300 hover:scale-110">
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $draft->judul ?: '(Belum ada judul)' }}
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-gray-500">-</td>
                                <td class="py-4 px-4 text-center font-bold text-gray-500">-</td>
                                <td class="py-4 px-4 text-center space-x-2">
                                    <a href="{{ route('admin.berita.edit', $draft->id) }}"
                                        class="inline-block text-black hover:text-gray-600 font-semibold transition-transform duration-300 hover:scale-105">Edit</a>
                                    <form action="{{ route('admin.berita.destroy', $draft->id) }}" method="POST"
                                        class="inline-block" onsubmit="return confirm('Yakin ingin menghapus draft ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-block text-red-600 hover:text-red-800 font-semibold cursor-pointer transition-transform duration-300 hover:scale-105">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">Belum ada berita di draft.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
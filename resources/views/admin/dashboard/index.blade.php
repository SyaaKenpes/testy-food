@extends('admin.layouts.app')

@section('header-title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto space-y-8 mb-12">
        <!-- Ringkasan Cepat (Read-Only) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex items-center justify-between transition-transform duration-300 hover:scale-105">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Galeri Tersimpan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $galeris->total() }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-900 text-white">Read Only</span>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex items-center justify-between transition-transform duration-300 hover:scale-105">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Berita Published</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $beritaTerbaru->total() }}</p>
                </div>
                <span
                    class="inline-block bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold px-3 py-1 rounded-full">Published</span>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex items-center justify-between transition-transform duration-300 hover:scale-105">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Pesan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $pesans->total() }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-900 text-white">Read Only</span>
            </div>
        </div>

        <!-- Baris 2 Kolom: Kiri Galeri, Kanan Berita Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            <!-- SISI KIRI: GALERI -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Galeri</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Maksimal 5 data per halaman.</p>
                        </div>
                        <span class="text-xs font-semibold text-gray-500">Halaman {{ $galeris->currentPage() }}</span>
                    </div>

                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Gambar</th>
                                    <th class="py-3 px-3">Judul</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($galeris as $index => $galeri)
                                    <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-105">
                                        <td class="py-3.5 px-3 text-gray-500">{{ $galeris->firstItem() + $index }}</td>
                                        <td class="py-3.5 px-3">
                                            @if ($galeri->img)
                                                <img src="{{ asset($galeri->img) }}" alt="{{ $galeri->judul ?? 'Galeri' }}"
                                                    class="w-14 h-10 object-cover rounded-lg border border-gray-200 transition-transform duration-300 hover:scale-105">
                                            @else
                                                <div
                                                    class="w-14 h-10 rounded-lg border border-gray-200 bg-gray-100 flex items-center justify-center text-gray-400 text-xs">
                                                    -</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-3 font-semibold text-gray-800">{{ $galeri->judul ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-8 text-gray-400">Belum ada data galeri.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($galeris->hasPages())
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        {{ $galeris->links() }}
                    </div>
                @endif
            </div>

            <!-- SISI KANAN: BERITA TERBARU (PUBLISHED) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Berita Terbaru</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Berita berstatus published, maksimal 5 data per halaman.
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-gray-500">Halaman {{ $beritaTerbaru->currentPage() }}</span>
                    </div>

                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                                    <th class="py-3 px-3">No</th>
                                    <th class="py-3 px-3">Gambar</th>
                                    <th class="py-3 px-3">Judul Berita</th>
                                    <th class="py-3 px-3 text-center">Tipe</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($beritaTerbaru as $index => $berita)
                                    <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-105">
                                        <td class="py-3.5 px-3 text-gray-500">{{ $beritaTerbaru->firstItem() + $index }}
                                        </td>
                                        <td class="py-3.5 px-3">
                                            @if ($berita->img)
                                                <img src="{{ asset($berita->img) }}"
                                                    alt="{{ $berita->judul ?? 'Berita' }}"
                                                    class="w-14 h-10 object-cover rounded-lg border border-gray-200 transition-transform duration-300 hover:scale-105">
                                            @else
                                                <div
                                                    class="w-14 h-10 rounded-lg border border-gray-200 bg-gray-100 flex items-center justify-center text-gray-400 text-xs">
                                                    -</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-3 font-semibold text-gray-800">{{ $berita->judul }}</td>
                                        <td class="py-3.5 px-3 text-center">
                                            @if ($berita->is_featured == 1)
                                                <span
                                                    class="bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                                    Hot News
                                                </span>
                                            @else
                                                <span
                                                    class="bg-gray-900 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                                                    Pendukung
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-8 text-gray-400">Belum ada berita yang
                                            dipublikasikan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($beritaTerbaru->hasPages())
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        {{ $beritaTerbaru->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- BAGIAN BAWAH: PESAN (READ-ONLY) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Pesan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Notifikasi ringkas pesan masuk (read-only), maksimal 5 data per halaman.</p>
                </div>
                <span class="text-xs font-semibold text-gray-500">Halaman {{ $pesans->currentPage() }}</span>
            </div>

            <div class="overflow-x-auto lg:overflow-visible">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-3">No</th>
                            <th class="py-3 px-3">Notifikasi</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($pesans as $index => $pesan)
                            <tr class="hover:bg-gray-50 transition-transform duration-300 hover:scale-105">
                                <td class="py-3.5 px-3 text-gray-500">{{ $pesans->firstItem() + $index }}</td>
                                <td class="py-3.5 px-3 font-semibold text-gray-800">{{ $pesan->nama }} mengirim pesan</td>
                                <td class="py-3.5 px-3 text-gray-600 whitespace-nowrap">
                                    {{ $pesan->created_at?->format('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    @if (!$pesan->is_read)
                                        <span
                                            class="bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                            Baru
                                        </span>
                                    @else
                                        <span
                                            class="bg-gray-100 text-gray-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                            Dibaca
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-gray-400">Belum ada pesan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pesans->hasPages())
                <div class="mt-5 pt-4 border-t border-gray-100">
                    {{ $pesans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
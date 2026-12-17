@extends('admin.layouts.app')

@section('header-title', 'Kontak')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6 mb-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Daftar Pesan Kontak</h2>
                    <p class="text-sm text-gray-500 mt-1">Klik tombol Baca untuk melihat detail pesan yang dikirim pengunjung.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 border border-green-200 p-4 rounded-xl mb-6 font-medium text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto lg:overflow-visible">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Pesan</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @forelse($kontaks as $index => $kontak)
                            <tr id="row-kontak-{{ $kontak->id }}"
                                class="hover:bg-gray-50 transition-transform duration-300 hover:scale-[1.02] {{ !$kontak->is_read ? 'bg-amber-50/40' : '' }}">
                                <td class="py-4 px-4 font-medium text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    <span id="teks-kontak-{{ $kontak->id }}"
                                        class="{{ !$kontak->is_read ? 'font-bold text-gray-900' : 'font-medium text-gray-700' }}">
                                        {{ $kontak->nama }} mengirim pesan
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-gray-600 whitespace-nowrap">
                                    {{ $kontak->created_at?->format('d M Y, H:i') ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span id="badge-kontak-{{ $kontak->id }}"
                                        class="inline-block text-xs font-bold px-3 py-1 rounded-full {{ !$kontak->is_read ? 'bg-amber-100 text-amber-800 border border-amber-300 transition-transform duration-300 hover:scale-105' : 'bg-gray-100 text-gray-600 transition-transform duration-300 hover:scale-105' }}">
                                        {{ !$kontak->is_read ? 'Baru' : 'Dibaca' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <button type="button"
                                            onclick="bukaPesan({{ $kontak->id }})"
                                            class="inline-block text-black hover:text-gray-600 font-semibold cursor-pointer transition-transform duration-300 hover:scale-105">
                                            Baca
                                        </button>
                                        <form action="{{ route('admin.kontak.destroy', $kontak->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus pesan ini?')"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-block text-red-600 hover:text-red-800 font-semibold cursor-pointer transition-transform duration-300 hover:scale-105">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-4 text-center text-gray-400 italic">
                                    Belum ada pesan masuk dari pengunjung.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pesan -->
    <div id="modalPesan" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 max-w-lg w-full p-6 space-y-4">
            <div class="flex items-start justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 id="modalNama" class="text-lg font-bold text-gray-900"></h3>
                    <p id="modalTanggal" class="text-xs text-gray-500 mt-0.5"></p>
                </div>
                <button type="button" onclick="tutupPesan()"
                    class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none cursor-pointer">
                    ×
                </button>
            </div>

            <div class="space-y-2 text-sm">
                <p class="text-gray-600">
                    <span class="font-semibold text-gray-800">Email:</span>
                    <span id="modalEmail"></span>
                </p>
                <p class="text-gray-600">
                    <span class="font-semibold text-gray-800">Subject:</span>
                    <span id="modalSubject"></span>
                </p>
                <div class="pt-2">
                    <p class="font-semibold text-gray-800 mb-1">Isi Pesan:</p>
                    <div id="modalIsiPesan"
                        class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-gray-700 whitespace-pre-line"></div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="tutupPesan()"
                    class="bg-gray-900 hover:bg-black text-white text-xs font-semibold px-4 py-2 rounded-xl cursor-pointer transition-transform duration-300 hover:scale-105">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        async function bukaPesan(id) {
            const url = `{{ route('admin.kontak.baca', ':id') }}`.replace(':id', id);

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) return;

            const data = await response.json();
            document.getElementById('modalNama').textContent = data.nama ?? '-';
            document.getElementById('modalTanggal').textContent = data.tanggal ?? '-';
            document.getElementById('modalEmail').textContent = data.email ?? '-';
            document.getElementById('modalSubject').textContent = data.subject ?? '-';
            document.getElementById('modalIsiPesan').textContent = data.pesan ?? '-';

            const badge = document.getElementById(`badge-kontak-${id}`);
            const wasBaru = badge && badge.textContent.trim() === 'Baru';

            if (badge) {
                badge.textContent = 'Dibaca';
                badge.className = 'inline-block text-xs font-bold px-3 py-1 rounded-full bg-gray-100 text-gray-600 transition-transform duration-300 hover:scale-105';
            }

            const teks = document.getElementById(`teks-kontak-${id}`);
            if (teks) {
                teks.className = 'font-medium text-gray-700';
            }

            const row = document.getElementById(`row-kontak-${id}`);
            if (row) {
                row.classList.remove('bg-amber-50/40');
            }

            if (wasBaru) {
                const sidebarBadge = document.getElementById('badge-sidebar-kontak');
                if (sidebarBadge) {
                    const sisa = parseInt(sidebarBadge.textContent.trim(), 10) - 1;
                    if (sisa > 0) {
                        sidebarBadge.textContent = sisa;
                    } else {
                        sidebarBadge.remove();
                    }
                }
            }

            const modal = document.getElementById('modalPesan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupPesan() {
            const modal = document.getElementById('modalPesan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
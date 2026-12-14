@extends('admin.layouts.app')

@section('header-title', 'Kontak')

@section('content')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black uppercase text-gray-800">Daftar Pesan Kontak</h2>
        </div>
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-4 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b text-gray-600 text-sm uppercase tracking-wider">
                        <th class="p-4">No</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Subject</th>
                        <th class="p-4">Pesan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($kontaks as $index => $kontak)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-gray-600">{{ $index + 1 }}</td>
                            <td class="p-4 font-bold text-gray-800">{{ $kontak->nama }}</td>
                            <td class="p-4 text-gray-600">{{ $kontak->email }}</td>
                            <td class="p-4 font-medium text-gray-800">{{ $kontak->subject }}</td>
                            <td class="p-4 text-gray-600 max-w-xs truncate">{{ $kontak->pesan }}</td>
                            <td class="p-4 text-center">
                                <form action="{{ route('admin.kontak.destroy', $kontak->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus pesan ini?')"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400 italic">
                                Belum ada pesan masuk dari pengunjung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('admin.layouts.app')

@section('header-title', 'Edit Card Makanan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <h2 class="text-xl font-bold text-gray-800">Form Edit Card Makanan</h2>
        <a href="{{ route('admin.card-makanan.index') }}" class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl transition">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('admin.card-makanan.update', $card->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Judul Kartu</label>
            <input type="text" name="judul" value="{{ old('judul', $card->judul) }}" required class="w-full border rounded-xl px-4 py-2.5 text-sm outline-none">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" required class="w-full border rounded-xl px-4 py-2.5 text-sm outline-none">{{ old('deskripsi', $card->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Foto Saat Ini</label>
            <div class="mb-2">
                <img src="{{ asset($card->img) }}" alt="Foto" class="w-16 h-16 rounded-full object-cover border shadow-sm">
            </div>
            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Ganti Foto (Opsional)</label>
            <input type="file" name="img" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Urutan Tampil</label>
                <input type="number" name="urutan" value="{{ old('urutan', $card->urutan) }}" class="w-full border rounded-xl px-4 py-2.5 text-sm outline-none">
            </div>
            <div class="flex items-center pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $card->is_active ? 'checked' : '' }} class="card-checkbox w-4 h-4 text-amber-500 rounded">
                    <span class="text-sm font-semibold text-gray-700">Aktifkan (Tampil di Web)</span>
                </label>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t">
            <a href="{{ route('admin.card-makanan.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm font-semibold rounded-xl">Batal</a>
            <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-black text-sm font-bold rounded-xl shadow cursor-pointer">Perbarui</button>
        </div>
    </form>
</div>

<!-- Script Validasi Checkbox Maksimal 4 -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.card-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function (e) {
                const checkedCount = document.querySelectorAll('.card-checkbox:checked').length;
                if (checkedCount > 4) {
                    this.checked = false;
                    alert('Peringatan: Kamu hanya dapat menampilkan maksimal 4 kartu di web publik!');
                }
            });
        });
    });
</script>
@endsection
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- KONTEN UTAMA DETAIL BERITA -->
    <main class="flex-grow max-w-4xl mx-auto px-6 py-12 md:py-16 w-full">
        
        <!-- Tombol Kembali yang Rapi -->
        <div class="mb-8">
            <a href="{{ route('berita') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-full text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-100 hover:text-amber-600 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Berita
            </a>
        </div>

        <!-- Kartu Artikel Utama -->
        <article class="bg-white rounded-3xl p-6 md:p-12 shadow-sm border border-gray-100">
            
            <!-- Judul Berita -->
            <h1 class="text-3xl md:text-5xl font-black text-black uppercase tracking-wide mb-4 leading-tight">
                {{ $berita->judul }}
            </h1>

            <!-- Tanggal Publikasi -->
            <div class="flex items-center text-gray-400 text-sm mb-8 space-x-2 border-b border-gray-100 pb-6">
                <i class="fa-regular fa-calendar"></i>
                <span>Dipublikasikan pada {{ $berita->created_at->format('d M Y') }}</span>
            </div>

            <!-- Gambar Utama -->
            <div class="w-full h-[350px] md:h-[480px] rounded-2xl overflow-hidden shadow-md mb-10">
                <img src="{{ asset($berita->img) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
            </div>

            <!-- Isi / Deskripsi Berita -->
            <div class="text-gray-700 text-lg leading-relaxed whitespace-pre-line space-y-6">
                {{ $berita->deskripsi }}
            </div>

        </article>
    </main>

    <!-- BAGIAN: BERITA LAINNYA DI BAWAH -->
    <section class="w-full bg-white border-t border-gray-200 py-16">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <h2 class="text-2xl md:text-3xl font-black text-black uppercase tracking-wide mb-8">
                Berita Lainnya
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($beritaLainnya as $item)
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between border border-gray-200 transition-transform duration-300 hover:scale-105">
                        <div>
                            <div class="h-40 w-full overflow-hidden">
                                <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5">
                                <h3 class="text-base font-extrabold text-black uppercase mb-2 line-clamp-1">
                                    {{ $item->judul }}
                                </h3>
                                <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>
                        </div>
                        <div class="px-5 pb-5 pt-1">
                            <a href="{{ route('berita.show', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->judul)]) }}" class="text-amber-500 hover:text-amber-600 text-xs font-bold uppercase transition">
                                Baca selengkapnya →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FOOTER (Tetap ada di bawah agar konsisten) -->
    @include('layouts.app')
</body>

</html>
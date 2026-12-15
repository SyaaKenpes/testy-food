<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Berita Kami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-white text-gray-800 antialiased">

    <!-- 1. HERO BANNER ATAS -->
    <div class="relative w-full h-[450px] bg-cover bg-center flex flex-col justify-between p-6 md:px-16"
        style="background-image: url('{{ asset('img/contoh.jpeg') }}'); background-color: rgba(0,0,0,0.6); background-blend-mode: overlay;">
        @include('layouts.navbar')

        <!-- Judul Banner -->
        <div class="mt-auto pb-40 w-full">
            <h1 class="text-white text-4xl md:text-5xl font-black uppercase tracking-wide">
                BERITA KAMI
            </h1>
        </div>
    </div>

    <!-- 2. BERITA UTAMA (FEATURED NEWS) -->
    <section class="w-full py-20 bg-white">
        <div class="w-full px-6 md:px-16">
            @if ($mainBerita)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <!-- Sisi Kiri: Gambar Utama -->
                    <div class="lg:col-span-6">
                        <div
                            class="h-80 md:h-96 w-full rounded-3xl overflow-hidden shadow-lg border border-gray-100 transition-transform duration-300 hover:scale-105">
                            <img src="{{ asset($mainBerita->img) }}"
                                alt="{{ $mainBerita->judul }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Sisi Kanan: Teks & Tombol Baca Selengkapnya -->
                    <div class="lg:col-span-6 space-y-5">
                        <h2 class="text-2xl md:text-4xl font-extrabold text-black uppercase leading-snug">
                            {{ $mainBerita->judul }}
                        </h2>
                        <p class="text-gray-600 text-base md:text-lg leading-relaxed whitespace-pre-line line-clamp-5">
                            {{ $mainBerita->deskripsi }}
                        </p>
                        <div class="pt-3">
                            <a href="{{ route('berita.show', ['id' => $mainBerita->id, 'slug' => \Illuminate\Support\Str::slug($mainBerita->judul)]) }}"
                                class="inline-block bg-black text-white text-xs md:text-sm font-bold tracking-widest uppercase px-10 py-4 shadow-md transition-transform duration-300 hover:scale-105">
                                BACA SELENGKAPNYA
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-10 text-gray-500 text-base">
                    Belum ada berita utama yang tersedia.
                </div>
            @endif
        </div>
    </section>

    <!-- 3. BERITA LAINNYA (GRID SECTION) -->
    <section class="w-full bg-white py-16 pb-24">
        <div class="w-full px-6 md:px-16">
            <h2 class="text-3xl md:text-4xl font-black text-black uppercase tracking-wide mb-10">
                BERITA LAINNYA
            </h2>

            <!-- Grid Card Berita Lainnya -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                @if (isset($beritaPendukung) && count($beritaPendukung) > 0)
                    @foreach ($beritaPendukung as $item)
                        <div
                            class="bg-white rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.06)] overflow-hidden flex flex-col justify-between border border-gray-100 transition-transform duration-300 hover:scale-105">
                            <div>
                                <div class="h-48 w-full overflow-hidden">
                                    <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-extrabold text-black uppercase mb-3 line-clamp-1">
                                        {{ $item->judul }}
                                    </h3>
                                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                        {{ $item->deskripsi }}
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 pb-6 pt-1 flex items-center justify-between">
                                <a href="{{ route('berita.show', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->judul)]) }}"
                                    class="text-amber-500 hover:text-amber-600 text-xs font-semibold transition">
                                    Baca selengkapnya →
                                </a>
                                <span class="text-gray-400 font-bold tracking-widest text-sm">•••</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full text-center py-10 text-gray-500">
                        Belum ada berita lainnya.
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- 4. FOOTER -->
    @include('layouts.app')
</body>

</html>
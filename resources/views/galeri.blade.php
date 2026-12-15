<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Galeri Kami</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome untuk ikon sosial media -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Alpine.js untuk Slider Interaktif -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-white text-gray-800 antialiased" x-data="{
    activeSlide: 0,
    images: [
        @foreach ($galeris as $item)
            '{{ asset($item->img) }}',
        @endforeach
    ],
    next() {
        if (!this.images.length) return;
        this.activeSlide = (this.activeSlide + 1) % this.images.length;
    },
    prev() {
        if (!this.images.length) return;
        this.activeSlide = (this.activeSlide - 1 + this.images.length) % this.images.length;
    }
}">

    <!-- 1. HERO BANNER ATAS -->
    <div class="relative w-full h-[450px] bg-cover bg-center flex flex-col justify-between p-6 md:px-16"
        style="background-image: url('{{ asset('img/contoh.jpeg') }}'); background-color: rgba(0,0,0,0.6); background-blend-mode: overlay;">

        <!-- Panggil Navbar Terpisah -->
        @include('layouts.navbar')

        <!-- Judul Banner -->
        <div class="mt-auto pb-40 w-full">
            <h1 class="text-white text-4xl md:text-5xl font-black uppercase tracking-wide">
                GALERI KAMI
            </h1>
        </div>
    </div>

    <!-- 2. FITUR SLIDER UTAMA (Ukuran Pas & Nyaman Dilihat) -->
    <section class="w-full bg-white pt-16 pb-10">
        <div class="max-w-4xl mx-auto px-6 md:px-16">
            @if (count($galeris) > 0)
                <div class="relative w-full h-[320px] sm:h-[380px] md:h-[420px] rounded-3xl overflow-hidden shadow-xl border border-gray-100 bg-gray-100">

                    <!-- Gambar Aktif -->
                    <template x-for="(img, index) in images" :key="index">
                        <div x-show="activeSlide === index"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-[1.01]"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0 w-full h-full">
                            <img :src="img" alt="Featured Galeri" class="w-full h-full object-cover">
                        </div>
                    </template>

                    <!-- Tombol Panah Kiri (<) -->
                    <button type="button" @click="prev()" aria-label="Foto sebelumnya"
                        class="absolute left-4 md:left-6 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-black shadow-lg flex items-center justify-center text-base transition-transform duration-300 hover:scale-110 cursor-pointer">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    <!-- Tombol Panah Kanan (>) -->
                    <button type="button" @click="next()" aria-label="Foto berikutnya"
                        class="absolute right-4 md:right-6 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-black shadow-lg flex items-center justify-center text-base transition-transform duration-300 hover:scale-110 cursor-pointer">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Indikator Dots di Bawah Slider -->
                <div class="flex items-center justify-center gap-2 mt-5">
                    <template x-for="(img, index) in images" :key="index">
                        <button type="button" @click="activeSlide = index" :aria-label="'Slide ' + (index + 1)"
                            :class="activeSlide === index ? 'w-6 bg-black' : 'w-2.5 bg-gray-300 hover:bg-gray-400'"
                            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer"></button>
                    </template>
                </div>
            @else
                <div class="text-center py-10 text-gray-500 text-base">
                    Belum ada data galeri utama.
                </div>
            @endif
        </div>
    </section>

    <!-- 3. GRID GALERI FOTO LENGKAP (Seperti Awal & Sejajar Kiri-Kanan) -->
    <section class="w-full bg-white pt-8 pb-24">
        <div class="w-full px-6 md:px-16">
            @if (count($galeris) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 lg:gap-8">
                    @foreach ($galeris as $item)
                        <div
                            class="h-64 w-full rounded-3xl overflow-hidden shadow-[0_4px_20px_rgb(0,0,0,0.06)] border border-gray-100 transition-transform duration-300 hover:scale-105 bg-white">
                            <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 text-gray-500 text-base">
                    Belum ada foto galeri yang tersedia.
                </div>
            @endif
        </div>
    </section>

    <!-- 4. FOOTER GLOBAL -->
    @include('layouts.app')

</body>

</html>
```[cite: 11, 13]

Silakan coba pasang di `galeri.blade.php` lalu cek hasilnya—kalau ukurannya sudah pas di mata, bagian mana lagi yang mau lanjut kita rapikan?
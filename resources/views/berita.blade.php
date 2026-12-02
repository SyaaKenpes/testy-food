<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Berita Kami</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome untuk ikon sosial media -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-white text-gray-800 antialiased">

    <!-- 1. HERO BANNER ATAS -->
    <div class="relative w-full h-[450px] bg-cover bg-center flex flex-col justify-between p-6 md:px-16"
        style="background-image: url('{{ asset('img/contoh.jpeg') }}'); background-color: rgba(0,0,0,0.6); background-blend-mode: overlay;">

        <!-- Panggil Navbar Terpisah -->
        @include('layouts.navbar')

        <!-- Judul Banner -->
        <div class="mt-auto pb-40 w-full">
            <h1 class="text-white text-4xl md:text-5xl font-black uppercase tracking-wide">
                BERITA KAMI
            </h1>
        </div>
    </div>

    <!-- 2. BERITA UTAMA (FEATURED NEWS) -->
    <section class="w-full py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            @php
                $mainBerita = isset($beritas) && count($beritas) > 0 ? $beritas->first() : null;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Sisi Kiri: Gambar Utama -->
                <div class="lg:col-span-6">
                    <div
                        class="h-96 w-full rounded-3xl overflow-hidden shadow-lg border border-gray-100 transition-transform duration-300 hover:scale-105">
                        <img src="{{ $mainBerita ? asset($mainBerita->img) : 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800' }}"
                            alt="Berita Utama" class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Sisi Kanan: Teks & Tombol Baca Selengkapnya -->
                <div class="lg:col-span-6 space-y-6">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-black uppercase leading-snug">
                        {{ $mainBerita ? $mainBerita->judul : 'APA SAJA MAKANAN KHAS NUSANTARA?' }}
                    </h2>
                    <p class="text-gray-600 text-base md:text-lg leading-relaxed">
                        {{ $mainBerita ? $mainBerita->deskripsi : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit...' }}
                    </p>
                    <div class="pt-4">
                        <button
                            onclick="openNewsModal(
                            '{{ $mainBerita ? addslashes($mainBerita->judul) : 'APA SAJA MAKANAN KHAS NUSANTARA?' }}',
                            '{{ $mainBerita ? asset($mainBerita->img) : asset('img/berita1.jpg') }}',
                            '{{ $mainBerita ? addslashes($mainBerita->deskripsi) : 'Lorem ipsum dolor sit amet...' }}'
                        )"
                            class="bg-black text-white text-xs md:text-sm font-bold tracking-widest uppercase px-10 py-4 shadow-md transition-transform duration-300 hover:scale-105 cursor-pointer">
                            BACA SELENGKAPNYA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. BERITA LAINNYA (GRID SECTION) -->
    <section class="w-full bg-gray-100 py-24">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <h2 class="text-3xl md:text-4xl font-black text-black uppercase tracking-wide mb-12">
                BERITA LAINNYA
            </h2>

            <!-- Grid Card Berita Lainnya -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @if (isset($beritas) && count($beritas) > 1)
                    @foreach ($beritas->skip(1)->take(8) as $item)
                        <div
                            class="bg-white rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.05)] overflow-hidden flex flex-col justify-between border border-gray-100 transition-transform duration-300 hover:scale-105">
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
                                <button
                                    onclick="openNewsModal(
                                    '{{ addslashes($item->judul) }}',
                                    '{{ asset($item->img) }}',
                                    '{{ addslashes($item->deskripsi) }}'
                                )"
                                    class="text-amber-500 hover:text-amber-600 text-xs font-semibold transition cursor-pointer">
                                    Baca selengkapnya
                                </button>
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

    <!-- 4. MODAL POP-UP BACA SELENGKAPNYA (Hidden by default using 'hidden' class) -->
    <div id="newsModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 md:p-8 relative shadow-2xl max-h-[90vh] overflow-y-auto">

            <!-- Konten Modal: Gambar -->
            <div class="w-full h-64 md:h-80 rounded-2xl overflow-hidden mb-6 shadow-md">
                <img id="modalImage" src="" alt="Detail Berita" class="w-full h-full object-cover">
            </div>

            <!-- Konten Modal: Judul -->
            <h3 id="modalTitle" class="text-2xl md:text-3xl font-black text-black uppercase mb-4"></h3>

            <!-- Konten Modal: Deskripsi Lengkap -->
            <p id="modalDesc" class="text-gray-600 text-base md:text-lg leading-relaxed whitespace-pre-line"></p>

            <!-- Tombol Tutup Bawah -->
            <div class="mt-8 text-right">
                <button onclick="closeNewsModal()"
                    class="bg-black text-white text-xs font-bold tracking-widest uppercase px-6 py-3 rounded-xl hover:bg-gray-800 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- 5. JAVASCRIPT SEDERHANA UNTUK MODAL -->
    <script>
        function openNewsModal(title, image, desc) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalImage').src = image;
            document.getElementById('modalDesc').innerText = desc;
            document.getElementById('newsModal').classList.remove('hidden');
        }

        function closeNewsModal() {
            document.getElementById('newsModal').classList.add('hidden');
        }

        // Tutup modal jika klik di luar kotak putih modal
        window.onclick = function(event) {
            const modal = document.getElementById('newsModal');
            if (event.target === modal) {
                closeNewsModal();
            }
        }
    </script>

    <!-- 6. FOOTER -->
    @include('layouts.app')

</body>

</html>

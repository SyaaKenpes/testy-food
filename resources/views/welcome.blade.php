<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Home</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-gray-800 antialiased">
    <!-- NAVBAR DINAMIS -->
    <nav id="navbar"
        class="w-full px-8 md:px-16 py-8 flex flex-col md:flex-row items-center justify-start gap-8 z-50 transition-all duration-300">
        <!-- Logo di sebelah kiri -->
        <a href="#home" class="text-2xl md:text-3xl font-extrabold tracking-wider uppercase text-gray-900">
            TASTY FOOD
        </a>

        <!-- Menu Navigasi -->
        <ul id="nav-menu"
            class="flex items-center space-x-8 md:space-x-12 text-sm md:text-base font-bold tracking-widest uppercase text-gray-700">
            <li><a href="{{ route('home') }}" class="hover:text-amber-500 transition">HOME</a></li>
            <li><a href="{{ route('tentang') }}" class="hover:text-amber-500 transition">TENTANG</a></li>
            <li><a href="{{ route('berita') }}" class="hover:text-amber-500 transition">BERITA</a></li>
            <li><a href="{{ route('galeri') }}" class="hover:text-amber-500 transition">GALERI</a></li>
            <li><a href="{{ route('kontak') }}" class="hover:text-amber-500 transition">KONTAK</a></li>
        </ul>
    </nav>

    <!-- HOME SECTION & NAVBAR -->
    <section id="home"
        class="relative w-full min-h-[90vh] bg-gray-100 flex flex-col justify-start overflow-hidden">

        <!-- Hero Content -->
        <div class="w-full px-8 md:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pt-2 pb-12 relative z-10">

            <!-- Sisi Kiri: Teks (Lebar 6 Kolom) -->
            <div class="lg:col-span-6 space-y-6">
                <br>
                <!-- Garis kecil pemanis di atas judul -->
                <div class="w-20 h-1 bg-gray-900"></div>

                <h1
                    class="text-5xl md:text-7xl lg:text-8xl font-black uppercase tracking-tight text-gray-900 leading-none">
                    HEALTHY <br> TASTY FOOD
                </h1>

                <p class="text-gray-600 text-base md:text-lg leading-relaxed max-w-lg">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,
                    dui diam convallis arcu, eget consectetur ex sem eget lacus.
                </p>

                <div class="pt-2 transition-transform duration-300 hover:scale-105">
                    <a href="#tentang"
                        class="inline-block bg-black text-white text-xs font-bold tracking-widest uppercase px-20 py-4 rounded hover:bg-gray-800 transition">
                        TENTANG KAMI
                    </a>
                </div>
            </div>

            <!-- Sisi Kanan Kosong (Untuk Ruang Gambar Besar) -->
            <div class="lg:col-span-6"></div>

        </div>

        <!-- Gambar Besar di Kanan Atas (Menempel Estetik) -->
        <!-- Gambar Bulat Besar di Kanan -->
        <div class="hidden lg:block absolute -right-32 -top-24 w-[700px] h-[700px] z-0 pointer-events-none">
            <img src="{{ asset('img/home.png') }}" alt="Healthy Tasty Food" class="w-full h-full object-contain">
        </div>
        <div class="h-8"></div>
    </section>

    <!-- TENTANG KAMI SECTION -->
    <section id="tentang" class="w-full bg-white pt-24 pb-0">
        <!-- Bagian Judul di Atas (Background Putih) -->
        <div class="max-w-4xl mx-auto px-6 text-center space-y-4 mb-20">
            <h2 class="text-4xl md:text-5xl font-extrabold text-black uppercase tracking-wide">
                TENTANG KAMI
            </h2>
            <p class="text-gray-600 text-base md:text-lg leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui
                diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex.
                Fusce sit amet viverra ante.
            </p>
            <!-- Garis kecil pemenang di bawah teks -->
            <div class="w-12 h-1 bg-black mx-auto mt-4"></div>
        </div>

        <!-- Bagian Bawah: Satu Bungkus dengan Background Gambar & Slider Card (4 per Slide) -->
        <div class="relative w-full bg-cover bg-center py-28 px-6 md:px-12"
            style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('{{ asset('img/contoh.jpeg') }}');"
            id="card-makanan-slider">

            <div class="max-w-7xl mx-auto relative">
                @if ($cardMakanans->count() > 0)
                    @php
                        $chunks = $cardMakanans->chunk(4);
                        $totalPages = $chunks->count();
                    @endphp

                    <!-- Viewport Slider -->
                    <div class="overflow-hidden pt-16 pb-4">
                        <div id="card-makanan-track" class="flex transition-transform duration-500 ease-out"
                            data-total-pages="{{ $totalPages }}" style="transform: translateX(0%);">

                            @foreach ($chunks as $chunk)
                                <!-- Satu Slide = Maksimal 4 Card -->
                                <div class="w-full shrink-0 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                    @foreach ($chunk as $item)
                                        <div
                                            class="relative bg-white rounded-2xl justify-between p-6 pt-16 shadow-xl flex flex-col items-center text-center mt-10 transition-transform duration-300 hover:scale-105">
                                            <!-- Gambar di Atas Card -->
                                            <div class="absolute -top-20 w-36 h-36 drop-shadow-xl">
                                                <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}"
                                                    class="w-full h-full object-contain">
                                            </div>
                                            <h3 class="text-xl font-extrabold text-black uppercase mb-2">
                                                {{ $item->judul }}</h3>
                                            <p class="text-gray-500 text-sm leading-relaxed">
                                                {{ $item->deskripsi }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <!-- Tombol Panah Kiri & Kanan -->
                    <button type="button" id="prev-card-makanan" aria-label="Sebelumnya"
                        class="w-11 h-11 rounded-full bg-white hover:bg-amber-400 text-black shadow-xl flex items-center justify-center transition transform hover:scale-105 cursor-pointer absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 md:-translate-x-5 z-20">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <button type="button" id="next-card-makanan" aria-label="Berikutnya"
                        class="w-11 h-11 rounded-full bg-white hover:bg-amber-400 text-black shadow-xl flex items-center justify-center transition transform hover:scale-105 cursor-pointer absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 md:translate-x-5 z-20">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                @else
                    <div class="text-center text-white py-10">
                        <p>Belum ada menu kartu makanan yang ditampilkan.</p>
                    </div>
                @endif
            </div>
        </div>

        <script>
            (function() {
                const track = document.getElementById('card-makanan-track');
                const prevBtn = document.getElementById('prev-card-makanan');
                const nextBtn = document.getElementById('next-card-makanan');

                if (!track || !prevBtn || !nextBtn) return;

                const totalPages = parseInt(track.dataset.totalPages || '1', 10);
                let currentPage = 0;

                function updateSlide() {
                    track.style.transform = `translateX(-${currentPage * 100}%)`;
                }

                nextBtn.addEventListener('click', function() {
                    if (totalPages <= 1) {
                        // Efek geser balik mulus kalau baru ada 1 halaman (<= 4 data)
                        track.style.transform = 'translateX(-12px)';
                        setTimeout(() => updateSlide(), 180);
                        return;
                    }
                    currentPage = (currentPage + 1) % totalPages;
                    updateSlide();
                });

                prevBtn.addEventListener('click', function() {
                    if (totalPages <= 1) {
                        track.style.transform = 'translateX(12px)';
                        setTimeout(() => updateSlide(), 180);
                        return;
                    }
                    currentPage = (currentPage - 1 + totalPages) % totalPages;
                    updateSlide();
                });
            })();
        </script>
    </section>


    <section id="berita" class="bg-gray-100 py-24">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <!-- Judul Section -->
            <h2 class="text-4xl md:text-5xl font-black text-black uppercase tracking-wide mb-12 text-center">
                BERITA KAMI
            </h2>

            <!-- KOLOM KIRI: Berita Utama yang Besar-->
            @if ($mainBerita)
                <!-- Layout Utama: Grid 2 Kolom (Kiri: Berita Utama/Besar, Kanan: Grid 4 Berita Kecil) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    <!-- KOLOM KIRI: Berita Utama yang Besar-->
                    @if ($mainBerita)
                        <div
                            class="lg:col-span-6 bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] overflow-hidden flex flex-col justify-between border border-gray-100 transition-transform duration-300 hover:scale-105">
                            <div>
                                <div class="h-80 w-full overflow-hidden ">
                                    <img src="{{ asset($mainBerita->img) }}" alt="{{ $mainBerita->judul }}"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="p-8">
                                    <h3 class="text-2xl md:text-3xl font-extrabold text-black uppercase mb-4">
                                        {{ $mainBerita->judul }}
                                    </h3>
                                    <p class="text-gray-600 text-lg leading-relaxed line-clamp-4">
                                        {{ $mainBerita->deskripsi }}
                                    </p>
                                </div>
                            </div>
                            <div class="px-8 pb-8 pt-2 flex items-center justify-between">
                                <a href="{{ route('berita.show', ['id' => $mainBerita->id, 'slug' => \Illuminate\Support\Str::slug($mainBerita->judul)]) }}"
                                    class="text-amber-500 hover:text-amber-600 text-base font-bold transition">
                                    Baca selengkapnya →
                                </a>
                                <span class="text-gray-400 font-bold tracking-widest text-lg">•••</span>
                            </div>
                        </div>
                    @endif

                    <!-- KOLOM KANAN: 4 Berita Kecil (Grid 2x2) -->
                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach ($beritaPendukung as $item)
                            <div
                                class="bg-white rounded-2xl shadow-[0_4px_20px_rgb(0,0,0,0.05)] overflow-hidden flex flex-col justify-between border border-gray-100 transition-transform duration-300 hover:scale-105">
                                <div>
                                    <div class="h-40 w-full overflow-hidden">
                                        <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-5">
                                        <h3 class="text-base font-extrabold text-black uppercase mb-2 line-clamp-1">
                                            {{ $item->judul }}
                                        </h3>
                                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-3">
                                            {{ $item->deskripsi }}
                                        </p>
                                    </div>
                                </div>
                                <div class="px-5 pb-5 pt-1 flex items-center justify-between">
                                    <a href="{{ route('berita.show', ['id' => $mainBerita->id, 'slug' => \Illuminate\Support\Str::slug($mainBerita->judul)]) }}"
                                        class="text-amber-500 hover:text-amber-600 text-xs font-semibold transition">
                                        Baca selengkapnya →
                                    </a>
                                    <span class="text-gray-400 font-bold tracking-widest text-sm">•••</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @else
                <div class="text-center py-10 text-gray-500 text-base">
                    Belum ada data berita yang tersedia di database.
                </div>
            @endif
        </div>
    </section>

    <!-- MODAL POP-UP BACA SELENGKAPNYA (Taruh di bawah section atau sebelum footer) -->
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


    <!-- GALERI KAMI SECTION -->
    <section id="galeri" class="w-full bg-white py-24 px-6 md:px-16">
        <div class="max-w-7xl mx-auto text-center">

            <!-- Judul Galeri -->
            <h2 class="text-4xl md:text-5xl font-black text-black uppercase tracking-wide mb-16">
                GALERI KAMI
            </h2>

            <!-- Grid Foto Galeri (Dinamis, Maksimal 8 Item) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                @php
                    $homeGaleris = \App\Models\Galeri::orderBy('urutan', 'asc')->take(8)->get();
                @endphp

                @forelse ($homeGaleris as $item)
                    <div
                        class="w-full h-80 rounded-3xl overflow-hidden shadow-lg border border-gray-100 transition-transform duration-300 hover:scale-105">
                        <img src="{{ asset($item->img) }}" alt="{{ $item->judul }}"
                            class="w-full h-full object-cover">
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-400 italic">
                        Belum ada foto galeri yang tersedia.
                    </div>
                @endforelse
            </div>

            <!-- Tombol Lihat Lebih Banyak -->
            <div class="inline-block transition-transform duration-300 hover:scale-105">
                <a href="{{ route('galeri') }}"
                    class="bg-black text-white font-bold uppercase tracking-widest px-12 py-4 rounded-xl text-sm shadow-xl hover:bg-gray-800 transition duration-300">
                    LIHAT LEBIH BANYAK
                </a>
            </div>

        </div>
    </section>


    <script>
        const navbar = document.getElementById('navbar');

        // Fungsi untuk mendeteksi posisi scroll halaman
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                // Tetap menempel di atas (fixed) & rata kiri (justify-start) saat di-scroll
                navbar.classList.remove('py-8', 'justify-between');
                navbar.classList.add('fixed', 'top-0', 'left-0', 'w-full', 'bg-white/90', 'backdrop-blur-md',
                    'px-8', 'md:px-16', 'py-5', 'justify-start', 'gap-8', 'shadow-md');
            } else {
                // Kembali ke posisi awal di bagian Home
                navbar.classList.remove('fixed', 'top-0', 'left-0', 'bg-white/90', 'backdrop-blur-md', 'py-5',
                    'justify-between', 'shadow-md');
                navbar.classList.add('w-full', 'px-8', 'md:px-16', 'py-8', 'justify-start', 'gap-8');
            }
        });
    </script>

    @include('layouts.app')

</body>

</html>

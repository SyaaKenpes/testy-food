<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR DI KIRI -->
        <aside
            class="w-64 shrink-0 bg-white text-gray-800 flex-col justify-between hidden md:flex border-r border-gray-200">
            <div>
                <!-- Logo / Judul Admin -->
                <div class="px-6 py-6 border-b border-gray-200">
                    <h2 class="text-xl font-black uppercase tracking-wider text-black">
                        Tasty Food <span class="text-amber-500 text-base font-extrabold">Admin</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Panel Pengelola Website</p>
                </div>

                <!-- Menu Navigasi -->
                <nav class="p-4 space-y-1.5">
                    <!-- 1. Dashboard -->
                    <a href="{{ route('admin.dashboard.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.dashboard.*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <i
                            class="fa-solid fa-gauge w-4 text-center {{ request()->routeIs('admin.dashboard.*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- 2. Tentang -->
                    <a href="{{ route('admin.tentang.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.tentang*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <i
                            class="fa-solid fa-circle-info w-4 text-center {{ request()->routeIs('admin.tentang*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                        <span>Tentang</span>
                    </a>

                    <!-- 3. Kelola Menu -->
                    <a href="{{ route('admin.card-makanan.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.card-makanan*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <i
                            class="fa-solid fa-utensils w-4 text-center {{ request()->routeIs('admin.card-makanan*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                        <span>Kelola Menu</span>
                    </a>

                    <!-- 4. Berita -->
                    <a href="{{ route('admin.berita.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.berita*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <i
                            class="fa-solid fa-newspaper w-4 text-center {{ request()->routeIs('admin.berita*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                        <span>Berita</span>
                    </a>

                    <!-- 5. Galeri -->
                    <a href="{{ route('admin.galeri.index') }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.galeri*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <i
                            class="fa-solid fa-images w-4 text-center {{ request()->routeIs('admin.galeri*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                        <span>Galeri</span>
                    </a>

                    <!-- 6. Kontak -->
                    <a href="{{ route('admin.kontak.index') }}"
                        class="flex items-center justify-between px-3.5 py-2.5 text-sm transition duration-150 {{ request()->routeIs('admin.kontak*') ? 'font-bold text-black bg-gray-50 border-l-2 border-black rounded-r-lg' : 'font-medium text-gray-600 hover:bg-gray-50 hover:text-black rounded-lg' }}">
                        <div class="flex items-center gap-3">
                            <i
                                class="fa-solid fa-address-book w-4 text-center {{ request()->routeIs('admin.kontak*') ? 'text-amber-600' : 'text-gray-400' }}"></i>
                            <span>Kontak</span>
                        </div>

                        <!-- Badge Notifikasi Dinamis (Jumlah Pesan Belum Terbaca) -->
                        @if (isset($unreadKontak) && $unreadKontak > 0)
                            <span id="badge-sidebar-kontak"
                                class="inline-block bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold px-2.5 py-0.5 rounded-full min-w-[24px] text-center">
                                {{ $unreadKontak }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- Tombol Logout di Bawah Sidebar -->
            <div class="p-4 border-t border-gray-200">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-white hover:bg-black text-black hover:text-white border border-black text-xs font-bold uppercase tracking-wider py-2.5 rounded-lg transition duration-200 cursor-pointer">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA DI KANAN -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center">
                <h1 class="text-lg font-extrabold text-black">@yield('header-title', 'Panel Admin')</h1>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-600">Halo, <strong
                            class="text-black">Admin</strong></span>
                    <a href="{{ url('/') }}" target="_blank"
                        class="text-xs font-semibold bg-white hover:bg-gray-50 text-black px-3 py-1.5 rounded-lg border border-gray-300 hover:border-black transition-transform duration-300 hover:scale-105">
                        Lihat Website <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-amber-600"></i>
                    </a>
                </div>
            </header>

            <main class="p-8 flex-1">
                @if (session('success'))
                    <div
                        class="mb-6 p-4 rounded-xl bg-white border border-gray-300 border-l-4 border-l-black text-gray-800 text-sm flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-check-circle text-amber-600"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 rounded-xl bg-white border border-red-200 border-l-4 border-l-red-600 text-red-700 text-sm flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>

</html>

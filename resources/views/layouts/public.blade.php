<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SiRuTe') }} - RW 13 Taman Alamanda</title>

    <!-- Google Font: Public Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased bg-[#F8F7FA] text-[#4B465C] selection:bg-[#7367F0] selection:text-white min-h-screen flex flex-col justify-between">

    <!-- PUBLIC HEADER & NAVIGATION -->
    <header x-data="{ mobileOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
        class="sticky top-0 z-50 transition-all duration-300 py-3.5 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto">
            <nav class="bg-white/95 backdrop-blur-md rounded-2xl px-5 py-3 border border-slate-200/80 shadow-vuexy-sm flex items-center justify-between transition-all"
                :class="{ 'shadow-vuexy py-2.5': scrolled }">

                <!-- Brand Logo -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#7367F0] to-[#9E95F5] text-white flex items-center justify-center font-black text-lg shadow-md shadow-[#7367F0]/30 group-hover:scale-105 transition-transform">
                        RT
                    </div>
                    <div>
                        <span
                            class="text-base font-bold text-[#4B465C] tracking-tight group-hover:text-[#7367F0] transition-colors">SiRuTe<span
                                class="text-[#7367F0]"> RW13</span></span>
                        <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Portal
                            RW 13</span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <div class="hidden lg:flex items-center gap-1.5 text-xs font-semibold text-[#4B465C]">
                    <a href="{{ route('public.home') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.home') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('public.statistik') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.statistik') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Statistik
                    </a>
                    <a href="{{ route('public.home') }}#profil"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all">
                        Pengurus
                    </a>
                    <a href="{{ route('public.berita') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.berita*') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Berita
                    </a>
                    <a href="{{ route('public.pengumuman') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.pengumuman') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Pengumuman
                    </a>

                    <a href="{{ route('public.agenda') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.agenda') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Agenda
                    </a>
                    <a href="{{ route('public.bank-sampah') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.bank-sampah') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        Bank Sampah
                    </a>
                    <a href="{{ route('public.umkm') }}"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all {{ request()->routeIs('public.umkm') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">
                        UMKM Warga
                    </a>
                    <a href="{{ route('public.home') }}#kontak"
                        class="px-3.5 py-2 rounded-lg hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all">
                        Kontak & Layanan
                    </a>
                </div>

                <!-- Right Action Buttons -->
                <div class="hidden sm:flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2 px-4 rounded-xl text-xs shadow-md shadow-[#7367F0]/25 transition-all flex items-center gap-1.5">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Dashboard Saya</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-[#7367F0] hover:bg-[#7367F0]/10 font-semibold py-2 px-4 rounded-xl text-xs transition-all border border-[#7367F0]/20">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-2 px-4 rounded-xl text-xs shadow-md shadow-[#7367F0]/25 transition-all flex items-center gap-1.5">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Daftar Warga</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileOpen = !mobileOpen"
                    class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-[#7367F0] hover:bg-slate-100 transition-colors">
                    <i class="fa-solid" :class="mobileOpen ? 'fa-xmark text-xl' : 'fa-bars text-xl'"></i>
                </button>
            </nav>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                style="display: none;"
                class="lg:hidden mt-2 bg-white rounded-2xl p-4 border border-slate-200 shadow-vuexy space-y-1 text-xs font-semibold">
                <a href="{{ route('public.home') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Beranda</a>
                <a href="{{ route('public.statistik') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0] {{ request()->routeIs('public.statistik') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">Data
                    Statistik RW & RT</a>
                <a href="{{ route('public.home') }}#profil" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Pengurus RW & RT</a>
                <a href="{{ route('public.pengumuman') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Pengumuman
                    Publik</a>
                <a href="{{ route('public.berita') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0] {{ request()->routeIs('public.berita*') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">Berita
                    Warga</a>
                <a href="{{ route('public.agenda') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Agenda &
                    Kegiatan</a>
                <a href="{{ route('public.bank-sampah') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0] {{ request()->routeIs('public.bank-sampah') ? 'bg-[#7367F0]/10 text-[#7367F0]' : '' }}">Bank
                    Sampah RT</a>
                <a href="{{ route('public.umkm') }}" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Direktori UMKM</a>
                <a href="{{ route('public.home') }}#kontak" @click="mobileOpen = false"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#7367F0]/10 hover:text-[#7367F0]">Kontak & Layanan</a>

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="w-full bg-[#7367F0] text-white text-center py-2.5 rounded-xl shadow-md">Dashboard
                            Saya</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="w-full text-[#7367F0] text-center border border-[#7367F0]/20 py-2.5 rounded-xl">Masuk
                            Portal</a>
                        <a href="{{ route('register') }}"
                            class="w-full bg-[#7367F0] text-white text-center py-2.5 rounded-xl shadow-md">Daftar Akun
                            Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN PUBLIC CONTENT -->
    <main class="mb-auto">
        {{ $slot }}
    </main>

    <!-- PUBLIC FOOTER -->
    <footer class="bg-white border-t border-slate-200/80 mt-16 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-slate-100">
                <!-- Brand Info -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-3">
                        <div
                            class="w-9 h-9 rounded-xl bg-[#7367F0] text-white flex items-center justify-center font-bold text-sm">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-6 h-6">
                        </div>
                        <span class="text-lg font-bold text-[#4B465C]">SiRuTe<span class="text-[#7367F0]">
                                RW13</span></span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Sistem Informasi Tata Kelola Lingkungan Rukun Tetangga (RT) yang transparan, modern, inklusif,
                        dan akuntabel.
                    </p>
                </div>

                <!-- Fast Links -->
                <div>
                    <h4 class="text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-4">Navigasi Utama</h4>
                    <ul class="space-y-2 text-xs text-slate-500 font-medium">
                        <li><a href="{{ route('public.home') }}" class="hover:text-[#7367F0] transition-colors">Beranda
                                Utama</a></li>
                        <li><a href="{{ route('public.statistik') }}"
                                class="hover:text-[#7367F0] transition-colors">Statistik Kependudukan RW & RT</a></li>
                        <li><a href="{{ route('public.pengumuman') }}"
                                class="hover:text-[#7367F0] transition-colors">Pengumuman Terbaru</a></li>
                        <li><a href="{{ route('public.berita') }}" class="hover:text-[#7367F0] transition-colors">Berita
                                & Kabar Warga</a></li>
                        <li><a href="{{ route('public.agenda') }}" class="hover:text-[#7367F0] transition-colors">Agenda
                                Kegiatan RT</a></li>
                        <li><a href="{{ route('public.bank-sampah') }}"
                                class="hover:text-[#7367F0] transition-colors">Laporan Bank Sampah RT</a></li>
                        <li><a href="{{ route('public.umkm') }}" class="hover:text-[#7367F0] transition-colors">Katalog
                                UMKM Warga</a></li>
                    </ul>
                </div>

                <!-- Services Info -->
                <div>
                    <h4 class="text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-4">Layanan Warga</h4>
                    <ul class="space-y-2 text-xs text-slate-500 font-medium">
                        <li><span class="hover:text-[#7367F0] transition-colors">Pengajuan Surat Pengantar</span></li>
                        <li><span class="hover:text-[#7367F0] transition-colors">Pembayaran Iuran Online</span></li>
                        <li><a href="{{ route('public.bank-sampah') }}"
                                class="hover:text-[#7367F0] transition-colors">Bank Sampah Digital</a></li>
                        <li><span class="hover:text-[#7367F0] transition-colors">Posyandu Balita & Lansia</span></li>
                        <li><span class="hover:text-[#7367F0] transition-colors">Jadwal Ronda & Siskamling</span></li>
                    </ul>
                </div>

                <!-- Contact & Balai RT -->
                <div>
                    <h4 class="text-xs font-bold text-[#4B465C] uppercase tracking-wider mb-4">Kontak RW 13</h4>
                    <ul class="space-y-2 text-xs text-slate-500 font-medium">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-[#7367F0] mt-0.5"></i>
                            <span>Kantor Sekretariat RW 13</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-[#7367F0]"></i>
                            <span>+62 811-9871-976 (Ketua RW)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-[#7367F0]"></i>
                            <span>[pengurusrw@blokc.web.id]</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} SiRuTe. Hak Cipta Dilindungi Undang-Undang.</p>
                <p class="font-medium">Powered By <span class="font-bold text-[#7367F0]">Pengurus RW 13</span></p>
            </div>
        </div>
    </footer>

</body>

</html>
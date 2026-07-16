<aside class="fixed inset-y-0 left-0 bg-white/40 backdrop-blur-xl shadow-glass border-r border-white/50 max-h-screen w-60 hidden md:block">
    <div class="flex flex-col justify-between h-full">
        <div class="flex-grow overflow-y-auto">
            <div class="px-4 py-6 text-center border-b border-white/30">
                <h1 class="text-2xl font-bold leading-none"><span class="text-soft-primary font-bold shadow-sm">Manage</span><span class="text-slate-700 drop-shadow-sm">RT</span></h1>
            </div>
            <div class="p-4">
                <ul class="space-y-1">
                    <!-- MENU UTAMA -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Menu Utama</li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center {{ request()->routeIs('dashboard') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('umkm-directory.index') }}" class="flex items-center {{ request()->routeIs('umkm-directory.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Direktori UMKM
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('chat.index') }}" class="flex items-center {{ request()->routeIs('chat.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            Chat RT
                        </a>
                    </li>

                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                    <!-- DATA & PENGGUNA -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Data & Pengguna</li>
                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                    <li>
                        @php $wargaRoute = auth()->user()->role_id == 4 ? route('warga.warga.index') : route('admin.warga.index'); @endphp
                        <a href="{{ $wargaRoute }}" class="flex items-center {{ request()->routeIs('admin.warga.*') || request()->routeIs('warga.warga.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Data Warga
                        </a>
                    </li>
                    @endif
                    @if(auth()->user()->role_id == 1)
                    <li>
                        <a href="{{ route('superadmin.users.index') }}" class="flex items-center {{ request()->routeIs('superadmin.users.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Kelola Akun
                        </a>
                    </li>
                    @endif
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <!-- KEUANGAN & KAS RT -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Keuangan & Kas RT</li>
                    @if(in_array(auth()->user()->role_id, [1, 2]))
                    <li>
                        <a href="{{ route('bendahara.jenis-iuran.index') }}" class="flex items-center {{ request()->routeIs('bendahara.jenis-iuran.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Jenis Iuran
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bendahara.periode.index') }}" class="flex items-center {{ request()->routeIs('bendahara.periode.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Periode Pembayaran
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bendahara.tagihan.index') }}" class="flex items-center {{ request()->routeIs('bendahara.tagihan.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Generate Tagihan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bendahara.pembayaran.index') }}" class="flex items-center {{ request()->routeIs('bendahara.pembayaran.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Pembayaran Kas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bendahara.pengeluaran.index') }}" class="flex items-center {{ request()->routeIs('bendahara.pengeluaran.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Pengeluaran RT
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <li>
                        @php $laporanRoute = auth()->user()->role_id == 4 ? route('warga.laporan.index') : route('bendahara.laporan.index'); @endphp
                        <a href="{{ $laporanRoute }}" class="flex items-center {{ request()->routeIs('bendahara.laporan.*') || request()->routeIs('warga.laporan.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Laporan Keuangan
                        </a>
                    </li>
                    @endif
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 3, 4]))
                    <!-- ADMINISTRASI & LAYANAN -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Administrasi & Layanan</li>
                    @if(in_array(auth()->user()->role_id, [1, 4]))
                    <li>
                        <a href="{{ route('warga.surat.index') }}" class="flex items-center {{ request()->routeIs('warga.surat.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Pengajuan Surat
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.surat.index') }}" class="flex items-center {{ request()->routeIs('admin.surat.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Kelola Surat (Admin)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 4]))
                    <li>
                        <a href="{{ route('warga.aspirasi.index') }}" class="flex items-center {{ request()->routeIs('warga.aspirasi.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            Aspirasi & Laporan
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.aspirasi.index') }}" class="flex items-center {{ request()->routeIs('admin.aspirasi.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                            Kelola Aspirasi (Admin)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 4]))
                    <li>
                        <a href="{{ route('warga.umkm.index') }}" class="flex items-center {{ request()->routeIs('warga.umkm.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Usaha Saya (UMKM)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.umkm.index') }}" class="flex items-center {{ request()->routeIs('admin.umkm.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Verifikasi UMKM (Admin)
                        </a>
                    </li>
                    @endif
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                    <!-- KEGIATAN & INFORMASI -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Kegiatan & Informasi</li>
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center {{ request()->routeIs('admin.pengumuman.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                            Pengumuman
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.agenda.index') }}" class="flex items-center {{ request()->routeIs('admin.agenda.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Agenda Kegiatan
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <li>
                        <a href="{{ route('warga.kegiatan.index') }}" class="flex items-center {{ request()->routeIs('warga.kegiatan.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Kegiatan RT (RSVP)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.kegiatan.index') }}" class="flex items-center {{ request()->routeIs('admin.kegiatan.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Kelola Event (Admin)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3, 4]))
                    <li>
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <a href="{{ route('admin.posyandu.index') }}" class="flex items-center {{ request()->routeIs('admin.posyandu.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                Posyandu
                            </a>
                        @else
                            <a href="{{ route('warga.posyandu.index') }}" class="flex items-center {{ request()->routeIs('warga.posyandu.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                Posyandu Warga
                            </a>
                        @endif
                    </li>
                    @endif
                    <li>
                        @php $rondaRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.ronda.index') : route('admin.ronda.index'); @endphp
                        <a href="{{ $rondaRoute }}" class="flex items-center {{ request()->routeIs('admin.ronda.*') || request()->routeIs('warga.ronda.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Keamanan / Ronda
                        </a>
                    </li>
                    @endif


                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                    <!-- EKONOMI & FASILITAS -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Ekonomi & Fasilitas</li>
                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <li>
                        <a href="{{ route('warga.setoran.index') }}" class="flex items-center {{ request()->routeIs('warga.setoran.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Bank Sampah
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 3]))
                    <li>
                        <div x-data="{ open: false }" class="mt-1">
                            <button @click="open = !open" class="flex items-center justify-between w-full text-soft-text hover:bg-white/50 hover:text-soft-primaryHover transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    Bank Sampah (Admin)
                                </div>
                                <svg class="w-4 h-4" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </button>
                            <div x-show="open" class="pl-4 mt-1 space-y-1">
                                @if(auth()->user()->role_id == 1)
                                <a href="{{ route('superadmin.bank-sampah-kategori.index') }}" class="block {{ request()->routeIs('superadmin.bank-sampah-kategori.*') ? 'text-soft-primary font-semibold' : 'text-soft-text hover:text-soft-primaryHover' }} transition-all duration-300 text-sm px-4 py-2">Kategori Sampah</a>
                                @endif
                                <a href="{{ route('admin.setoran.index') }}" class="block {{ request()->routeIs('admin.setoran.*') ? 'text-soft-primary font-semibold' : 'text-soft-text hover:text-soft-primaryHover' }} transition-all duration-300 text-sm px-4 py-2">Setoran Warga</a>
                                <a href="{{ route('admin.penarikan.index') }}" class="block {{ request()->routeIs('admin.penarikan.*') ? 'text-soft-primary font-semibold' : 'text-soft-text hover:text-soft-primaryHover' }} transition-all duration-300 text-sm px-4 py-2">Penarikan Saldo</a>
                            </div>
                        </div>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <li>
                        <a href="{{ route('warga.koperasi.index') }}" class="flex items-center {{ request()->routeIs('warga.koperasi.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Koperasi RT
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.koperasi.index') }}" class="flex items-center {{ request()->routeIs('admin.koperasi.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Koperasi Warga (Admin)
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                    <li>
                        <a href="{{ route('warga.rukem.index') }}" class="flex items-center {{ request()->routeIs('warga.rukem.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Rukun Kematian
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 3]))
                    <li>
                        <a href="{{ route('admin.rukem.index') }}" class="flex items-center {{ request()->routeIs('admin.rukem.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Kelola Rukun Kematian
                        </a>
                    </li>
                    @endif
                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                    <li>
                        @php $asetRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.aset.index') : route('admin.aset.index'); @endphp
                        <a href="{{ $asetRoute }}" class="flex items-center {{ request()->routeIs('admin.aset.*') || request()->routeIs('warga.aset.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            Inventaris Aset
                        </a>
                    </li>
                    <li>
                        @php $pinjamRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.peminjaman-aset.index') : route('admin.peminjaman-aset.index'); @endphp
                        <a href="{{ $pinjamRoute }}" class="flex items-center {{ request()->routeIs('admin.peminjaman-aset.*') || request()->routeIs('warga.peminjaman-aset.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Peminjaman Aset
                        </a>
                    </li>
                    @endif
                    @endif

                    @if(auth()->user()->role_id == 1)
                    <!-- PENGATURAN SISTEM -->
                    <li class="px-3 pt-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengaturan Sistem</li>
                    <li>
                        <a href="{{ route('superadmin.settings.index') }}" class="flex items-center {{ request()->routeIs('superadmin.settings.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Pengaturan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('superadmin.backup.index') }}" class="flex items-center {{ request()->routeIs('superadmin.backup.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Backup Database
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('superadmin.log.index') }}" class="flex items-center {{ request()->routeIs('superadmin.log.*') ? 'bg-soft-primary text-white shadow-glass' : 'text-soft-text hover:bg-white/50 hover:text-soft-primaryHover' }} transition-all duration-300 text-sm font-medium rounded-lg px-4 py-2.5 mt-1">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Log Aktivitas
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-medium rounded-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>

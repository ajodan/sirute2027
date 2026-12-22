<aside
    class="fixed inset-y-0 left-0 bg-white border-r border-slate-200/80 max-h-screen w-64 hidden md:block z-40 shadow-vuexy-sm">
    <div class="flex flex-col justify-between h-full">
        <div class="flex-grow overflow-y-auto custom-scrollbar">
            <!-- Vuexy Brand Logo Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] flex items-center justify-center text-white font-bold text-lg shadow-md shadow-[#7367F0]/30 group-hover:scale-105 transition-transform">
                        M
                    </div>
                    <div>
                        <span class="text-xl font-bold text-[#4B465C] tracking-tight">Manajemen <span
                                class="text-[#7367F0]">RT</span></span>
                        <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Portal
                            Manajemen RT</span>
                    </div>
                </a>
            </div>

            <!-- Vuexy Navigation List -->
            <div class="px-4 py-4">
                <ul class="space-y-1">
                    <!-- MENU UTAMA -->
                    <li class="px-3 pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menu Utama
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span>Dasbor</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('umkm-directory.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('umkm-directory.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span>Direktori UMKM</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('chat.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('chat.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                            <span>Chat RT</span>
                        </a>
                    </li>

                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4, 5]))
                        <!-- DATA & PENGGUNA -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Data &
                            Pengguna</li>
                        <li>
                            @php $wargaRoute = auth()->user()->role_id == 4 ? route('warga.warga.index') : route('admin.warga.index'); @endphp
                            <a href="{{ $wargaRoute }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.warga.*') || request()->routeIs('warga.warga.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                                <span>Data Warga</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.kartu-keluarga.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.kartu-keluarga.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z">
                                    </path>
                                </svg>
                                <span>Kartu Keluarga (KK)</span>
                            </a>
                        </li>
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.pengurus.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.pengurus.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                    <span>Pengurus RW & RT</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('admin.statistik-rw.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.statistik-rw.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                                <span>
                                    @if(in_array(auth()->user()->role->name ?? '', ['superadmin', 'bendahara']))
                                        Statistik RW
                                    @else
                                        Statistik {{ auth()->user()->rt ?? auth()->user()->wargaDetail?->rt ?? 'RT' }}
                                    @endif
                                </span>
                            </a>
                        </li>
                        <li>
                            <div x-data="{ open: {{ request()->routeIs('admin.dpt.*') ? 'true' : 'false' }} }" class="mt-1">
                                <button @click="open = !open"
                                    class="flex items-center justify-between w-full px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.dpt.*') ? 'bg-[#7367F0]/10 text-[#7367F0] font-semibold' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                            </path>
                                        </svg>
                                        <span>
                                            @if(in_array(auth()->user()->role->name ?? '', ['superadmin', 'bendahara']))
                                                DPT RW 13
                                            @else
                                                DPT {{ auth()->user()->rt ?? auth()->user()->wargaDetail?->rt ?? 'RT' }}
                                            @endif
                                        </span>
                                    </div>
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                                <div x-show="open" x-transition class="pl-9 mt-1 space-y-1">
                                    <a href="{{ route('admin.dpt.kk') }}"
                                        class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('admin.dpt.kk*') ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">
                                        Berdasarkan Kartu Keluarga
                                    </a>
                                    <a href="{{ route('admin.dpt.nik') }}"
                                        class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('admin.dpt.nik*') || (request()->routeIs('admin.dpt.index') && !request()->routeIs('admin.dpt.kk*')) ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">
                                        Berdasarkan NIK
                                    </a>
                                </div>
                            </div>
                        </li>

                        @if(auth()->user()->role_id == 1)
                            <li>
                                <a href="{{ route('admin.master.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.master.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4">
                                        </path>
                                    </svg>
                                    <span>Data Master</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->role_id == 1)
                            <li>
                                <a href="{{ route('superadmin.users.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('superadmin.users.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                    <span>Kelola Akun</span>
                                </a>
                            </li>
                        @endif
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 2, 5, 4]))
                        <!-- KEUANGAN & KAS RT -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Keuangan &
                            Kas RT</li>
                        @if(in_array(auth()->user()->role_id, [1, 2, 5]))
                            <li>
                                <a href="{{ route('bendahara.jenis-iuran.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.jenis-iuran.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span>Jenis Iuran</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('bendahara.periode.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.periode.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>Periode Pembayaran</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('bendahara.tagihan.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.tagihan.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                    <span>Generate Tagihan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('bendahara.pembayaran.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.pembayaran.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    <span>Pembayaran Kas</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('bendahara.pengeluaran.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.pengeluaran.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Pengeluaran RT</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            @php $laporanRoute = auth()->user()->role_id == 4 ? route('warga.laporan.index') : route('bendahara.laporan.index'); @endphp
                            <a href="{{ $laporanRoute }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('bendahara.laporan.*') || request()->routeIs('warga.laporan.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <span>Laporan Keuangan</span>
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 3, 4]))
                        <!-- ADMINISTRASI & LAYANAN -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Administrasi & Layanan</li>
                        @if(in_array(auth()->user()->role_id, [1, 4]))
                            <li>
                                <a href="{{ route('warga.surat.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.surat.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    <span>Pengajuan Surat</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.surat.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.surat.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    <span>Kelola Surat (Admin)</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 4]))
                            <li>
                                <a href="{{ route('warga.aspirasi.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.aspirasi.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                        </path>
                                    </svg>
                                    <span>Aspirasi & Laporan</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.aspirasi.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.aspirasi.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                        </path>
                                    </svg>
                                    <span>Kelola Aspirasi</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 4]))
                            <li>
                                <a href="{{ route('warga.umkm.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.umkm.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <span>Usaha Saya (UMKM)</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.umkm.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.umkm.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <span>Verifikasi UMKM</span>
                                </a>
                            </li>
                        @endif
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                        <!-- KEGIATAN & INFORMASI -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kegiatan &
                            Informasi</li>
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.pengumuman.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.pengumuman.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                                        </path>
                                    </svg>
                                    <span>Pengumuman</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.berita.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.berita.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                                        </path>
                                    </svg>
                                    <span>Berita</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.agenda.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.agenda.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>Agenda Kegiatan</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                            <li>
                                <a href="{{ route('warga.kegiatan.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.kegiatan.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>Kegiatan RT (RSVP)</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.kegiatan.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.kegiatan.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>Kelola Event</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3, 4]))
                            <li>
                                @if(in_array(auth()->user()->role_id, [1, 3]))
                                    <a href="{{ route('admin.posyandu.index') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.posyandu.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                            </path>
                                        </svg>
                                        <span>Posyandu</span>
                                    </a>
                                @else
                                    <a href="{{ route('warga.posyandu.index') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.posyandu.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                            </path>
                                        </svg>
                                        <span>Posyandu Warga</span>
                                    </a>
                                @endif
                            </li>
                        @endif
                        <li>
                            @php $rondaRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.ronda.index') : route('admin.ronda.index'); @endphp
                            <a href="{{ $rondaRoute }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.ronda.*') || request()->routeIs('warga.ronda.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                                <span>Keamanan / Ronda</span>
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                        <!-- EKONOMI & FASILITAS -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Ekonomi &
                            Fasilitas</li>
                        @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                            <li>
                                <a href="{{ route('warga.setoran.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.setoran.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    <span>Bank Sampah</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 2, 3]))
                            <li>
                                <div x-data="{ open: {{ request()->routeIs('superadmin.bank-sampah-kategori.*') || request()->routeIs('admin.setoran.*') || request()->routeIs('admin.penarikan.*') ? 'true' : 'false' }} }"
                                    class="mt-1">
                                    <button @click="open = !open"
                                        class="flex items-center justify-between w-full px-4 py-2.5 rounded-lg text-sm font-medium text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0] transition-all duration-200">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                                </path>
                                            </svg>
                                            <span>Bank Sampah Admin</span>
                                        </div>
                                        <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': open}"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <div x-show="open" class="pl-9 mt-1 space-y-1">
                                        @if(auth()->user()->role_id == 1)
                                            <a href="{{ route('superadmin.bank-sampah-kategori.index') }}"
                                                class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('superadmin.bank-sampah-kategori.*') ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">Kategori
                                                Sampah</a>
                                        @endif
                                        <a href="{{ route('admin.setoran.index') }}"
                                            class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('admin.setoran.*') ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">Setoran
                                            Warga</a>
                                        <a href="{{ route('admin.penarikan.index') }}"
                                            class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('admin.penarikan.*') ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">Penarikan
                                            Saldo</a>
                                        <a href="{{ route('public.bank-sampah') }}"
                                            class="block text-xs py-2 px-3 rounded-md transition-all {{ request()->routeIs('public.bank-sampah') || request()->routeIs('admin.bank-sampah.laporan') ? 'text-[#7367F0] font-semibold bg-[#7367F0]/10' : 'text-slate-500 hover:text-[#7367F0]' }}">Laporan
                                            Kegiatan RT</a>
                                    </div>
                                </div>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                            <li>
                                <a href="{{ route('warga.koperasi.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.koperasi.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span>Koperasi RT</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.koperasi.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.koperasi.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span>Koperasi Warga (Admin)</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 2, 4]))
                            <li>
                                <a href="{{ route('warga.rukem.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('warga.rukem.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <span>Rukun Kematian</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 3]))
                            <li>
                                <a href="{{ route('admin.rukem.index') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.rukem.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <span>Kelola Rukem</span>
                                </a>
                            </li>
                        @endif
                        @if(in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                            <li>
                                @php $asetRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.aset.index') : route('admin.aset.index'); @endphp
                                <a href="{{ $asetRoute }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.aset.*') || request()->routeIs('warga.aset.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    <span>Inventaris Aset</span>
                                </a>
                            </li>
                            <li>
                                @php $pinjamRoute = in_array(auth()->user()->role_id, [2, 4]) ? route('warga.peminjaman-aset.index') : route('admin.peminjaman-aset.index'); @endphp
                                <a href="{{ $pinjamRoute }}"
                                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.peminjaman-aset.*') || request()->routeIs('warga.peminjaman-aset.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>Peminjaman Aset</span>
                                </a>
                            </li>
                        @endif
                    @endif

                    @if(auth()->user()->role_id == 1)
                        <!-- PENGATURAN SISTEM -->
                        <li class="px-3 pt-5 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pengaturan
                            Sistem</li>
                        <li>
                            <a href="{{ route('superadmin.settings.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('superadmin.settings.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>Pengaturan App</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('superadmin.backup.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('superadmin.backup.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Backup Database</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('superadmin.log.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('superadmin.log.*') ? 'bg-gradient-to-r from-[#7367F0] to-[#8F85F3] text-white shadow-md shadow-[#7367F0]/25' : 'text-[#4B465C] hover:bg-[#7367F0]/10 hover:text-[#7367F0]' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <span>Log Aktivitas</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Sidebar Bottom Footer -->
        <div class="p-4 border-t border-slate-100 bg-[#F8F7FA]/50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#EA5455]/10 hover:bg-[#EA5455]/20 text-[#EA5455] font-semibold text-xs rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </div>
</aside>
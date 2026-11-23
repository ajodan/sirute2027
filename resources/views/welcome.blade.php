@php
    $frontendStatsData = [
        'RW' => [
            'name' => 'Seluruh ' . $rwName,
            'warga' => $totalWargaRw,
            'kk' => $totalKkRw,
            'laki' => array_sum(array_column($perRtStats, 'laki_laki')),
            'perempuan' => array_sum(array_column($perRtStats, 'perempuan')),
            'balita' => array_sum(array_column($perRtStats, 'balita')),
            'lansia' => array_sum(array_column($perRtStats, 'lansia')),
        ],
    ];
    foreach ($activeRts as $rtKey) {
        $st = $perRtStats[$rtKey] ?? [];
        $frontendStatsData[$rtKey] = [
            'name' => $rtKey,
            'warga' => $st['jumlah_warga'] ?? 0,
            'kk' => $st['jumlah_kk'] ?? 0,
            'laki' => $st['laki_laki'] ?? 0,
            'perempuan' => $st['perempuan'] ?? 0,
            'balita' => $st['balita'] ?? 0,
            'lansia' => $st['lansia'] ?? 0,
        ];
    }
@endphp

<x-public-layout>

    <!-- HERO SECTION -->
    <section class="py-12 lg:py-20 px-4 sm:px-8 max-w-7xl mx-auto">
        <div
            class="bg-gradient-to-br from-[#7367F0]/10 via-white to-[#28C76F]/5 rounded-3xl border border-slate-200/80 p-8 sm:p-14 shadow-vuexy relative overflow-hidden">
            <!-- Background Decorative Accents -->
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#7367F0]/15 blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#28C76F]/15 blur-3xl pointer-events-none">
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <span
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-xs font-bold uppercase tracking-wider">
                        <i class="fa-solid fa-city text-xs"></i>
                        Portal Resmi {{ $rwName }} & Seluruh RT
                    </span>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4B465C] leading-tight tracking-tight">
                        Transparansi & Layanan Warga <span class="text-[#7367F0]">{{ $rwName }}</span>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-500 max-w-2xl leading-relaxed">
                        Selamat datang di portal informasi publik **SiRuTe** {{ $rwName }}. Kami menghadirkan keterbukaan
                        informasi statistik kependudukan, pengumuman publik, transparansi kas, agenda kegiatan, serta direktori UMKM warga
                        yang tersusun per RW dan terbagi per rukun tetangga (RT).
                    </p>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                        <a href="{{ route('public.statistik') }}"
                            class="bg-[#7367F0] hover:bg-[#675DD8] text-white font-semibold py-3 px-6 rounded-xl shadow-md shadow-[#7367F0]/30 transition-all text-xs flex items-center gap-2">
                            <i class="fa-solid fa-chart-pie"></i>
                            <span>Data Statistik RW & RT</span>
                        </a>
                        <a href="{{ route('public.pengumuman') }}"
                            class="bg-white hover:bg-slate-50 text-[#4B465C] font-semibold py-3 px-6 rounded-xl border border-slate-200 shadow-vuexy-sm transition-all text-xs flex items-center gap-2">
                            <i class="fa-solid fa-newspaper text-[#7367F0]"></i>
                            <span>Pengumuman</span>
                        </a>
                        <a href="{{ route('public.transparansi') }}"
                            class="bg-white hover:bg-slate-50 text-[#4B465C] font-semibold py-3 px-6 rounded-xl border border-slate-200 shadow-vuexy-sm transition-all text-xs flex items-center gap-2">
                            <i class="fa-solid fa-chart-line text-[#28C76F]"></i>
                            <span>Transparansi Kas</span>
                        </a>
                    </div>
                </div>

                <!-- Live Quick Stats Card (Bisa dibagi per RW dan per RT secara interaktif) -->
                <div class="lg:col-span-5" x-data="{
                    activeRt: 'RW',
                    stats: @js($frontendStatsData),
                    get cur() { return this.stats[this.activeRt] || this.stats['RW']; }
                }">
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-xs font-bold text-[#4B465C] uppercase tracking-wider">Statistik Kependudukan</h3>
                                <p class="text-[11px] text-[#7367F0] font-semibold" x-text="'Wilayah: ' + cur.name"></p>
                            </div>
                            <span class="w-2 h-2 rounded-full bg-[#28C76F] animate-pulse"></span>
                        </div>

                        <!-- Pill Switcher RW / RT -->
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
                            <button type="button" @click="activeRt = 'RW'"
                                :class="activeRt === 'RW' ? 'bg-[#7367F0] text-white shadow-sm font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="px-3 py-1 rounded-lg text-[10px] transition-all shrink-0">
                                Seluruh {{ $rwName }}
                            </button>
                            @foreach ($activeRts as $rt)
                                <button type="button" @click="activeRt = '{{ $rt }}'"
                                    :class="activeRt === '{{ $rt }}' ? 'bg-[#7367F0] text-white shadow-sm font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                    class="px-3 py-1 rounded-lg text-[10px] transition-all shrink-0">
                                    {{ $rt }}
                                </button>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <!-- Stat 1: Total Warga -->
                            <div class="bg-[#F8F7FA] rounded-xl p-3.5 border border-slate-100">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xs mb-1.5">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase">Total Penduduk</span>
                                <h4 class="text-xl font-bold text-[#4B465C] mt-0.5 tabular-nums"
                                    x-text="cur.warga.toLocaleString('id-ID')"></h4>
                            </div>

                            <!-- Stat 2: Total KK -->
                            <div class="bg-[#F8F7FA] rounded-xl p-3.5 border border-slate-100">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xs mb-1.5">
                                    <i class="fa-solid fa-address-card"></i>
                                </div>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase">Kepala Keluarga</span>
                                <h4 class="text-xl font-bold text-[#4B465C] mt-0.5 tabular-nums"
                                    x-text="cur.kk.toLocaleString('id-ID') + ' KK'"></h4>
                            </div>

                            <!-- Stat 3: Laki-laki -->
                            <div class="bg-[#F8F7FA] rounded-xl p-3.5 border border-slate-100">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-xs mb-1.5">
                                    <i class="fa-solid fa-mars"></i>
                                </div>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase">Laki-laki</span>
                                <h4 class="text-lg font-bold text-[#00CFDD] mt-0.5 tabular-nums"
                                    x-text="cur.laki.toLocaleString('id-ID')"></h4>
                            </div>

                            <!-- Stat 4: Perempuan -->
                            <div class="bg-[#F8F7FA] rounded-xl p-3.5 border border-slate-100">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-xs mb-1.5">
                                    <i class="fa-solid fa-venus"></i>
                                </div>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase">Perempuan</span>
                                <h4 class="text-lg font-bold text-[#EA5455] mt-0.5 tabular-nums"
                                    x-text="cur.perempuan.toLocaleString('id-ID')"></h4>
                            </div>
                        </div>

                        <div class="pt-2 flex items-center justify-between border-t border-slate-100 text-xs">
                            <a href="{{ route('public.statistik') }}"
                                class="font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                                <span>Eksplorasi Statistik Lengkap</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                            <a href="{{ route('login') }}"
                                class="text-slate-400 hover:text-slate-600">
                                Portal Warga
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MENU QUICK ACCESS SECTION -->
    <section class="py-6 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-[#4B465C]">Menu & Fitur Publik Utama</h2>
            <p class="text-xs text-slate-400 mt-1">Akses cepat seluruh informasi publik dan layanan lingkungan {{ $rwName }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <!-- Menu 1: Statistik -->
            <a href="{{ route('public.statistik') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#7367F0] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors">Data Statistik</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Statistik penduduk per RW & rincian demografi tiap RT.</p>
            </a>

            <!-- Menu 2: Pengumuman -->
            <a href="{{ route('public.pengumuman') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#FF9F43] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#FF9F43] transition-colors">Pengumuman</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Informasi edaran resmi, jadwal, & imbauan penting.</p>
            </a>

            <!-- Menu 3: Agenda -->
            <a href="{{ route('public.agenda') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#28C76F] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#28C76F] transition-colors">Agenda RT & RW</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Jadwal gotong royong, posyandu, & ronda malam.</p>
            </a>

            <!-- Menu 4: Transparansi Kas -->
            <a href="{{ route('public.transparansi') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#00CFDD] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#00CFDD] transition-colors">Transparansi Kas</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Laporan penerimaan iuran & pengeluaran kas terbuka.</p>
            </a>

            <!-- Menu 5: Bank Sampah -->
            <a href="{{ route('public.bank-sampah') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#28C76F] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-recycle"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#28C76F] transition-colors">Bank Sampah</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Laporan kegiatan pilah sampah & tabungan per RT.</p>
            </a>

            <!-- Menu 6: UMKM Warga -->
            <a href="{{ route('public.umkm') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#EA5455] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-shop"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#EA5455] transition-colors">Katalog UMKM</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Dukungan produk lokal, kuliner, & jasa warga terdaftar.</p>
            </a>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════════════
         SECTION KHUSUS: DATA STATISTIK RW & PEMBAGIAN PER RT
    ══════════════════════════════════════════════════════════════════ --}}
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto" x-data="{
        viewRt: 'ALL'
    }">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-vuexy">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-[11px] font-bold text-[#7367F0] uppercase tracking-wider">Pusat Data Kependudukan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4B465C] mt-1">
                        Statistik Kependudukan {{ $rwName }} & Pembagian per RT
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1.5 max-w-2xl leading-relaxed">
                        Data kependudukan terpadu tingkat RW yang dirinci ke masing-masing wilayah Rukun Tetangga (RT).
                        Pilih tab wilayah di bawah untuk memfilter ringkasan RT.
                    </p>
                </div>
                <a href="{{ route('public.statistik') }}"
                    class="text-xs font-bold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1.5 shrink-0 bg-[#7367F0]/10 hover:bg-[#7367F0]/20 px-4 py-2.5 rounded-xl transition-all">
                    <span>Buka Portal Statistik Lengkap</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>

            <!-- Wilayah Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6 border-b border-slate-100">
                <button type="button" @click="viewRt = 'ALL'"
                    :class="viewRt === 'ALL'
                        ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'"
                    class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-2 shrink-0">
                    <i class="fa-solid fa-city text-xs"></i>
                    <span>Tinjauan Seluruh {{ $rwName }}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full"
                          :class="viewRt === 'ALL' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'">
                        {{ number_format($totalWargaRw, 0, ',', '.') }} Jiwa
                    </span>
                </button>
                @foreach ($activeRts as $rtKey)
                    @php $rtStat = $perRtStats[$rtKey] ?? []; @endphp
                    <button type="button" @click="viewRt = '{{ $rtKey }}'"
                        :class="viewRt === '{{ $rtKey }}'
                            ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'"
                        class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-2 shrink-0">
                        <i class="fa-solid fa-house-chimney-user text-xs"></i>
                        <span>{{ $rtKey }}</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full"
                              :class="viewRt === '{{ $rtKey }}' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'">
                            {{ number_format($rtStat['jumlah_warga'] ?? 0, 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Grid Kartu Pembagian RT -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @php $totalWargaRwBase = max($totalWargaRw, 1); @endphp
                @foreach ($activeRts as $rtKey)
                    @php
                        $stat = $perRtStats[$rtKey] ?? [];
                        $jWarga = $stat['jumlah_warga'] ?? 0;
                        $jKk = $stat['jumlah_kk'] ?? 0;
                        $jLaki = $stat['laki_laki'] ?? 0;
                        $jPerempuan = $stat['perempuan'] ?? 0;
                        $pctWarga = round(($jWarga / $totalWargaRwBase) * 100, 1);
                    @endphp
                    <div x-show="viewRt === 'ALL' || viewRt === '{{ $rtKey }}'"
                         x-transition:enter="transition ease-out duration-200"
                         class="bg-[#F8F7FA] rounded-2xl p-5 border border-slate-200/80 hover:shadow-vuexy-sm transition-all flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm text-white
                                        @if($loop->index === 0) bg-gradient-to-br from-[#7367F0] to-[#9E95F5]
                                        @elseif($loop->index === 1) bg-gradient-to-br from-[#28C76F] to-[#5AE299]
                                        @elseif($loop->index === 2) bg-gradient-to-br from-[#FF9F43] to-[#FFBF78]
                                        @else bg-gradient-to-br from-[#00CFDD] to-[#40DFEB] @endif">
                                        {{ str_replace('RT ', '', $rtKey) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-[#4B465C] text-base group-hover:text-[#7367F0] transition-colors">{{ $rtKey }}</h4>
                                        <span class="text-[10px] text-slate-400 font-semibold">{{ $rwName }}</span>
                                    </div>
                                </div>
                                <span class="badge-vuexy-primary text-[10px] font-bold">{{ $pctWarga }}% RW</span>
                            </div>

                            <!-- Metrik Warga & KK -->
                            <div class="grid grid-cols-2 gap-2.5 mb-4">
                                <div class="bg-white rounded-xl p-3 border border-slate-100">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Penduduk</span>
                                    <span class="text-base font-black text-[#4B465C] tabular-nums mt-0.5 block">
                                        {{ number_format($jWarga, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="bg-white rounded-xl p-3 border border-slate-100">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Kartu Keluarga</span>
                                    <span class="text-base font-black text-[#4B465C] tabular-nums mt-0.5 block">
                                        {{ number_format($jKk, 0, ',', '.') }} KK
                                    </span>
                                </div>
                            </div>

                            <!-- Gender & Usia Detail -->
                            <div class="space-y-1.5 text-xs pb-3 border-b border-slate-200/60">
                                <div class="flex justify-between items-center text-[11px]">
                                    <span class="text-slate-500"><i class="fa-solid fa-mars text-[#00CFDD] mr-1"></i> Laki-laki</span>
                                    <span class="font-bold text-[#4B465C] tabular-nums">{{ number_format($jLaki, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[11px]">
                                    <span class="text-slate-500"><i class="fa-solid fa-venus text-[#EA5455] mr-1"></i> Perempuan</span>
                                    <span class="font-bold text-[#4B465C] tabular-nums">{{ number_format($jPerempuan, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[11px]">
                                    <span class="text-slate-500"><i class="fa-solid fa-baby text-[#28C76F] mr-1"></i> Balita / Lansia</span>
                                    <span class="font-bold text-slate-600 tabular-nums">{{ $stat['balita'] ?? 0 }} / {{ $stat['lansia'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Link -->
                        <div class="pt-3 mt-1">
                            <a href="{{ route('public.statistik', ['rt' => $rtKey]) }}"
                                class="w-full bg-white hover:bg-[#7367F0] text-slate-600 hover:text-white border border-slate-200 hover:border-[#7367F0] py-2 px-3 rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-1.5 shadow-sm">
                                <span>Detail Demografi {{ $rtKey }}</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PROFIL PENGURUS SECTION (BERDASARKAN RW & DIDETAILKAN PER RT) -->
    <section id="profil" class="py-12 px-4 sm:px-8 max-w-7xl mx-auto" x-data="{
        activePengurusTab: '{{ request('tab_pengurus', 'RW') }}'
    }">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-vuexy">
            {{-- Header Section --}}
            <div class="text-center max-w-3xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-users-gear text-xs"></i>
                    Aparatur Lingkungan {{ $rwName }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4B465C] mt-2">
                    Profil & Struktur Pengurus Lingkungan
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-2 leading-relaxed">
                    Sinergi aparatur kepengurusan warga tingkat Rukun Warga ({{ $rwName }}) yang mengayomi, mengoordinasikan,
                    dan melayani seluruh warga bersama jajaran pengurus di setiap Rukun Tetangga (RT).
                </p>
            </div>

            {{-- Wilayah Tabs Switcher --}}
            <div class="bg-[#F8F7FA] rounded-2xl p-2 border border-slate-200/60 mb-8 flex items-center justify-center flex-wrap gap-2">
                {{-- Tab Pengurus RW --}}
                <button type="button" @click="activePengurusTab = 'RW'"
                    :class="activePengurusTab === 'RW'
                        ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                        : 'bg-white text-slate-600 hover:bg-slate-50 font-semibold'"
                    class="px-5 py-2.5 rounded-xl text-xs transition-all flex items-center gap-2">
                    <i class="fa-solid fa-city text-xs"></i>
                    <span>Pengurus Inti {{ $rwName }}</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full"
                          :class="activePengurusTab === 'RW' ? 'bg-white/20 text-white' : 'bg-[#7367F0]/10 text-[#7367F0]'">
                        Tingkat RW
                    </span>
                </button>

                {{-- Tabs Pengurus per RT --}}
                @foreach ($activeRts as $rtKey)
                    <button type="button" @click="activePengurusTab = '{{ $rtKey }}'"
                        :class="activePengurusTab === '{{ $rtKey }}'
                            ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                            : 'bg-white text-slate-600 hover:bg-slate-50 font-semibold'"
                        class="px-4 py-2.5 rounded-xl text-xs transition-all flex items-center gap-2">
                        <i class="fa-solid fa-house-chimney-user text-xs"></i>
                        <span>Pengurus {{ $rtKey }}</span>
                    </button>
                @endforeach
            </div>

            {{-- ══════════════════════════════════════════════════════════════════
                 TAMPILAN 1: PENGURUS TINGKAT RW (SELURUH RW 13)
            ══════════════════════════════════════════════════════════════════ --}}
            <div x-show="activePengurusTab === 'RW'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-[#4B465C] flex items-center gap-2">
                            <span>Dewan Pengurus Terpadu {{ $rwName }}</span>
                            <span class="badge-vuexy-primary text-[10px]">Pusat Koordinasi</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Memimpin kebijakan strategis, rekonsiliasi kas, serta harmonisasi hubungan sosial warga.</p>
                    </div>
                    <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100 self-start sm:self-auto">
                        <i class="fa-solid fa-shield-halved text-[#7367F0] mr-1"></i> Masa Bakti Aktif
                    </span>
                </div>

                {{-- 5 Cards Pengurus Inti RW --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                    @foreach ($pengurusData['rw'] as $pengurus)
                        <div class="bg-[#F8F7FA] rounded-2xl p-6 border border-slate-200/60 hover:shadow-vuexy-sm transition-all flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl font-bold shrink-0 shadow-sm"
                                         style="background-color: {{ $pengurus['badge_color'] }}15; color: {{ $pengurus['badge_color'] }};">
                                        <i class="fa-solid {{ $pengurus['icon'] }}"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md inline-block mb-1"
                                              style="background-color: {{ $pengurus['badge_color'] }}15; color: {{ $pengurus['badge_color'] }};">
                                            {{ $pengurus['role_badge'] }}
                                        </span>
                                        <h4 class="text-base font-bold text-[#4B465C] truncate group-hover:text-[#7367F0] transition-colors">
                                            {{ $pengurus['nama'] }}
                                        </h4>
                                        <p class="text-xs font-semibold text-slate-500">{{ $pengurus['jabatan'] }}</p>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                    {{ $pengurus['deskripsi'] }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-medium">
                                    <i class="fa-solid fa-phone text-slate-400 mr-1.5"></i>{{ $pengurus['kontak'] }}
                                </span>
                                @if(!empty($pengurus['kontak']))
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pengurus['kontak']) }}" target="_blank"
                                       class="text-[#28C76F] hover:underline font-bold text-[11px] flex items-center gap-1">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>Hubungi</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Direktori Ketua RT di Bawah Naungan RW --}}
                <div class="bg-gradient-to-br from-[#7367F0]/5 via-white to-slate-50 rounded-2xl p-6 border border-[#7367F0]/20">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h4 class="text-sm font-bold text-[#4B465C] flex items-center gap-2">
                                <i class="fa-solid fa-network-wired text-[#7367F0]"></i>
                                <span>Direktori Pengurus Rukun Tetangga (RT) di Wilayah {{ $rwName }}</span>
                            </h4>
                            <p class="text-xs text-slate-400 mt-0.5">Daftar pimpinan lingkungan RT yang terintegrasi di bawah naungan {{ $rwName }}.</p>
                        </div>
                        <span class="badge-vuexy-primary text-[10px]">{{ count($activeRts) }} Rukun Tetangga</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($activeRts as $rtKey)
                            @php
                                $rtP = $pengurusData['perRt'][$rtKey] ?? [];
                                $ketuaRt = $rtP['ketua'] ?? [];
                                $bendaharaRt = $rtP['bendahara'] ?? [];
                                $st = $perRtStats[$rtKey] ?? [];
                            @endphp
                            <div class="bg-white rounded-xl p-4 border border-slate-200/70 shadow-sm hover:shadow-vuexy-sm transition-all flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-[#7367F0]/10 text-[#7367F0] font-bold text-xs flex items-center justify-center">
                                                {{ str_replace('RT ', '', $rtKey) }}
                                            </div>
                                            <h5 class="font-bold text-sm text-[#4B465C]">{{ $rtKey }}</h5>
                                        </div>
                                        <span class="text-[10px] font-semibold text-slate-400">{{ $rwName }}</span>
                                    </div>

                                    <div class="space-y-1.5 text-xs mb-3">
                                        <div>
                                            <span class="text-[10px] text-slate-400 block">Ketua RT:</span>
                                            <span class="font-bold text-[#4B465C] block truncate">{{ $ketuaRt['nama'] ?? 'Ketua ' . $rtKey }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 block">Bendahara RT:</span>
                                            <span class="font-medium text-slate-600 block truncate">{{ $bendaharaRt['nama'] ?? 'Bendahara ' . $rtKey }}</span>
                                        </div>
                                        <div class="pt-1 text-[11px] text-slate-400">
                                            <i class="fa-solid fa-users text-[#7367F0] mr-1"></i>
                                            <span>{{ number_format($st['jumlah_warga'] ?? 0, 0, ',', '.') }} Jiwa ({{ $st['jumlah_kk'] ?? 0 }} KK)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-100">
                                    <button type="button" @click="activePengurusTab = '{{ $rtKey }}'"
                                        class="w-full bg-[#7367F0]/10 hover:bg-[#7367F0] text-[#7367F0] hover:text-white py-1.5 px-3 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-1">
                                        <span>Buka Pengurus {{ $rtKey }}</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════════════
                 TAMPILAN 2..5: DIDETAILKAN PER RT (RT 01 s/d RT 04)
            ══════════════════════════════════════════════════════════════════ --}}
            @foreach ($activeRts as $rtKey)
                @php
                    $rtPengurus = $pengurusData['perRt'][$rtKey] ?? [];
                    $st = $perRtStats[$rtKey] ?? [];
                @endphp
                <div x-show="activePengurusTab === '{{ $rtKey }}'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display: none;">

                    {{-- RT Header Banner --}}
                    <div class="bg-[#F8F7FA] rounded-2xl p-6 border border-slate-200/80 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-[#7367F0] text-white flex items-center justify-center font-black text-xl shrink-0 shadow-md shadow-[#7367F0]/30">
                                {{ str_replace('RT ', '', $rtKey) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xl font-bold text-[#4B465C]">Struktur Pengurus Lingkungan {{ $rtKey }}</h3>
                                    <span class="badge-vuexy-primary text-[10px] font-bold">Wilayah {{ $rwName }}</span>
                                </div>
                                <p class="text-xs text-slate-400 mt-1">
                                    Melayani {{ number_format($st['jumlah_warga'] ?? 0, 0, ',', '.') }} jiwa penduduk terdaftar dalam {{ $st['jumlah_kk'] ?? 0 }} Kartu Keluarga di wilayah {{ $rtKey }}.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 self-start sm:self-auto">
                            <button type="button" @click="activePengurusTab = 'RW'"
                                class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 px-4 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-arrow-left"></i>
                                <span>Kembali ke Pengurus {{ $rwName }}</span>
                            </button>
                        </div>
                    </div>

                    {{-- Grid 4 Card Pengurus RT --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                        @php
                            $roles = [
                                'ketua' => ['badge' => 'Ketua RT', 'color' => '#7367F0'],
                                'sekretaris' => ['badge' => 'Sekretaris', 'color' => '#00CFDD'],
                                'bendahara' => ['badge' => 'Bendahara', 'color' => '#28C76F'],
                                'keamanan' => ['badge' => 'Keamanan', 'color' => '#FF9F43'],
                            ];
                        @endphp

                        @foreach ($roles as $roleKey => $roleMeta)
                            @php $p = $rtPengurus[$roleKey] ?? []; @endphp
                            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all flex flex-col justify-between group">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md"
                                              style="background-color: {{ $roleMeta['color'] }}15; color: {{ $roleMeta['color'] }};">
                                            {{ $roleMeta['badge'] }}
                                        </span>
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm"
                                             style="background-color: {{ $roleMeta['color'] }}15; color: {{ $roleMeta['color'] }};">
                                            <i class="fa-solid {{ $p['icon'] ?? 'fa-user' }}"></i>
                                        </div>
                                    </div>

                                    <h4 class="text-sm font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors mb-0.5">
                                        {{ $p['nama'] ?? '-' }}
                                    </h4>
                                    <p class="text-[11px] font-semibold text-slate-400 mb-2.5">{{ $p['jabatan'] ?? '-' }}</p>

                                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                        {{ $p['deskripsi'] ?? '-' }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-400 text-[11px]">
                                        <i class="fa-solid fa-phone mr-1"></i>{{ $p['kontak'] ?? '-' }}
                                    </span>
                                    @if(!empty($p['kontak']))
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $p['kontak']) }}" target="_blank"
                                           class="text-[#28C76F] hover:underline font-bold text-[11px] flex items-center gap-1">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                            <span>Chat</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Info Pelayanan & Balai RT --}}
                    <div class="bg-[#F8F7FA] rounded-2xl p-5 border border-slate-200/60 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#4B465C]">Jam Pelayanan Warga</h5>
                                <p class="text-slate-400 mt-0.5">Senin - Sabtu: 08:00 - 20:00 WIB (Persuratan & Pelayanan)</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-envelope-open-text"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#4B465C]">Layanan Mandiri Warga</h5>
                                <p class="text-slate-400 mt-0.5">Pengajuan surat pengantar & konfirmasi iuran dapat diakses 24 jam via portal.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#4B465C]">Pos Keamanan & Balai {{ $rtKey }}</h5>
                                <p class="text-slate-400 mt-0.5">Lingkungan pemukiman {{ $rtKey }}, terintegrasi bersama Balai Terpadu {{ $rwName }}.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- PENGUMUMAN PUBLIK SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#4B465C]">Pengumuman Publik Terbaru</h2>
                <p class="text-xs text-slate-400 mt-1">Informasi resmi terkini yang wajib diketahui seluruh warga</p>
            </div>
            <a href="{{ route('public.pengumuman') }}"
                class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                <span>Lihat Semua Pengumuman</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($pengumumanList as $item)
                <div
                    class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm flex flex-col justify-between hover:shadow-vuexy transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full
                                                {{ $item->prioritas == 'tinggi' ? 'bg-[#EA5455]/10 text-[#EA5455]' : ($item->prioritas == 'sedang' ? 'bg-[#FF9F43]/10 text-[#FF9F43]' : 'bg-[#7367F0]/10 text-[#7367F0]') }}">
                                Prioritas {{ $item->prioritas }}
                            </span>
                            <span class="text-[11px] text-slate-400"><i
                                    class="fa-regular fa-clock mr-1"></i>{{ date('d M Y', strtotime($item->tanggal_publish)) }}</span>
                        </div>
                        <h3 class="font-bold text-[#4B465C] text-sm leading-snug mb-2 line-clamp-2">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">{!! nl2br(e($item->konten)) !!}</p>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-white rounded-xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                    Belum ada pengumuman publik yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- AGENDA & TRANSPARANSI KAS SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Agenda Mendatang -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#4B465C]">Agenda Kegiatan Mendatang</h3>
                        <p class="text-xs text-slate-400">Jadwal acara & kebersamaan warga</p>
                    </div>
                    <a href="{{ route('public.agenda') }}"
                        class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8]">Semua →</a>
                </div>

                <div class="space-y-4">
                    @forelse($agendaList as $agenda)
                        <div class="flex gap-4 items-start border-b border-slate-100 pb-3.5 last:border-0 last:pb-0">
                            <div
                                class="bg-[#7367F0]/10 text-[#7367F0] rounded-xl p-2.5 text-center min-w-[54px] shrink-0 border border-[#7367F0]/20">
                                <span
                                    class="block text-lg font-bold leading-none">{{ date('d', strtotime($agenda->tanggal_mulai)) }}</span>
                                <span
                                    class="text-[10px] uppercase font-bold mt-1 block">{{ date('M', strtotime($agenda->tanggal_mulai)) }}</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-[#4B465C] text-sm">{{ $agenda->judul }}</h4>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{!! nl2br(e($agenda->deskripsi)) !!}</p>
                                @if($agenda->lokasi)
                                    <div class="flex items-center text-slate-400 text-[11px] mt-1.5 gap-1">
                                        <i class="fa-solid fa-location-dot text-[#7367F0]"></i>
                                        <span>{{ $agenda->lokasi }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada agenda mendatang yang terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <!-- Transparansi Ringkasan Kas -->
            <div
                class="lg:col-span-6 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-[#4B465C]">Grafik Arus Kas RT (6 Bulan)</h3>
                            <p class="text-xs text-slate-400">Penerimaan & pengeluaran publik</p>
                        </div>
                        <a href="{{ route('public.transparansi') }}"
                            class="text-xs font-semibold text-[#28C76F] hover:underline">Laporan Detail →</a>
                    </div>

                    <div class="relative h-56 mb-4">
                        <canvas id="publicKasChart"></canvas>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-3 text-center">
                    <div class="bg-[#28C76F]/10 rounded-xl p-2.5">
                        <span class="text-[10px] text-[#28C76F] font-bold uppercase">Total Pemasukan</span>
                        <p class="text-sm font-bold text-[#4B465C]">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="bg-[#EA5455]/10 rounded-xl p-2.5">
                        <span class="text-[10px] text-[#EA5455] font-bold uppercase">Total Pengeluaran</span>
                        <p class="text-sm font-bold text-[#4B465C]">Rp
                            {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG UMKM WARGA SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#4B465C]">Katalog UMKM Warga RT</h2>
                <p class="text-xs text-slate-400 mt-1">Dukung usaha lokal & produk kreatif warga di lingkungan kita</p>
            </div>
            <a href="{{ route('public.umkm') }}"
                class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                <span>Lihat Seluruh Katalog</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($umkmList as $umkm)
                <div
                    class="bg-white rounded-xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden hover:shadow-vuexy transition-all group">
                    <div
                        class="h-36 bg-gradient-to-tr from-[#7367F0]/20 to-[#00CFDD]/20 flex items-center justify-center relative">
                        @if($umkm->foto)
                            <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama_usaha }}"
                                class="w-full h-full object-cover">
                        @else
                            <i class="fa-solid fa-store text-4xl text-[#7367F0]/40"></i>
                        @endif
                        <span
                            class="absolute top-3 right-3 badge-vuexy-primary text-[10px] capitalize">{{ $umkm->kategori ?? 'Usaha Warga' }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-[#4B465C] text-sm group-hover:text-[#7367F0] transition-colors">
                            {{ $umkm->nama_usaha }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-1 line-clamp-2">{!! nl2br(e($umkm->deskripsi)) !!}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium"><i
                                    class="fa-solid fa-user text-slate-400 mr-1"></i>{{ $umkm->pemilik ?? 'Warga RT' }}</span>
                            @if($umkm->kontak)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->kontak) }}" target="_blank"
                                    class="bg-[#28C76F] hover:bg-[#21b262] text-white px-3 py-1 rounded-lg text-[11px] font-bold flex items-center gap-1 transition-colors">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>Hubungi</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-white rounded-xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                    Belum ada UMKM warga yang terdaftar dalam katalog publik.
                </div>
            @endforelse
        </div>
    </section>

    <!-- KONTAK & BALAI RT SECTION -->
    <section id="kontak" class="py-12 px-4 sm:px-8 max-w-7xl mx-auto">
        <div
            class="bg-gradient-to-tr from-[#7367F0] to-[#8F85F3] rounded-3xl p-8 sm:p-12 text-white shadow-vuexy-lg relative overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Sekretariat Balai RT</h3>
                    <p class="text-xs text-white/80 leading-relaxed">Balai Warga RT 05 / RW 02, Komplek Melati Indah,
                        Kelurahan Asri.</p>
                </div>

                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Kontak Pengurus RT</h3>
                    <p class="text-xs text-white/80 leading-relaxed">+62 812-3456-7890 (WhatsApp Ketua RT)<br>Pelayanan
                        jam 08:00 - 20:00 WIB</p>
                </div>

                <div>
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-1">Portal Khusus Warga</h3>
                    <p class="text-xs text-white/80 leading-relaxed mb-3">Untuk pengajuan surat pengantar dan upload
                        bukti iuran, silakan masuk ke portal.</p>
                    <a href="{{ route('login') }}"
                        class="inline-block bg-white text-[#7367F0] font-bold py-2 px-5 rounded-xl text-xs shadow-md hover:bg-slate-100 transition-colors">
                        Masuk Akun Warga
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Chart Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kasData = @json($kasTrend);
            const ctx = document.getElementById('publicKasChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: kasData.labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: kasData.pemasukan,
                            backgroundColor: '#28C76F',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pengeluaran',
                            data: kasData.pengeluaran,
                            backgroundColor: '#EA5455',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { color: '#808390', font: { size: 10 } } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans', size: 11 } } }
                    }
                }
            });
        });
    </script>
</x-public-layout>
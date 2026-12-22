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

    <!-- HERO BANNER SECTION (SESUAI FRAME FRONTEND) -->
    <section class="pt-6 pb-2 px-4 sm:px-8 max-w-7xl mx-auto" x-data="{
        activeSlide: 0,
        total: {{ isset($banners) ? $banners->count() : 0 }},
        init() {
            if (this.total > 1) {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.total;
                }, 5000);
            }
        }
    }">
        @if(isset($banners) && $banners->isNotEmpty())
            <div class="relative w-full h-[240px] sm:h-[360px] lg:h-[440px] rounded-3xl overflow-hidden border border-slate-200/80 bg-slate-900 shadow-vuexy">
                @foreach($banners as $idx => $banner)
                    <div x-show="activeSlide === {{ $idx }}"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="absolute inset-0 w-full h-full">
                        @if($banner->link)
                            <a href="{{ $banner->link }}" class="block w-full h-full">
                                <img src="{{ asset('storage/' . $banner->gambar) }}"
                                     alt="{{ $banner->judul ?? 'Banner ' . $rwName }}"
                                     class="w-full h-full object-cover">
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $banner->gambar) }}"
                                 alt="{{ $banner->judul ?? 'Banner ' . $rwName }}"
                                 class="w-full h-full object-cover">
                        @endif

                        @if($banner->judul || $banner->deskripsi)
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/40 to-transparent py-6 px-6 sm:px-10 text-white pointer-events-none">
                                @if($banner->judul)
                                    <h2 class="text-lg sm:text-2xl lg:text-3xl font-extrabold leading-snug">{{ $banner->judul }}</h2>
                                @endif
                                @if($banner->deskripsi)
                                    <p class="text-xs sm:text-sm text-white/90 mt-1 max-w-2xl line-clamp-2">{{ $banner->deskripsi }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach

                @if($banners->count() > 1)
                    <!-- Tombol Navigasi Prev / Next -->
                    <button type="button"
                            @click="activeSlide = (activeSlide - 1 + total) % total"
                            class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#4B465C] shadow-lg flex items-center justify-center text-sm transition-all z-10">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button"
                            @click="activeSlide = (activeSlide + 1) % total"
                            class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/85 hover:bg-white text-[#4B465C] shadow-lg flex items-center justify-center text-sm transition-all z-10">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                    <!-- Indikator Dots -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10">
                        @foreach($banners as $idx => $banner)
                            <button type="button" @click="activeSlide = {{ $idx }}"
                                    :class="activeSlide === {{ $idx }} ? 'w-7 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                                    class="h-2.5 rounded-full transition-all"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <!-- Default Banner Fallback sesuai frame frontend jika belum ada banner yang diupload -->
            <div class="relative w-full h-[240px] sm:h-[340px] lg:h-[400px] rounded-3xl overflow-hidden border border-slate-200/80 bg-gradient-to-r from-[#7367F0] via-[#8F85F3] to-[#28C76F] flex flex-col items-center justify-center text-center px-6 text-white shadow-vuexy">
                <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-3xl mb-4 shadow-inner">
                    <i class="fa-solid fa-city"></i>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-white/20 text-[11px] font-bold uppercase tracking-wider mb-2">
                    Portal Resmi Warga
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold leading-snug">{{ $rwName }} Taman Alamanda</h2>
                <p class="text-xs sm:text-sm text-white/90 mt-2 max-w-xl leading-relaxed">
                    Bersatu membangun lingkungan yang aman, bersih, transparan, dan harmonis.
                </p>
            </div>
        @endif
    </section>

    <!-- REKAP STATISTIK KEPENDUDUKAN SECTION -->
    <section class="pt-8 pb-4 px-4 sm:px-8 max-w-7xl mx-auto" x-data="{
        activeRt: 'RW',
        stats: @js($frontendStatsData),
        get cur() { return this.stats[this.activeRt] || this.stats['RW']; }
    }">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-vuexy space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#28C76F] animate-pulse"></span>
                        <span class="text-[11px] font-bold text-[#7367F0] uppercase tracking-wider">Rekap Data Real-Time</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#4B465C] mt-1">
                        Rekap Statistik Kependudukan <span class="text-[#7367F0]" x-text="cur.name"></span>
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="activeRt = 'RW'"
                        :class="activeRt === 'RW' ? 'bg-[#7367F0] text-white shadow-sm font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'"
                        class="px-3.5 py-2 rounded-xl text-xs transition-all shrink-0">
                        Seluruh {{ $rwName }}
                    </button>
                    @foreach ($activeRts as $rt)
                        <button type="button" @click="activeRt = '{{ $rt }}'"
                            :class="activeRt === '{{ $rt }}' ? 'bg-[#7367F0] text-white shadow-sm font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'"
                            class="px-3.5 py-2 rounded-xl text-xs transition-all shrink-0">
                            {{ $rt }}
                        </button>
                    @endforeach

                    <a href="{{ route('public.statistik') }}"
                        class="ml-auto lg:ml-2 px-4 py-2 rounded-xl bg-[#7367F0]/10 hover:bg-[#7367F0] text-[#7367F0] hover:text-white text-xs font-bold transition-all flex items-center gap-1.5">
                        <span>Detail Statistik</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <!-- Total Penduduk -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Penduduk</span>
                    <h3 class="text-2xl font-extrabold text-[#4B465C] mt-0.5 tabular-nums"
                        x-text="cur.warga.toLocaleString('id-ID')"></h3>
                </div>

                <!-- Kepala Keluarga -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Kepala Keluarga</span>
                    <h3 class="text-2xl font-extrabold text-[#4B465C] mt-0.5 tabular-nums"
                        x-text="cur.kk.toLocaleString('id-ID') + ' KK'"></h3>
                </div>

                <!-- Laki-laki -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-mars"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Laki-laki</span>
                    <h3 class="text-2xl font-extrabold text-[#00CFDD] mt-0.5 tabular-nums"
                        x-text="cur.laki.toLocaleString('id-ID')"></h3>
                </div>

                <!-- Perempuan -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-venus"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Perempuan</span>
                    <h3 class="text-2xl font-extrabold text-[#EA5455] mt-0.5 tabular-nums"
                        x-text="cur.perempuan.toLocaleString('id-ID')"></h3>
                </div>

                <!-- Balita -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Balita</span>
                    <h3 class="text-2xl font-extrabold text-[#FF9F43] mt-0.5 tabular-nums"
                        x-text="cur.balita.toLocaleString('id-ID')"></h3>
                </div>

                <!-- Lansia -->
                <div class="bg-[#F8F7FA] rounded-2xl p-4 border border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-sm mb-2">
                        <i class="fa-solid fa-person-cane"></i>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Lansia</span>
                    <h3 class="text-2xl font-extrabold text-[#4B465C] mt-0.5 tabular-nums"
                        x-text="cur.lansia.toLocaleString('id-ID')"></h3>
                </div>
            </div>
        </div>
    </section>

    <!-- BERITA & KABAR TERKINI SECTION -->
    <section class="py-10 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-[#4B465C]">Berita & Kabar Terkini</h2>
                <p class="text-xs text-slate-400 mt-1">Liputan kegiatan warga dan informasi terbaru di {{ $rwName }}</p>
            </div>
            <a href="{{ route('public.berita') }}"
                class="text-xs font-semibold text-[#7367F0] hover:text-[#675DD8] flex items-center gap-1">
                <span>Lihat Semua Berita</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($beritaList ?? [] as $berita)
                <article
                    class="bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all overflow-hidden flex flex-col justify-between group">
                    <div>
                        <a href="{{ route('public.berita.show', $berita->slug) }}"
                           class="block relative h-44 bg-slate-100 overflow-hidden">
                            @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#7367F0]/15 via-[#9E95F5]/10 to-[#00CFDD]/15 flex items-center justify-center text-[#7367F0]">
                                    <i class="fa-regular fa-newspaper text-3xl opacity-60"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-lg bg-white/95 text-[10px] font-bold text-[#7367F0] shadow-sm">
                                {{ $berita->kategori }}
                            </span>
                        </a>
                        <div class="p-5">
                            <span class="text-[11px] text-slate-400 block mb-1.5">
                                <i class="fa-regular fa-calendar-days mr-1 text-[#7367F0]"></i>
                                {{ $berita->tanggal_publish ? $berita->tanggal_publish->translatedFormat('d M Y') : $berita->created_at->translatedFormat('d M Y') }}
                            </span>
                            <a href="{{ route('public.berita.show', $berita->slug) }}">
                                <h3 class="font-bold text-[#4B465C] text-sm leading-snug mb-2 group-hover:text-[#7367F0] transition-colors line-clamp-2">
                                    {{ $berita->judul }}
                                </h3>
                            </a>
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $berita->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($berita->konten), 120) }}
                            </p>
                        </div>
                    </div>
                    <div class="px-5 pb-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-400 font-medium">
                            <i class="fa-solid fa-location-dot mr-1 text-[#7367F0]"></i>
                            {{ empty($berita->rt_target) || $berita->rt_target === 'Semua RT' ? $rwName : $berita->rt_target }}
                        </span>
                        <a href="{{ route('public.berita.show', $berita->slug) }}"
                           class="font-bold text-[#7367F0] hover:underline">Baca →</a>
                    </div>
                </article>
            @empty
                <div
                    class="col-span-full bg-white rounded-xl p-8 text-center text-xs text-slate-400 border border-slate-200">
                    Belum ada berita warga yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- MENU QUICK ACCESS SECTION -->
    <section class="py-6 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-[#4B465C]">Menu & Fitur Publik Utama</h2>
            <p class="text-xs text-slate-400 mt-1">Akses cepat seluruh informasi publik dan layanan lingkungan {{ $rwName }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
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

            <!-- Menu 4: Bank Sampah -->
            <a href="{{ route('public.bank-sampah') }}"
                class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy hover:-translate-y-1 transition-all group">
                <div
                    class="w-11 h-11 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-lg mb-3.5 group-hover:bg-[#28C76F] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-recycle"></i>
                </div>
                <h3 class="text-sm font-bold text-[#4B465C] group-hover:text-[#28C76F] transition-colors">Bank Sampah</h3>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Laporan kegiatan pilah sampah & tabungan per RT.</p>
            </a>

            <!-- Menu 5: UMKM Warga -->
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
                                    @if(!empty($pengurus['foto']))
                                        <img src="{{ asset('storage/' . $pengurus['foto']) }}" alt="{{ $pengurus['nama'] }}"
                                             class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-md shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-bold shrink-0 shadow-sm"
                                             style="background-color: {{ $pengurus['badge_color'] }}15; color: {{ $pengurus['badge_color'] }};">
                                            <i class="fa-solid {{ $pengurus['icon'] }}"></i>
                                        </div>
                                    @endif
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
                                        <div class="flex items-center gap-2.5">
                                            @if(!empty($ketuaRt['foto']))
                                                <img src="{{ asset('storage/' . $ketuaRt['foto']) }}" alt="{{ $ketuaRt['nama'] ?? $rtKey }}"
                                                     class="w-9 h-9 rounded-lg object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-9 h-9 rounded-lg bg-[#7367F0]/10 text-[#7367F0] font-bold text-xs flex items-center justify-center shrink-0">
                                                    {{ str_replace('RT ', '', $rtKey) }}
                                                </div>
                                            @endif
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

                    {{-- Grid Card Pengurus RT --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                        @foreach ($rtPengurus['list'] ?? [] as $p)
                            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all flex flex-col justify-between group">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md"
                                              style="background-color: {{ $p['color'] ?? '#7367F0' }}15; color: {{ $p['color'] ?? '#7367F0' }};">
                                            {{ $p['badge'] ?? 'Pengurus' }}
                                        </span>
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm shrink-0"
                                             style="background-color: {{ $p['color'] ?? '#7367F0' }}15; color: {{ $p['color'] ?? '#7367F0' }};">
                                            <i class="fa-solid {{ $p['icon'] ?? 'fa-user' }}"></i>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 mb-3">
                                        @if(!empty($p['foto']))
                                            <img src="{{ asset('storage/' . $p['foto']) }}" alt="{{ $p['nama'] ?? 'Pengurus' }}"
                                                 class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shadow-sm shrink-0">
                                        @else
                                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl shrink-0"
                                                 style="background-color: {{ $p['color'] ?? '#7367F0' }}15; color: {{ $p['color'] ?? '#7367F0' }};">
                                                <i class="fa-solid {{ $p['icon'] ?? 'fa-user' }}"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <h4 class="text-sm font-bold text-[#4B465C] group-hover:text-[#7367F0] transition-colors truncate">
                                                {{ $p['nama'] ?? '-' }}
                                            </h4>
                                            <p class="text-[11px] font-semibold text-slate-400 truncate">{{ $p['jabatan'] ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                        {{ $p['deskripsi'] ?? '-' }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-400 text-[11px]">
                                        <i class="fa-solid fa-phone mr-1"></i>{{ $p['kontak'] ?? '-' }}
                                    </span>
                                    @if(!empty($p['kontak']) && $p['kontak'] !== '-')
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
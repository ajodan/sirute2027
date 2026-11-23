<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">

        {{-- ══════════════════════════════════════════════════════════════════
             PAGE HEADER
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="mb-8 text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#28C76F]/10 text-[#28C76F] text-xs font-bold uppercase tracking-wider">
                <i class="fa-solid fa-recycle text-xs"></i>
                Gerakan Lingkungan Hijau & Sirkular
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#4B465C] mt-2">
                Laporan Bank Sampah <span class="text-[#28C76F]">{{ $rwName }}</span> & Masing-Masing RT
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                Transparansi capaian timbulan sampah daur ulang terpilah, rekap perputaran tabungan ekonomi warga, serta keaktifan kegiatan Bank Sampah di tingkat <strong class="text-[#4B465C]">{{ $rwName }}</strong> dan masing-masing Rukun Tetangga (RT).
            </p>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             WILAYAH FILTER SWITCHER (BANK SAMPAH RW & PER RT)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl p-3 border border-slate-200/80 shadow-vuexy-sm mb-8 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-2 shrink-0">Wilayah:</span>

                {{-- Tab Seluruh RW --}}
                <a href="{{ route('public.bank-sampah') }}"
                   class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0 {{ !$selectedRt ? 'bg-[#28C76F] text-white shadow-md shadow-[#28C76F]/30 font-bold' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold' }}">
                    <i class="fa-solid fa-city"></i>
                    <span>Seluruh {{ $rwName }}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ !$selectedRt ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                        {{ number_format($totalBeratRw, 1, ',', '.') }} kg
                    </span>
                </a>

                {{-- Tabs per RT --}}
                @foreach ($activeRts as $rtKey)
                    @php $st = $bankSampahPerRt[$rtKey] ?? []; @endphp
                    <a href="{{ route('public.bank-sampah', ['rt' => $rtKey]) }}"
                       class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0 {{ $selectedRt === $rtKey ? 'bg-[#28C76F] text-white shadow-md shadow-[#28C76F]/30 font-bold' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold' }}">
                        <i class="fa-solid fa-house-chimney-user"></i>
                        <span>{{ $rtKey }}</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ $selectedRt === $rtKey ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                            {{ number_format($st['total_berat'] ?? 0, 1, ',', '.') }} kg
                        </span>
                    </a>
                @endforeach
            </div>

            @if($selectedRt)
                <a href="{{ route('public.bank-sampah') }}" class="text-xs text-slate-400 hover:text-[#28C76F] flex items-center gap-1 px-2 font-medium">
                    <i class="fa-solid fa-rotate-left text-[10px]"></i>
                    <span>Reset ke Seluruh {{ $rwName }}</span>
                </a>
            @else
                <span class="text-[11px] text-slate-400 px-2 hidden md:block">
                    <i class="fa-solid fa-circle-check text-[#28C76F] mr-1"></i> Data Tervalidasi Sistem
                </span>
            @endif
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             BANNER SCOPE TERPILIH
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="mb-6 bg-gradient-to-r from-emerald-500/10 via-teal-500/5 to-transparent border-l-4 border-[#28C76F] p-4 rounded-r-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <span class="text-[10px] font-bold text-[#28C76F] uppercase tracking-wider">Cakupan Data Aktif:</span>
                <h3 class="text-lg font-bold text-[#4B465C]">
                    {{ $isRt ? 'Kegiatan Bank Sampah Lingkungan ' . $selectedRt . ' / ' . $rwName : 'Kegiatan Terpadu Bank Sampah Seluruh ' . $rwName }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isRt ? 'Menampilkan akumulasi setoran dan keaktifan warga khusus di wilayah ' . $selectedRt . '.' : 'Menampilkan akumulasi total dari seluruh Rukun Tetangga (RT 01 s/d RT 04).' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('warga.setoran.index') }}" class="px-3.5 py-2 bg-[#28C76F] hover:bg-emerald-600 text-white font-semibold text-xs rounded-xl shadow-md shadow-[#28C76F]/20 transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-wallet"></i>
                        <span>Tabungan Sampah Saya</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 bg-[#28C76F] hover:bg-emerald-600 text-white font-semibold text-xs rounded-xl shadow-md shadow-[#28C76F]/20 transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>Masuk untuk Menabung</span>
                    </a>
                @endauth
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             4 KARTU STATISTIK UTAMA (RESPONSIF TERHADAP WILAYAH)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            {{-- Card 1: Total Berat Timbulan --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sampah Terpilah</span>
                    <div class="w-10 h-10 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-recycle"></i>
                    </div>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#28C76F] tabular-nums">
                    {{ number_format($currentBerat, 1, ',', '.') }} <span class="text-sm font-semibold text-slate-400">Kg</span>
                </h3>
                <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-earth-americas text-emerald-500"></i>
                    <span>Timbulan sampah berhasil didaur ulang</span>
                </p>
            </div>

            {{-- Card 2: Total Nilai Uang Perputaran --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nilai Tabungan</span>
                    <div class="w-10 h-10 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#7367F0] tabular-nums">
                    Rp {{ number_format($currentNilai, 0, ',', '.') }}
                </h3>
                <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-hand-holding-dollar text-indigo-500"></i>
                    <span>Nilai rupiah yang dihasilkan warga</span>
                </p>
            </div>

            {{-- Card 3: Frekuensi Setoran --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Frekuensi Setoran</span>
                    <div class="w-10 h-10 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#FF9F43] tabular-nums">
                    {{ number_format($currentTransaksi, 0, ',', '.') }} <span class="text-sm font-semibold text-slate-400">Kali</span>
                </h3>
                <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-scale-unbalanced text-amber-500"></i>
                    <span>Penimbangan yang diverifikasi</span>
                </p>
            </div>

            {{-- Card 4: Nasabah Warga Aktif --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm hover:shadow-vuexy transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nasabah Aktif</span>
                    <div class="w-10 h-10 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-lg">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-[#00CFDD] tabular-nums">
                    {{ number_format($currentNasabah, 0, ',', '.') }} <span class="text-sm font-semibold text-slate-400">Warga</span>
                </h3>
                <p class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-id-card text-cyan-500"></i>
                    <span>Warga yang rutin memilah sampah</span>
                </p>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             TABEL KOMPARASI KEGIATAN BANK SAMPAH ANTAR RT
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-[#4B465C] flex items-center gap-2">
                        <i class="fa-solid fa-table-list text-[#28C76F]"></i>
                        <span>Komparasi Kinerja Bank Sampah Antar-RT</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Perbandingan volume timbulan terkelola, perputaran rupiah, dan partisipasi nasabah di setiap RT lingkungan {{ $rwName }}.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-[#28C76F] font-bold border border-emerald-100">
                        {{ count($activeRts) }} Rukun Tetangga Aktif
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#F8F7FA] text-slate-500 font-bold uppercase tracking-wider border-y border-slate-200/80">
                        <tr>
                            <th class="py-3.5 px-4">Wilayah RT</th>
                            <th class="py-3.5 px-4 text-center">Nasabah Aktif</th>
                            <th class="py-3.5 px-4 text-center">Frekuensi Setoran</th>
                            <th class="py-3.5 px-4 text-right">Total Berat (Kg)</th>
                            <th class="py-3.5 px-4 text-right">Nilai Uang (Rp)</th>
                            <th class="py-3.5 px-4 text-center">Rata-rata / Setoran</th>
                            <th class="py-3.5 px-4">Kategori Dominan</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($activeRts as $rtKey)
                            @php
                                $d = $bankSampahPerRt[$rtKey] ?? [];
                                $isSelected = $selectedRt === $rtKey;
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/80 {{ $isSelected ? 'bg-emerald-50/40 font-semibold' : '' }}">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center font-bold text-xs">
                                            {{ substr($rtKey, -2) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-[#4B465C] block">{{ $rtKey }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $rwName }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 font-bold text-[#00CFDD]">
                                        <i class="fa-solid fa-user-check text-[10px]"></i>
                                        <span>{{ $d['total_nasabah'] ?? 0 }} KK</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 font-bold text-[#FF9F43]">
                                        <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>
                                        <span>{{ $d['total_transaksi'] ?? 0 }}x</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-[#28C76F] tabular-nums text-sm">
                                    {{ number_format($d['total_berat'] ?? 0, 1, ',', '.') }} kg
                                </td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-[#7367F0] tabular-nums text-sm">
                                    Rp {{ number_format($d['total_nilai'] ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-slate-600">
                                    {{ $d['rata_berat_per_transaksi'] ?? 0 }} kg
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700">
                                        {{ $d['top_kategori'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($isSelected)
                                        <span class="px-3 py-1 rounded-lg bg-[#28C76F] text-white font-bold text-[10px] inline-flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i> Aktif
                                        </span>
                                    @else
                                        <a href="{{ route('public.bank-sampah', ['rt' => $rtKey]) }}"
                                           class="px-3 py-1 rounded-lg border border-[#28C76F]/30 text-[#28C76F] hover:bg-[#28C76F] hover:text-white transition-all text-[10px] font-bold inline-flex items-center gap-1">
                                            <span>Filter RT</span>
                                            <i class="fa-solid fa-arrow-right text-[8px]"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-[#F8F7FA] font-bold text-[#4B465C] border-t-2 border-slate-200">
                        <tr>
                            <td class="py-3.5 px-4 uppercase text-[11px] tracking-wider">Total Terpadu {{ $rwName }}</td>
                            <td class="py-3.5 px-4 text-center text-[#00CFDD]">{{ $totalNasabahRw }} Warga</td>
                            <td class="py-3.5 px-4 text-center text-[#FF9F43]">{{ $totalTransaksiRw }}x</td>
                            <td class="py-3.5 px-4 text-right text-[#28C76F] text-sm tabular-nums">
                                {{ number_format($totalBeratRw, 1, ',', '.') }} kg
                            </td>
                            <td class="py-3.5 px-4 text-right text-[#7367F0] text-sm tabular-nums">
                                Rp {{ number_format($totalNilaiRw, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center text-slate-500">
                                {{ $totalTransaksiRw > 0 ? round($totalBeratRw / $totalTransaksiRw, 1) : 0 }} kg
                            </td>
                            <td class="py-3.5 px-4 text-slate-400 text-[11px]">-</td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('public.bank-sampah') }}" class="text-[10px] text-[#28C76F] hover:underline font-bold">
                                    Semua RT
                                </a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             GRAFIK VISUALISASI INTERAKTIF (KOMPARASI RT, KATEGORI, & TREN)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            {{-- Chart 1: Komparasi Berat Antar RT --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm lg:col-span-1">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-[#4B465C] flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-column text-[#28C76F]"></i>
                        <span>Timbulan per RT (Kg)</span>
                    </h3>
                    <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Komparasi</span>
                </div>
                <p class="text-[11px] text-slate-400 mb-4">Volume sampah terpilah masing-masing RT.</p>
                <div class="relative h-60">
                    <canvas id="komparasiRtChart"></canvas>
                </div>
            </div>

            {{-- Chart 2: Komposisi Jenis Sampah --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm lg:col-span-1">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-[#4B465C] flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-pie text-[#7367F0]"></i>
                        <span>Komposisi Kategori Sampah</span>
                    </h3>
                    <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Kategori</span>
                </div>
                <p class="text-[11px] text-slate-400 mb-4">Proporsi jenis sampah yang dikumpulkan warga.</p>
                <div class="relative h-60">
                    <canvas id="komposisiKategoriChart"></canvas>
                </div>
            </div>

            {{-- Chart 3: Tren Penyetoran Bulanan --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm lg:col-span-1">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-[#4B465C] flex items-center gap-1.5">
                        <i class="fa-solid fa-chart-line text-[#00CFDD]"></i>
                        <span>Tren Setoran 12 Bulan</span>
                    </h3>
                    <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Tren Waktu</span>
                </div>
                <p class="text-[11px] text-slate-400 mb-4">Grafik fluktuasi berat sampah per bulan.</p>
                <div class="relative h-60">
                    <canvas id="trenBulananChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             KATALOG KATEGORI SAMPAH & HARGA BELI TERKINI
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-[#4B465C] flex items-center gap-2">
                        <i class="fa-solid fa-tags text-[#28C76F]"></i>
                        <span>Katalog Jenis Sampah Diterima & Estimasi Harga Beli</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Daftar jenis timbulan sampah anorganik yang dapat disetor ke pos penimbangan Bank Sampah terdekat.
                    </p>
                </div>
                <span class="text-xs text-slate-500 font-semibold bg-slate-100 px-3 py-1 rounded-xl">
                    Harga fluktuatif mengikuti standar pengepul daur ulang
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse ($kategoriBreakdown as $kat)
                    <div class="bg-[#F8F7FA] rounded-xl p-4 border border-slate-200/60 hover:border-[#28C76F]/50 transition-all group">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Daur Ulang</span>
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-sm"
                                 style="background-color: {{ $kat['color'] }}">
                                <i class="fa-solid fa-box-archive"></i>
                            </div>
                        </div>
                        <h4 class="text-sm font-bold text-[#4B465C] group-hover:text-[#28C76F] transition-colors line-clamp-1">
                            {{ $kat['nama'] }}
                        </h4>
                        <div class="mt-2 pt-2 border-t border-slate-200/60 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400">Harga Beli:</span>
                            <span class="text-xs font-extrabold text-[#28C76F]">
                                Rp {{ number_format($kat['harga_per_kg'], 0, ',', '.') }} /kg
                            </span>
                        </div>
                        <div class="mt-1 flex items-center justify-between text-[11px] text-slate-500">
                            <span>Terkumpul:</span>
                            <span class="font-bold text-[#4B465C]">{{ number_format($kat['total_berat'], 1, ',', '.') }} kg</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-6 text-xs text-slate-400">
                        Belum ada data kategori sampah.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             LEADERBOARD & RIWAYAT SETORAN TERAKHIR
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            {{-- Top 5 Eco-Warriors --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm lg:col-span-1">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#4B465C] flex items-center gap-2">
                            <i class="fa-solid fa-medal text-[#FF9F43]"></i>
                            <span>Eco-Warriors Teraktif</span>
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Warga pelopor pilah sampah terbanyak.</p>
                    </div>
                    <span class="w-7 h-7 rounded-lg bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-xs">
                        <i class="fa-solid fa-trophy"></i>
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse ($topNasabah as $index => $item)
                        @php
                            $medalColor = match($index) {
                                0 => 'bg-amber-400 text-white',
                                1 => 'bg-slate-300 text-slate-700',
                                2 => 'bg-amber-600 text-white',
                                default => 'bg-slate-100 text-slate-600'
                            };
                            $userRt = $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RW 13';
                        @endphp
                        <div class="p-3 rounded-xl bg-[#F8F7FA] border border-slate-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs shrink-0 {{ $medalColor }}">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h5 class="text-xs font-bold text-[#4B465C] line-clamp-1">
                                        {{ $item->user->fullname ?? $item->user->name }}
                                    </h5>
                                    <span class="text-[10px] text-slate-400 font-semibold">
                                        {{ $userRt }} &bull; {{ $item->frekuensi }}x setoran
                                    </span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-extrabold text-[#28C76F] block">
                                    {{ number_format($item->total_berat, 1, ',', '.') }} kg
                                </span>
                                <span class="text-[10px] text-[#7367F0] font-semibold">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">
                            <i class="fa-solid fa-seedling text-2xl text-slate-300 mb-2 block"></i>
                            <span>Belum ada data warga menyetor pada cakupan ini.</span>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Log Riwayat Setoran Terakhir --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm lg:col-span-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#4B465C] flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-[#7367F0]"></i>
                            <span>Riwayat Aktivitas Penimbangan Sampah</span>
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Log mutasi penyetoran sampah warga yang telah dicatat dan diverifikasi pengurus.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#F8F7FA] text-slate-500 font-bold uppercase tracking-wider border-y border-slate-100">
                            <tr>
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3">Warga</th>
                                <th class="py-3 px-3">Asal RT</th>
                                <th class="py-3 px-3">Jenis Sampah</th>
                                <th class="py-3 px-3 text-right">Berat</th>
                                <th class="py-3 px-3 text-right">Nilai Uang</th>
                                <th class="py-3 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($riwayatSetoran as $row)
                                @php
                                    $wargaName = $row->user->fullname ?? $row->user->name ?? 'Warga';
                                    $wargaRt = $row->user->rt ?? $row->user->wargaDetail->rt ?? 'RT 01';
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3 px-3 text-slate-500 font-medium whitespace-nowrap">
                                        {{ $row->tanggal ? \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') : $row->created_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-3 font-bold text-[#4B465C] whitespace-nowrap">
                                        {{ $wargaName }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#7367F0]/10 text-[#7367F0]">
                                            {{ $wargaRt }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-600">
                                        {{ $row->kategori->nama_kategori ?? $row->jenis_sampah }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-extrabold text-[#28C76F] tabular-nums whitespace-nowrap">
                                        {{ number_format($row->berat, 1, ',', '.') }} kg
                                    </td>
                                    <td class="py-3 px-3 text-right font-bold text-[#7367F0] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($row->nilai_uang, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        @if($row->status === 'disetujui')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                Disetujui
                                            </span>
                                        @elseif($row->status === 'pending')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                Pending
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                        Belum ada riwayat setoran sampah di wilayah ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($riwayatSetoran->hasPages())
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        {{ $riwayatSetoran->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             3 LANGKAH MENABUNG DI BANK SAMPAH & CALL TO ACTION
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-gradient-to-br from-emerald-600 via-teal-700 to-[#7367F0] rounded-3xl p-6 sm:p-10 text-white shadow-xl">
            <div class="max-w-2xl mx-auto text-center mb-8">
                <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-xs font-bold uppercase tracking-wider mb-2">
                    Panduan Warga
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold">3 Langkah Mudah Menabung di Bank Sampah</h3>
                <p class="text-xs sm:text-sm text-emerald-100 mt-2">
                    Ubah sampah anorganik rumah tangga menjadi tabungan digital yang bermanfaat untuk keluarga dan lingkungan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Step 1 --}}
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20">
                    <div class="w-10 h-10 rounded-xl bg-white text-emerald-600 font-extrabold flex items-center justify-center text-lg mb-3">
                        1
                    </div>
                    <h4 class="font-bold text-sm mb-1">Pilah dari Rumah</h4>
                    <p class="text-xs text-emerald-100 leading-relaxed">
                        Pisahkan sampah anorganik (kardus, botol plastik, kaleng, jelantah) dalam wadah kering dan bersih.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20">
                    <div class="w-10 h-10 rounded-xl bg-white text-teal-600 font-extrabold flex items-center justify-center text-lg mb-3">
                        2
                    </div>
                    <h4 class="font-bold text-sm mb-1">Bawa ke Pos Penimbangan</h4>
                    <p class="text-xs text-emerald-100 leading-relaxed">
                        Serahkan sampah ke petugas Bank Sampah di Pos RT atau Balai RW pada jadwal penimbangan rutin mingguan.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 border border-white/20">
                    <div class="w-10 h-10 rounded-xl bg-white text-[#7367F0] font-extrabold flex items-center justify-center text-lg mb-3">
                        3
                    </div>
                    <h4 class="font-bold text-sm mb-1">Cek Saldo & Tarik Kapan Saja</h4>
                    <p class="text-xs text-emerald-100 leading-relaxed">
                        Saldo otomatis bertambah di akun SiRuTe Anda dan dapat dicairkan atau digunakan untuk bayar iuran warga.
                    </p>
                </div>
            </div>

            <div class="mt-8 text-center flex flex-wrap items-center justify-center gap-3">
                @auth
                    <a href="{{ route('warga.setoran.index') }}"
                       class="px-6 py-2.5 rounded-xl bg-white text-emerald-700 hover:bg-emerald-50 font-bold text-xs shadow-lg transition-all flex items-center gap-2">
                        <i class="fa-solid fa-piggy-bank"></i>
                        <span>Buka Tabungan Sampah Saya</span>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-6 py-2.5 rounded-xl bg-white text-emerald-700 hover:bg-emerald-50 font-bold text-xs shadow-lg transition-all flex items-center gap-2">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Daftar Akun Warga</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-6 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white font-bold text-xs border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>Masuk ke Akun</span>
                    </a>
                @endauth
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         CHART.JS INITIALIZATION
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Chart Komparasi Antar RT (Bar Chart)
            const rtCtx = document.getElementById('komparasiRtChart');
            if (rtCtx) {
                new Chart(rtCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($chartKomparasiRt['labels'] ?? []) !!},
                        datasets: [
                            {
                                label: 'Volume (Kg)',
                                data: {!! json_encode($chartKomparasiRt['berat'] ?? []) !!},
                                backgroundColor: '#28C76F',
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw.toLocaleString('id-ID') + ' Kg';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { font: { size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            // 2. Chart Komposisi Kategori (Doughnut Chart)
            const katCtx = document.getElementById('komposisiKategoriChart');
            if (katCtx) {
                const katLabels = {!! json_encode($chartKategoriLabels ?? []) !!};
                const katData = {!! json_encode($chartKategoriData ?? []) !!};
                const defaultColors = ['#28C76F', '#7367F0', '#FF9F43', '#00CFDD', '#EA5455', '#4B465C', '#1E1E2D', '#7987A1'];

                new Chart(katCtx, {
                    type: 'doughnut',
                    data: {
                        labels: katLabels.length ? katLabels : ['Belum Ada Data'],
                        datasets: [{
                            data: katData.length ? katData : [1],
                            backgroundColor: katLabels.length ? defaultColors.slice(0, katLabels.length) : ['#e2e8f0'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    font: { size: 10 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + Number(context.raw).toLocaleString('id-ID') + ' Kg';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Chart Tren Bulanan (Line Chart)
            const trenCtx = document.getElementById('trenBulananChart');
            if (trenCtx) {
                new Chart(trenCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($trenBulanan['labels'] ?? []) !!},
                        datasets: [
                            {
                                label: 'Volume (Kg)',
                                data: {!! json_encode($trenBulanan['berat'] ?? []) !!},
                                borderColor: '#00CFDD',
                                backgroundColor: 'rgba(0, 207, 221, 0.1)',
                                fill: true,
                                tension: 0.3,
                                pointRadius: 3,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw.toLocaleString('id-ID') + ' Kg';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { font: { size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 9 }, maxRotation: 45 }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-public-layout>
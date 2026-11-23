<x-public-layout>
    <div class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">

        {{-- ══════════════════════════════════════════════════════════════════
             PAGE HEADER
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="mb-8 text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#28C76F]/10 text-[#28C76F] text-xs font-bold uppercase tracking-wider">
                <i class="fa-solid fa-scale-balanced text-xs"></i>
                Keterbukaan Anggaran & Arus Kas
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#4B465C] mt-2">
                Transparansi Kas <span class="text-[#28C76F]">{{ $rwName }}</span> & Kas Masing-Masing RT
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                Laporan akuntabilitas keuangan lingkungan secara terbuka. Menampilkan ringkasan Kas Terpadu tingkat <strong class="text-[#4B465C]">{{ $rwName }}</strong>
                serta rincian penerimaan, belanja, dan saldo kas di masing-masing Rukun Tetangga (RT).
            </p>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             WILAYAH FILTER SWITCHER (KAS RW & KAS PER RT)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl p-3 border border-slate-200/80 shadow-vuexy-sm mb-8 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-2 shrink-0">Cakupan Kas:</span>

                {{-- Tab Kas Terpadu RW --}}
                <a href="{{ route('public.transparansi') }}"
                   class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0 {{ !$selectedRt ? 'bg-[#28C76F] text-white shadow-md shadow-[#28C76F]/30 font-bold' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold' }}">
                    <i class="fa-solid fa-city"></i>
                    <span>Kas Terpadu {{ $rwName }}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ !$selectedRt ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                        Semua RT
                    </span>
                </a>

                {{-- Tabs Kas per RT --}}
                @foreach ($activeRts as $rtKey)
                    @php $st = $kasPerRt[$rtKey] ?? []; @endphp
                    <a href="{{ route('public.transparansi', ['rt' => $rtKey]) }}"
                       class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0 {{ $selectedRt === $rtKey ? 'bg-[#28C76F] text-white shadow-md shadow-[#28C76F]/30 font-bold' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold' }}">
                        <i class="fa-solid fa-house-chimney-user"></i>
                        <span>Kas {{ $rtKey }}</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full {{ $selectedRt === $rtKey ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                            Rp {{ number_format(($st['saldo'] ?? 0) / 1000, 0, ',', '.') }}k
                        </span>
                    </a>
                @endforeach
            </div>

            @if($selectedRt)
                <a href="{{ route('public.transparansi') }}" class="text-xs text-slate-400 hover:text-[#28C76F] flex items-center gap-1 px-2 font-medium">
                    <i class="fa-solid fa-rotate-left text-[10px]"></i>
                    <span>Reset ke Seluruh {{ $rwName }}</span>
                </a>
            @else
                <span class="text-[11px] text-slate-400 px-2 hidden md:block">
                    <i class="fa-solid fa-circle-check text-[#28C76F] mr-1"></i> Data Kas Terverifikasi
                </span>
            @endif
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             TABEL REKAPITULASI KAS RW & KAS MASING-MASING RT
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-vuexy mb-8 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-lg font-bold text-[#4B465C]">Rekapitulasi Kas {{ $rwName }} & Rincian per RT</h3>
                        <span class="badge-vuexy-success text-[10px] font-bold">Ringkasan Anggaran</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Komparasi penerimaan iuran warga, pengeluaran kas operasional, dan sisa saldo kas di setiap Rukun Tetangga (RT).
                    </p>
                </div>
                <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100 self-start sm:self-auto">
                    <i class="fa-solid fa-wallet text-[#28C76F] mr-1"></i> Transparansi Finansial
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-xs">
                    <thead class="bg-slate-50/80 font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Entitas Wilayah</th>
                            <th class="px-5 py-4 text-center">Pemasukan Iuran</th>
                            <th class="px-5 py-4 text-center">Pengeluaran Operasional</th>
                            <th class="px-5 py-4 text-center">Saldo Kas Bersih</th>
                            <th class="px-5 py-4 text-center">Proporsi Pemasukan</th>
                            <th class="px-5 py-4 text-center">Aksi / Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        {{-- Baris Kas Terpadu RW (Highlighted) --}}
                        <tr class="{{ !$selectedRt ? 'bg-[#28C76F]/5 border-l-4 border-l-[#28C76F]' : 'hover:bg-slate-50' }} transition-colors">
                            <td class="px-6 py-4.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#28C76F] to-[#5AE299] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                        <i class="fa-solid fa-city"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-[#4B465C]">KAS TERPADU {{ $rwName }}</h4>
                                        <span class="text-[10px] text-slate-400 font-semibold">Gabungan Seluruh RT (Tingkat RW)</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4.5 text-center whitespace-nowrap text-[#28C76F] font-bold text-sm tabular-nums">
                                + Rp {{ number_format($totalPemasukanRw, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4.5 text-center whitespace-nowrap text-[#EA5455] font-bold text-sm tabular-nums">
                                - Rp {{ number_format($totalPengeluaranRw, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4.5 text-center whitespace-nowrap">
                                <span class="px-3 py-1.5 rounded-xl font-extrabold text-sm tabular-nums {{ $saldoKasRw >= 0 ? 'bg-[#28C76F]/10 text-[#28C76F]' : 'bg-[#EA5455]/10 text-[#EA5455]' }}">
                                    Rp {{ number_format($saldoKasRw, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-5 py-4.5 text-center whitespace-nowrap">
                                <span class="badge-vuexy-primary text-[10px] font-bold">100% Total RW</span>
                            </td>
                            <td class="px-5 py-4.5 text-center whitespace-nowrap">
                                <a href="{{ route('public.transparansi') }}"
                                   class="bg-slate-100 hover:bg-[#28C76F] text-slate-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1">
                                    <span>Tinjauan RW</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </td>
                        </tr>

                        {{-- Baris Kas Masing-Masing RT --}}
                        @php $basePemasukanRw = max($totalPemasukanRw, 1); @endphp
                        @foreach ($activeRts as $rtKey)
                            @php
                                $rtItem = $kasPerRt[$rtKey] ?? [];
                                $pRt = $rtItem['pemasukan'] ?? 0;
                                $pengRt = $rtItem['pengeluaran'] ?? 0;
                                $sRt = $rtItem['saldo'] ?? 0;
                                $pct = round(($pRt / $basePemasukanRw) * 100, 1);
                                $isThisRtActive = $selectedRt === $rtKey;
                            @endphp
                            <tr class="{{ $isThisRtActive ? 'bg-[#7367F0]/5 border-l-4 border-l-[#7367F0]' : 'hover:bg-[#7367F0]/5' }} transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs text-white shrink-0
                                            @if($loop->index === 0) bg-gradient-to-br from-[#7367F0] to-[#9E95F5]
                                            @elseif($loop->index === 1) bg-gradient-to-br from-[#28C76F] to-[#5AE299]
                                            @elseif($loop->index === 2) bg-gradient-to-br from-[#FF9F43] to-[#FFBF78]
                                            @else bg-gradient-to-br from-[#00CFDD] to-[#40DFEB] @endif">
                                            {{ str_replace('RT ', '', $rtKey) }}
                                        </div>
                                        <div>
                                            <h5 class="font-bold text-sm text-[#4B465C]">KAS {{ $rtKey }}</h5>
                                            <span class="text-[10px] text-slate-400">Lingkungan {{ $rtKey }} / {{ $rwName }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap text-[#28C76F] font-bold tabular-nums">
                                    + Rp {{ number_format($pRt, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap text-[#EA5455] font-bold tabular-nums">
                                    - Rp {{ number_format($pengRt, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-lg font-bold tabular-nums {{ $sRt >= 0 ? 'bg-slate-100 text-slate-700' : 'bg-[#EA5455]/10 text-[#EA5455]' }}">
                                        Rp {{ number_format($sRt, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-[#28C76F] h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="text-[10px] text-slate-400 mt-1">{{ $pct }}%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <a href="{{ route('public.transparansi', ['rt' => $rtKey]) }}"
                                       class="bg-[#7367F0]/10 hover:bg-[#7367F0] text-[#7367F0] hover:text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1">
                                        <span>Rincian {{ $rtKey }}</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             FINANCIAL SUMMARY CARDS (SESUAI WILAYAH AKTIF)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-[#4B465C]">
                    Status Keuangan Wilayah: <span class="text-[#28C76F]">{{ $currentScopeName }}</span>
                </h3>
                <p class="text-xs text-slate-400">Metrik saldo, penerimaan, dan beban belanja kas saat ini</p>
            </div>
            @if($selectedRt)
                <span class="badge-vuexy-warning text-[10px] self-start sm:self-auto font-bold">
                    Filter Aktif: {{ $selectedRt }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            {{-- Card Saldo Kas --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Saldo Kas Bersih</span>
                    <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                        Rp {{ number_format($currentSaldo, 0, ',', '.') }}
                    </h3>
                    <span class="text-[10px] text-slate-400">{{ $currentScopeName }}</span>
                </div>
            </div>

            {{-- Card Pemasukan --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-arrow-down"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pemasukan Iuran</span>
                    <h3 class="text-2xl font-black text-[#28C76F] mt-0.5 tabular-nums">
                        Rp {{ number_format($currentPemasukan, 0, ',', '.') }}
                    </h3>
                    <span class="text-[10px] text-slate-400">Iuran terverifikasi</span>
                </div>
            </div>

            {{-- Card Pengeluaran --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-arrow-up"></i>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengeluaran Kas</span>
                    <h3 class="text-2xl font-black text-[#EA5455] mt-0.5 tabular-nums">
                        Rp {{ number_format($currentPengeluaran, 0, ',', '.') }}
                    </h3>
                    <span class="text-[10px] text-slate-400">Beban operasional</span>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             CHARTS SECTION: KOMPARASI KAS RT & TREND 12 BULAN
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 {{ !$selectedRt ? 'lg:grid-cols-2' : '' }} gap-6 mb-8">
            @if(!$selectedRt)
                {{-- Chart Komparasi Antar RT --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="font-bold text-[#4B465C] text-base">Komparasi Kas Antar RT</h3>
                            <p class="text-xs text-slate-400">Perbandingan pemasukan & pengeluaran setiap RT</p>
                        </div>
                        <span class="badge-vuexy-primary text-[10px]">Antar RT</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="komparasiKasRtChart"></canvas>
                    </div>
                </div>
            @endif

            {{-- Chart Trend Arus Kas 12 Bulan --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="font-bold text-[#4B465C] text-base">Tren Arus Kas ({{ $currentScopeName }})</h3>
                        <p class="text-xs text-slate-400">Arus pemasukan vs pengeluaran 12 bulan terakhir</p>
                    </div>
                    <span class="badge-vuexy-success text-[10px]">12 Bulan</span>
                </div>
                <div class="relative h-72">
                    <canvas id="transparansiKasChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             DAFTAR LOG TRANSAKSI (PEMASUKAN & PENGELUARAN)
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pemasukan Log -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                <div class="pb-4 border-b border-slate-100 mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#4B465C] text-sm flex items-center gap-2">
                            <i class="fa-solid fa-plus-circle text-[#28C76F]"></i>
                            <span>Riwayat Pemasukan Kas</span>
                        </h3>
                        <span class="text-[10px] text-slate-400">Cakupan: {{ $currentScopeName }}</span>
                    </div>
                    <span class="badge-vuexy-success text-[10px]">Lunas</span>
                </div>

                <div class="space-y-3">
                    @forelse($pemasukanList as $item)
                        @php
                            $userRtTag = $item->user->rt ?? $item->user->wargaDetail->rt ?? null;
                        @endphp
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-semibold text-[#4B465C]">{{ $item->user->fullname ?? $item->user->name ?? 'Warga RT' }}</p>
                                    @if($userRtTag)
                                        <span class="badge-vuexy-primary text-[9px] px-1.5 py-0.2">{{ $userRtTag }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $item->tagihan->jenisIuran->nama ?? 'Iuran' }} • {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d M Y') }}
                                </p>
                            </div>
                            <span class="text-xs font-bold text-[#28C76F] tabular-nums">+ Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada riwayat pemasukan untuk wilayah ini.</p>
                    @endforelse
                </div>

                <div class="mt-4 pt-2 border-t border-slate-100">
                    {{ $pemasukanList->withQueryString()->links() }}
                </div>
            </div>

            <!-- Pengeluaran Log -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                <div class="pb-4 border-b border-slate-100 mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#4B465C] text-sm flex items-center gap-2">
                            <i class="fa-solid fa-minus-circle text-[#EA5455]"></i>
                            <span>Riwayat Pengeluaran Operasional</span>
                        </h3>
                        <span class="text-[10px] text-slate-400">Cakupan: {{ $currentScopeName }}</span>
                    </div>
                    <span class="badge-vuexy-danger text-[10px]">Terverifikasi</span>
                </div>

                <div class="space-y-3">
                    @forelse($pengeluaranList as $item)
                        @php
                            $inputRtTag = $item->user->rt ?? $item->user->wargaDetail->rt ?? null;
                        @endphp
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-semibold text-[#4B465C] line-clamp-1">{{ $item->deskripsi }}</p>
                                    @if($inputRtTag)
                                        <span class="badge-vuexy-warning text-[9px] px-1.5 py-0.2 shrink-0">{{ $inputRtTag }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </p>
                            </div>
                            <span class="text-xs font-bold text-[#EA5455] tabular-nums shrink-0">- Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada riwayat pengeluaran untuk wilayah ini.</p>
                    @endforelse
                </div>

                <div class="mt-4 pt-2 border-t border-slate-100">
                    {{ $pengeluaranList->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         CHART INITIALIZATION SCRIPTS
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart 1: Komparasi Kas Antar RT (Jika tampil di scope RW)
            const chartKasRtData = @json($chartKasRt ?? null);
            const ctxKomparasi = document.getElementById('komparasiKasRtChart');
            if (ctxKomparasi && chartKasRtData) {
                new Chart(ctxKomparasi.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: chartKasRtData.labels,
                        datasets: [
                            {
                                label: 'Pemasukan Kas',
                                data: chartKasRtData.pemasukan,
                                backgroundColor: '#28C76F',
                                borderRadius: 6,
                            },
                            {
                                label: 'Pengeluaran Kas',
                                data: chartKasRtData.pengeluaran,
                                backgroundColor: '#EA5455',
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { font: { size: 10 } } },
                            x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } }
                        },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }

            // Chart 2: 12-Month Trend Kas Sesuai Scope
            const kasData = @json($kasTrend);
            const ctxTrend = document.getElementById('transparansiKasChart');
            if (ctxTrend && kasData) {
                new Chart(ctxTrend.getContext('2d'), {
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
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { font: { size: 10 } } },
                            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                        },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }
        });
    </script>
</x-public-layout>

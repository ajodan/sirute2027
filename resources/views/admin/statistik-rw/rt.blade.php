<x-app-layout>
    {{-- ══════════════════════════════════════════════════════════════════
         HEADER
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="text-xl font-bold text-[#4B465C]">Statistik Kependudukan</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">{{ $currentRt }}</span>
                <span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-500 font-semibold">{{ $rwName }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">
                Data demografis kependudukan wilayah <span class="font-semibold text-[#7367F0]">{{ $currentRt }}</span> / <span class="font-semibold">{{ $rwName }}</span>.
            </p>
        </div>
        <div class="shrink-0">
            <span class="text-xs text-slate-400">Diperbarui: {{ now()->isoFormat('D MMM YYYY, HH:mm') }}</span>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         STAT CARDS RINGKASAN RT
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total Warga</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">{{ number_format($summary['jumlahWarga'], 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">{{ $currentRt }}</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total KK</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">{{ number_format($summary['jumlahKk'], 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">Kartu Keluarga aktif</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 flex items-center justify-center text-[#00CFDD] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Laki-laki</span>
                <h3 class="text-2xl font-bold text-[#00CFDD] mt-0.5 tabular-nums">{{ number_format($summary['lakiLaki'], 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">Warga</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 flex items-center justify-center text-[#EA5455] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Perempuan</span>
                <h3 class="text-2xl font-bold text-[#EA5455] mt-0.5 tabular-nums">{{ number_format($summary['perempuan'], 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">Warga</span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         SECTION 1 – KELOMPOK USIA (CARD VISUAL)
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @php
            $usiaItems = [
                ['label' => 'Balita', 'sub' => '0–5 thn', 'val' => $summary['balita'], 'color' => '#28C76F', 'bg' => '#28C76F/10'],
                ['label' => 'Anak',   'sub' => '6–17 thn', 'val' => $summary['anak'],   'color' => '#00CFDD', 'bg' => '#00CFDD/10'],
                ['label' => 'Dewasa', 'sub' => '18–59 thn','val' => $summary['dewasa'], 'color' => '#7367F0', 'bg' => '#7367F0/10'],
                ['label' => 'Lansia', 'sub' => '60+ thn',  'val' => $summary['lansia'], 'color' => '#FF9F43', 'bg' => '#FF9F43/10'],
            ];
            $totalAgeBase = max($summary['jumlahWarga'], 1);
        @endphp
        @foreach($usiaItems as $item)
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-xs font-bold text-slate-500">{{ $item['label'] }}</p>
                    <p class="text-[10px] text-slate-400">{{ $item['sub'] }}</p>
                </div>
                <span class="text-xl font-bold tabular-nums" style="color: {{ $item['color'] }}">{{ $item['val'] }}</span>
            </div>
            <div class="h-1.5 bg-slate-100 rounded-full">
                <div class="h-1.5 rounded-full transition-all duration-700"
                     style="width: {{ round(($item['val'] / $totalAgeBase) * 100) }}%; background: {{ $item['color'] }}"></div>
            </div>
            <p class="text-[10px] text-slate-400 mt-1 text-right">{{ round(($item['val'] / $totalAgeBase) * 100) }}%</p>
        </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         SECTION 2 – CHARTS DEMOGRAFI RT
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Jenis Kelamin</h3>
            <p class="text-[10px] text-slate-400 mb-3">Distribusi gender warga {{ $currentRt }}</p>
            <div class="relative h-52"><canvas id="rtJenisKelaminChart"></canvas></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Kelompok Usia</h3>
            <p class="text-[10px] text-slate-400 mb-3">Balita, Anak, Dewasa, Lansia</p>
            <div class="relative h-52"><canvas id="rtUsiaChart"></canvas></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Status Perkawinan</h3>
            <p class="text-[10px] text-slate-400 mb-3">Distribusi status pernikahan</p>
            <div class="relative h-52"><canvas id="rtStatusPerkawinanChart"></canvas></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Agama</h3>
            <p class="text-[10px] text-slate-400 mb-3">Kepercayaan warga</p>
            <div class="relative h-52"><canvas id="rtAgamaChart"></canvas></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Pendidikan</h3>
            <p class="text-[10px] text-slate-400 mb-3">Tingkat pendidikan warga</p>
            <div class="relative h-52"><canvas id="rtPendidikanChart"></canvas></div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Hubungan Keluarga</h3>
            <p class="text-[10px] text-slate-400 mb-3">Peran dalam keluarga</p>
            <div class="relative h-52"><canvas id="rtHubunganKeluargaChart"></canvas></div>
        </div>
    </div>

    {{-- Pekerjaan – full width bar --}}
    <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm mb-6">
        <h3 class="text-sm font-bold text-[#4B465C] mb-1">Pekerjaan</h3>
        <p class="text-[10px] text-slate-400 mb-3">8 profesi terbanyak di {{ $currentRt }}</p>
        <div class="relative h-56"><canvas id="rtPekerjaanChart"></canvas></div>
    </div>

    {{-- Status Penduduk – progress bars --}}
    <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm mb-6">
        <h3 class="text-sm font-bold text-[#4B465C] mb-4">Status Penduduk</h3>
        @php
            $spColors = ['#00CFDD','#FF9F43','#7367F0','#EA5455','#28C76F'];
            $spTotal  = max(array_sum($detail['statusPenduduk']), 1);
            $spIdx    = 0;
        @endphp
        @if(!empty($detail['statusPenduduk']))
            <div class="space-y-3">
            @foreach($detail['statusPenduduk'] as $label => $count)
            @php $pct = round(($count / $spTotal) * 100); @endphp
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium text-slate-600">{{ $label }}</span>
                    <span class="font-bold text-slate-400">{{ number_format($count, 0, ',', '.') }} ({{ $pct }}%)</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full">
                    <div class="h-2 rounded-full transition-all duration-700" style="width:{{ $pct }}%; background:{{ $spColors[$spIdx % count($spColors)] }}"></div>
                </div>
            </div>
            @php $spIdx++ @endphp
            @endforeach
            </div>
        @else
            <p class="text-xs text-slate-400 text-center py-4">Belum ada data status penduduk.</p>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         SCRIPTS
    ══════════════════════════════════════════════════════════════════ --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const COLORS = {
        primary: '#7367F0', success: '#28C76F', info: '#00CFDD',
        warning: '#FF9F43', danger: '#EA5455', muted: '#808390',
        palette: ['#7367F0','#28C76F','#FF9F43','#00CFDD','#EA5455','#808390','#a8a29e','#c084fc','#f97316','#22d3ee'],
    };

    const chartBase = {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { color: '#808390', font: { family: 'Public Sans, Inter, sans-serif', size: 10 }, boxWidth: 12, padding: 10 } } }
    };

    function donut(id, labels, data, colors) {
        const ctx = document.getElementById(id)?.getContext('2d');
        if (!ctx) return;
        new Chart(ctx, {
            type: 'doughnut',
            data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 0 }] },
            options: { ...chartBase, cutout: '65%' }
        });
    }

    function hbar(id, labels, data, color) {
        const ctx = document.getElementById(id)?.getContext('2d');
        if (!ctx) return;
        new Chart(ctx, {
            type: 'bar',
            data: { labels, datasets: [{ label: 'Jumlah', data, backgroundColor: color, borderRadius: 5 }] },
            options: {
                ...chartBase, indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', font: { size: 9 } } },
                    y: { grid: { display: false }, ticks: { color: '#808390', font: { size: 9 } } }
                }
            }
        });
    }

    const d = @json($detail);

    document.addEventListener('DOMContentLoaded', function () {
        donut('rtJenisKelaminChart',  Object.keys(d.jenisKelamin),      Object.values(d.jenisKelamin),      [COLORS.info, COLORS.danger, COLORS.warning]);
        donut('rtUsiaChart',          Object.keys(d.usiaStats),          Object.values(d.usiaStats),          [COLORS.success, COLORS.info, COLORS.primary, COLORS.warning]);
        donut('rtStatusPerkawinanChart', Object.keys(d.statusPerkawinan),Object.values(d.statusPerkawinan),  [COLORS.success, COLORS.primary, COLORS.danger, COLORS.warning]);
        donut('rtAgamaChart',         Object.keys(d.agama),              Object.values(d.agama),              COLORS.palette);
        donut('rtPendidikanChart',    Object.keys(d.pendidikan),         Object.values(d.pendidikan),         COLORS.palette);
        donut('rtHubunganKeluargaChart', Object.keys(d.hubunganKeluarga), Object.values(d.hubunganKeluarga), COLORS.palette);
        hbar('rtPekerjaanChart',      Object.keys(d.pekerjaan),          Object.values(d.pekerjaan),          COLORS.warning);
    });
    </script>
</x-app-layout>

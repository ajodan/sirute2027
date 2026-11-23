<x-public-layout>
    <div x-data="{
        activeTab: '{{ $selectedRt ?? 'RW' }}',
        switchTab(tab) {
            this.activeTab = tab;
            // Update URL without reload for easy sharing
            const url = new URL(window.location);
            if (tab === 'RW') {
                url.searchParams.delete('rt');
            } else {
                url.searchParams.set('rt', tab);
            }
            window.history.replaceState({}, '', url);
            window.dispatchEvent(new Event('resize'));
        }
    }" class="py-8 px-4 sm:px-8 max-w-7xl mx-auto">

        {{-- ══════════════════════════════════════════════════════════════════
             PAGE HEADER
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="mb-8 text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#7367F0]/10 text-[#7367F0] text-xs font-bold uppercase tracking-wider">
                <i class="fa-solid fa-chart-pie text-xs"></i>
                Keterbukaan Data Demografi
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#4B465C] mt-2">
                Statistik Kependudukan <span class="text-[#7367F0]">{{ $rwName }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                Portal informasi transparansi data kependudukan seluruh wilayah <strong class="text-[#4B465C]">{{ $rwName }}</strong>.
                Data disajikan secara agregat per RW dan dapat dibagi serta ditelusuri secara rinci per Rukun Tetangga (RT).
            </p>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             WILAYAH SELECTOR / TAB SWITCHER
        ══════════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl p-2.5 sm:p-3 border border-slate-200/80 shadow-vuexy-sm mb-8 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-2 shrink-0">Wilayah:</span>

                {{-- Tab Seluruh RW --}}
                <button type="button" @click="switchTab('RW')"
                    :class="activeTab === 'RW'
                        ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                        : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold'"
                    class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0">
                    <i class="fa-solid fa-city"></i>
                    <span>Seluruh {{ $rwName }}</span>
                    <span class="ml-1 text-[10px] px-1.5 py-0.2 rounded-full"
                          :class="activeTab === 'RW' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'">
                        {{ count($activeRts) }} RT
                    </span>
                </button>

                {{-- Tabs per RT --}}
                @foreach ($activeRts as $rt)
                    <button type="button" @click="switchTab('{{ $rt }}')"
                        :class="activeTab === '{{ $rt }}'
                            ? 'bg-[#7367F0] text-white shadow-md shadow-[#7367F0]/30 font-bold'
                            : 'bg-slate-50 text-slate-600 hover:bg-slate-100 font-semibold'"
                        class="px-4 py-2 rounded-xl text-xs transition-all flex items-center gap-1.5 shrink-0">
                        <i class="fa-solid fa-house-chimney-user"></i>
                        <span>{{ $rt }}</span>
                        <span class="ml-1 text-[10px] px-1.5 py-0.2 rounded-full"
                              :class="activeTab === '{{ $rt }}' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600'">
                            {{ number_format($perRtStats[$rt]['jumlah_warga'] ?? 0, 0, ',', '.') }}
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="text-[11px] text-slate-400 px-2 hidden md:block">
                <i class="fa-regular fa-clock mr-1"></i> Data real-time per {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             TAMPILAN 1: TINGKAT SELURUH RW (AGGREGATE + RT BREAKDOWN)
        ══════════════════════════════════════════════════════════════════ --}}
        <div x-show="activeTab === 'RW'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">

            {{-- 4 Stat Cards Ringkasan RW --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {{-- Total Warga RW --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                    <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Penduduk</span>
                        <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                            {{ number_format($totalWargaRw, 0, ',', '.') }}
                        </h3>
                        <span class="text-[10px] text-slate-400">Seluruh {{ $rwName }}</span>
                    </div>
                </div>

                {{-- Total Kartu Keluarga (KK) --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                    <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Kepala Keluarga (KK)</span>
                        <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                            {{ number_format($totalKkRw, 0, ',', '.') }}
                        </h3>
                        <span class="text-[10px] text-slate-400">Terdaftar aktif</span>
                    </div>
                </div>

                {{-- Jumlah Rukun Tetangga (RT) --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                    <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Rukun Tetangga</span>
                        <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                            {{ $totalRt }} RT
                        </h3>
                        <span class="text-[10px] text-slate-400">Dalam {{ $rwName }}</span>
                    </div>
                </div>

                {{-- Rata-rata Penduduk / RT --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4 hover:shadow-vuexy transition-all">
                    <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 text-[#FF9F43] flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Rata-rata per RT</span>
                        <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                            {{ number_format($avgPerRt, 0, ',', '.') }}
                        </h3>
                        <span class="text-[10px] text-slate-400">Jiwa per wilayah RT</span>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════════════
                 TABEL PEMBAGIAN DATA PER RT DALAM RW
            ══════════════════════════════════════════════════════════════════ --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-vuexy-sm overflow-hidden mb-8">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-[#4B465C]">Tabel Distribusi Data Kependudukan per RT</h3>
                            <span class="badge-vuexy-primary text-[10px] font-bold">Rincian Wilayah</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">
                            Perbandingan data statistik masing-masing RT di bawah naungan {{ $rwName }}. Klik baris RT untuk membuka profil demografi lengkapnya.
                        </p>
                    </div>
                    <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-100 self-start sm:self-auto">
                        <i class="fa-solid fa-hand-pointer text-[#7367F0] mr-1"></i> Klik baris untuk detail
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-5 py-3.5 text-left font-bold text-slate-500 uppercase tracking-wider">Wilayah RT</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Total Penduduk</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Kepala Keluarga</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Laki-laki</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Perempuan</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Balita (0-5)</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Anak (6-17)</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Dewasa (18-59)</th>
                                <th class="px-4 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Lansia (60+)</th>
                                <th class="px-5 py-3.5 text-center font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @php $totalWargaRwBase = max($totalWargaRw, 1); @endphp
                            @foreach ($perRtStats as $rtKey => $rtStat)
                                @php
                                    $pct = round(($rtStat['jumlah_warga'] / $totalWargaRwBase) * 100, 1);
                                @endphp
                                <tr @click="switchTab('{{ $rtKey }}')"
                                    class="hover:bg-[#7367F0]/5 transition-colors cursor-pointer group">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs text-white shrink-0
                                                @if($loop->index === 0) bg-gradient-to-br from-[#7367F0] to-[#9E95F5]
                                                @elseif($loop->index === 1) bg-gradient-to-br from-[#28C76F] to-[#5AE299]
                                                @elseif($loop->index === 2) bg-gradient-to-br from-[#FF9F43] to-[#FFBF78]
                                                @else bg-gradient-to-br from-[#00CFDD] to-[#40DFEB] @endif">
                                                {{ str_replace('RT ', '', $rtKey) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-[#4B465C] text-sm group-hover:text-[#7367F0] transition-colors">{{ $rtKey }}</p>
                                                <span class="text-[10px] text-slate-400">{{ $rwName }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap">
                                        <div class="flex flex-col items-center">
                                            <span class="font-bold text-[#4B465C] text-sm tabular-nums">{{ number_format($rtStat['jumlah_warga'], 0, ',', '.') }}</span>
                                            <div class="w-16 bg-slate-100 rounded-full h-1 mt-1 overflow-hidden">
                                                <div class="bg-[#7367F0] h-1 rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                            <span class="text-[9px] text-slate-400 mt-0.5">{{ $pct }}% dari RW</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap">
                                        <span class="font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg tabular-nums">
                                            {{ number_format($rtStat['jumlah_kk'], 0, ',', '.') }} KK
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap text-[#7367F0] font-semibold tabular-nums">
                                        {{ number_format($rtStat['laki_laki'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap text-[#EA5455] font-semibold tabular-nums">
                                        {{ number_format($rtStat['perempuan'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap tabular-nums text-slate-600">
                                        {{ number_format($rtStat['balita'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap tabular-nums text-slate-600">
                                        {{ number_format($rtStat['anak'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap tabular-nums text-slate-600">
                                        {{ number_format($rtStat['dewasa'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap tabular-nums text-slate-600">
                                        {{ number_format($rtStat['lansia'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <button type="button" @click.stop="switchTab('{{ $rtKey }}')"
                                            class="bg-[#7367F0]/10 hover:bg-[#7367F0] text-[#7367F0] hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1 mx-auto">
                                            <span>Rincian</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-50 font-bold text-slate-700 border-t border-slate-200">
                            <tr>
                                <td class="px-5 py-3.5">TOTAL {{ $rwName }}</td>
                                <td class="px-4 py-3.5 text-center text-[#7367F0] font-black text-sm tabular-nums">
                                    {{ number_format($totalWargaRw, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center tabular-nums">
                                    {{ number_format($totalKkRw, 0, ',', '.') }} KK
                                </td>
                                <td class="px-4 py-3.5 text-center text-[#7367F0] tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'laki_laki')), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center text-[#EA5455] tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'perempuan')), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'balita')), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'anak')), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'dewasa')), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center tabular-nums">
                                    {{ number_format(array_sum(array_column($perRtStats, 'lansia')), 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center text-slate-400 text-[10px] uppercase">Lengkap</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════════════
                 GRAFIK KOMPARASI ANTAR RT
            ══════════════════════════════════════════════════════════════════ --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {{-- Chart 1: Populasi Warga & KK per RT --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="font-bold text-[#4B465C] text-sm sm:text-base">Perbandingan Populasi per RT</h3>
                            <p class="text-[11px] text-slate-400">Jumlah Penduduk dan Kartu Keluarga setiap wilayah RT</p>
                        </div>
                        <span class="badge-vuexy-primary text-[10px]">Populasi</span>
                    </div>
                    <div class="relative h-64 sm:h-72">
                        <canvas id="publicWargaPerRtChart"></canvas>
                    </div>
                </div>

                {{-- Chart 2: Komparasi Gender per RT --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="font-bold text-[#4B465C] text-sm sm:text-base">Distribusi Jenis Kelamin per RT</h3>
                            <p class="text-[11px] text-slate-400">Komposisi Laki-laki vs Perempuan di setiap RT</p>
                        </div>
                        <span class="badge-vuexy-success text-[10px]">Gender</span>
                    </div>
                    <div class="relative h-64 sm:h-72">
                        <canvas id="publicGenderPerRtChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════════════
                 DEMOGRAFI AGREGAT SELURUH RW
            ══════════════════════════════════════════════════════════════════ --}}
            <div class="mb-6">
                <h3 class="text-lg font-bold text-[#4B465C] mb-1">Demografi Kependudukan Seluruh {{ $rwName }}</h3>
                <p class="text-xs text-slate-400 mb-4">Profil gabungan seluruh warga yang berdomisili di lingkungan {{ $rwName }}.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {{-- Kelompok Usia RW --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Kelompok Usia</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Balita, Anak, Dewasa, & Lansia</p>
                        <div class="relative h-56">
                            <canvas id="rwUsiaDoughnutChart"></canvas>
                        </div>
                    </div>

                    {{-- Rasio Gender RW --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Rasio Jenis Kelamin</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Laki-laki & Perempuan</p>
                        <div class="relative h-56">
                            <canvas id="rwGenderDoughnutChart"></canvas>
                        </div>
                    </div>

                    {{-- Tingkat Pendidikan RW --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Tingkat Pendidikan</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Jenjang pendidikan warga</p>
                        <div class="relative h-56">
                            <canvas id="rwPendidikanChart"></canvas>
                        </div>
                    </div>

                    {{-- Profesi / Pekerjaan Terbanyak --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm lg:col-span-2">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Pekerjaan & Profesi Warga (Top 8)</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Pekerjaan terbanyak di lingkungan {{ $rwName }}</p>
                        <div class="relative h-56">
                            <canvas id="rwPekerjaanChart"></canvas>
                        </div>
                    </div>

                    {{-- Agama & Status Pernikahan --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Agama & Kepercayaan</h4>
                        <p class="text-[10px] text-slate-400 mb-3">Distribusi keyakinan warga</p>
                        <div class="space-y-2.5 pt-2">
                            @foreach ($rwDemografi['agama'] as $agamaName => $agamaCount)
                                @php $agamaPct = round(($agamaCount / $totalWargaRwBase) * 100, 1); @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600">{{ $agamaName }}</span>
                                        <span class="font-bold text-[#4B465C] tabular-nums">{{ $agamaCount }} ({{ $agamaPct }}%)</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#7367F0] h-1.5 rounded-full" style="width: {{ $agamaPct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ══════════════════════════════════════════════════════════════════
             TAMPILAN 2..5: TINGKAT PER RT (TERBAGI RINCI PER WILAYAH RT)
        ══════════════════════════════════════════════════════════════════ --}}
        @foreach ($activeRts as $rtKey)
            @php
                $rtData = $perRtStats[$rtKey] ?? [];
                $rtDetailData = $rtDetails[$rtKey] ?? [];
                $rtWargaCount = $rtData['jumlah_warga'] ?? 0;
                $rtBase = max($rtWargaCount, 1);
            @endphp
            <div x-show="activeTab === '{{ $rtKey }}'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display: none;">

                {{-- RT Context Banner --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center font-black text-xl shrink-0">
                            {{ str_replace('RT ', '', $rtKey) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-xl font-bold text-[#4B465C]">Wilayah {{ $rtKey }}</h2>
                                <span class="badge-vuexy-primary text-[10px] font-bold">Bagian dari {{ $rwName }}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">
                                Data demografis kependudukan spesifik warga di lingkungan {{ $rtKey }}.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <button type="button" @click="switchTab('RW')"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span>Kembali ke Seluruh {{ $rwName }}</span>
                        </button>
                    </div>
                </div>

                {{-- 4 Stat Cards RT --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Penduduk</span>
                            <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                                {{ number_format($rtWargaCount, 0, ',', '.') }}
                            </h3>
                            <span class="text-[10px] text-slate-400">{{ $rtKey }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-address-card"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kepala Keluarga (KK)</span>
                            <h3 class="text-2xl font-black text-[#4B465C] mt-0.5 tabular-nums">
                                {{ number_format($rtData['jumlah_kk'] ?? 0, 0, ',', '.') }}
                            </h3>
                            <span class="text-[10px] text-slate-400">Kartu Keluarga</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-mars"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Laki-laki</span>
                            <h3 class="text-2xl font-black text-[#00CFDD] mt-0.5 tabular-nums">
                                {{ number_format($rtData['laki_laki'] ?? 0, 0, ',', '.') }}
                            </h3>
                            <span class="text-[10px] text-slate-400">
                                {{ round((($rtData['laki_laki'] ?? 0) / $rtBase) * 100, 1) }}% warga
                            </span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 text-[#EA5455] flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-venus"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perempuan</span>
                            <h3 class="text-2xl font-black text-[#EA5455] mt-0.5 tabular-nums">
                                {{ number_format($rtData['perempuan'] ?? 0, 0, ',', '.') }}
                            </h3>
                            <span class="text-[10px] text-slate-400">
                                {{ round((($rtData['perempuan'] ?? 0) / $rtBase) * 100, 1) }}% warga
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kelompok Usia Cards RT --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    @php
                        $usiaItems = [
                            ['label' => 'Balita', 'sub' => '0–5 tahun', 'val' => $rtData['balita'] ?? 0, 'color' => '#28C76F', 'bg' => '#28C76F/10'],
                            ['label' => 'Anak-anak', 'sub' => '6–17 tahun', 'val' => $rtData['anak'] ?? 0, 'color' => '#00CFDD', 'bg' => '#00CFDD/10'],
                            ['label' => 'Dewasa', 'sub' => '18–59 tahun', 'val' => $rtData['dewasa'] ?? 0, 'color' => '#7367F0', 'bg' => '#7367F0/10'],
                            ['label' => 'Lansia', 'sub' => '60+ tahun', 'val' => $rtData['lansia'] ?? 0, 'color' => '#FF9F43', 'bg' => '#FF9F43/10'],
                        ];
                    @endphp
                    @foreach ($usiaItems as $item)
                        @php $uPct = round(($item['val'] / $rtBase) * 100, 1); @endphp
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-vuexy-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="text-xs font-bold text-slate-600">{{ $item['label'] }}</p>
                                    <span class="text-[10px] text-slate-400">{{ $item['sub'] }}</span>
                                </div>
                                <span class="text-xl font-black tabular-nums" style="color: {{ $item['color'] }}">
                                    {{ $item['val'] }}
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mt-3">
                                <div class="h-1.5 rounded-full" style="width: {{ $uPct }}%; background-color: {{ $item['color'] }}"></div>
                            </div>
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $uPct }}% dari total warga</span>
                        </div>
                    @endforeach
                </div>

                {{-- Detail Demografi Spesifik RT --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    {{-- Pendidikan di RT ini --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Tingkat Pendidikan ({{ $rtKey }})</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Jenjang pendidikan warga di {{ $rtKey }}</p>
                        <div class="space-y-2.5">
                            @forelse ($rtDetailData['pendidikan'] ?? [] as $pName => $pCount)
                                @php $pPct = round(($pCount / $rtBase) * 100, 1); @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600">{{ $pName }}</span>
                                        <span class="font-bold text-[#4B465C] tabular-nums">{{ $pCount }} ({{ $pPct }}%)</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#7367F0] h-1.5 rounded-full" style="width: {{ $pPct }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 text-center py-4">Belum ada data pendidikan.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Pekerjaan di RT ini --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Pekerjaan Terbanyak ({{ $rtKey }})</h4>
                        <p class="text-[10px] text-slate-400 mb-4">Profesi warga di wilayah {{ $rtKey }}</p>
                        <div class="space-y-2.5">
                            @forelse ($rtDetailData['pekerjaan'] ?? [] as $pekName => $pekCount)
                                @php $pekPct = round(($pekCount / $rtBase) * 100, 1); @endphp
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-medium text-slate-600 truncate mr-2">{{ $pekName }}</span>
                                        <span class="font-bold text-[#4B465C] tabular-nums shrink-0">{{ $pekCount }} ({{ $pekPct }}%)</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#28C76F] h-1.5 rounded-full" style="width: {{ $pekPct }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 text-center py-4">Belum ada data pekerjaan.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Status Perkawinan & Agama RT --}}
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-vuexy-sm">
                        <h4 class="font-bold text-[#4B465C] text-sm mb-1">Agama & Perkawinan ({{ $rtKey }})</h4>
                        <p class="text-[10px] text-slate-400 mb-3">Distribusi keyakinan & status pernikahan</p>
                        
                        <div class="space-y-2 mb-4">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Agama:</span>
                            @foreach ($rtDetailData['agama'] ?? [] as $aName => $aCount)
                                <div class="flex justify-between items-center text-xs py-1 border-b border-slate-50 last:border-0">
                                    <span class="text-slate-600">{{ $aName }}</span>
                                    <span class="font-bold text-[#4B465C]">{{ $aCount }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-2 pt-2 border-t border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Pernikahan:</span>
                            @foreach ($rtDetailData['statusPerkawinan'] ?? [] as $spName => $spCount)
                                <div class="flex justify-between items-center text-xs py-1 border-b border-slate-50 last:border-0">
                                    <span class="text-slate-600">{{ $spName }}</span>
                                    <span class="font-bold text-[#4B465C]">{{ $spCount }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        @endforeach

    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         CHART.JS INITIALIZATION
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartData = @json($wargaPerRtChart);
            const rwDemografi = @json($rwDemografi);

            // Chart 1: Populasi Warga & KK per RT
            const ctx1 = document.getElementById('publicWargaPerRtChart');
            if (ctx1) {
                new Chart(ctx1.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Jumlah Penduduk',
                                data: chartData.data,
                                backgroundColor: '#7367F0',
                                borderRadius: 8,
                                barPercentage: 0.6,
                            },
                            {
                                label: 'Kepala Keluarga (KK)',
                                data: chartData.kk,
                                backgroundColor: '#28C76F',
                                borderRadius: 8,
                                barPercentage: 0.6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { font: { size: 11 } } },
                            x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } }
                        },
                        plugins: {
                            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }

            // Chart 2: Gender per RT
            const ctx2 = document.getElementById('publicGenderPerRtChart');
            if (ctx2) {
                new Chart(ctx2.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Laki-laki',
                                data: chartData.laki,
                                backgroundColor: '#00CFDD',
                                borderRadius: 8,
                                barPercentage: 0.6,
                            },
                            {
                                label: 'Perempuan',
                                data: chartData.perempuan,
                                backgroundColor: '#EA5455',
                                borderRadius: 8,
                                barPercentage: 0.6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { font: { size: 11 } } },
                            x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } }
                        },
                        plugins: {
                            legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } }
                        }
                    }
                });
            }

            // Chart 3: RW Kelompok Usia (Doughnut)
            const ctx3 = document.getElementById('rwUsiaDoughnutChart');
            if (ctx3 && rwDemografi.usiaStats) {
                new Chart(ctx3.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(rwDemografi.usiaStats),
                        datasets: [{
                            data: Object.values(rwDemografi.usiaStats),
                            backgroundColor: ['#28C76F', '#00CFDD', '#7367F0', '#FF9F43'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                        }
                    }
                });
            }

            // Chart 4: RW Gender (Doughnut)
            const ctx4 = document.getElementById('rwGenderDoughnutChart');
            if (ctx4 && rwDemografi.jenisKelamin) {
                new Chart(ctx4.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(rwDemografi.jenisKelamin),
                        datasets: [{
                            data: Object.values(rwDemografi.jenisKelamin),
                            backgroundColor: ['#7367F0', '#EA5455'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                        }
                    }
                });
            }

            // Chart 5: RW Pendidikan (Horizontal Bar)
            const ctx5 = document.getElementById('rwPendidikanChart');
            if (ctx5 && rwDemografi.pendidikan) {
                new Chart(ctx5.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: Object.keys(rwDemografi.pendidikan),
                        datasets: [{
                            label: 'Jumlah Warga',
                            data: Object.values(rwDemografi.pendidikan),
                            backgroundColor: '#7367F0',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { beginAtZero: true, grid: { color: '#F1F0FE' } },
                            y: { grid: { display: false }, ticks: { font: { size: 10 } } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }

            // Chart 6: RW Pekerjaan (Bar)
            const ctx6 = document.getElementById('rwPekerjaanChart');
            if (ctx6 && rwDemografi.pekerjaan) {
                new Chart(ctx6.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: Object.keys(rwDemografi.pekerjaan),
                        datasets: [{
                            label: 'Jumlah Warga',
                            data: Object.values(rwDemografi.pekerjaan),
                            backgroundColor: '#28C76F',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' } },
                            x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
</x-public-layout>

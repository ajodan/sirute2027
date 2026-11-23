<x-app-layout>
    {{-- ══════════════════════════════════════════════════════════════════
    HEADER
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="text-xl font-bold text-[#4B465C]">Statistik Kependudukan</h2>
                <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">{{ $rwName }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">
                Data demografis kependudukan seluruh wilayah <span
                    class="font-semibold text-[#7367F0]">{{ $rwName }}</span>
                yang mencakup <span class="font-semibold">{{ count($activeRts) }} RT</span>.
                Klik baris pada tabel untuk melihat detail statistik per RT.
            </p>
        </div>
        <div class="flex gap-2 items-center shrink-0">
            <span class="text-xs text-slate-400">Diperbarui: {{ now()->isoFormat('D MMM YYYY, HH:mm') }}</span>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    STAT CARDS RINGKASAN RW
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Card: Total Warga --}}
        <div
            class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total Warga</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">
                    {{ number_format($totalWargaRw, 0, ',', '.') }}
                </h3>
                <span class="text-[10px] text-slate-400">Seluruh {{ $rwName }}</span>
            </div>
        </div>

        {{-- Card: Total KK --}}
        <div
            class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total KK</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">
                    {{ number_format($totalKkRw, 0, ',', '.') }}
                </h3>
                <span class="text-[10px] text-slate-400">Kartu Keluarga aktif</span>
            </div>
        </div>

        {{-- Card: Jumlah RT --}}
        <div
            class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 flex items-center justify-center text-[#00CFDD] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Jumlah RT</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5">{{ $totalRt }}</h3>
                <span class="text-[10px] text-slate-400">Rukun Tetangga aktif</span>
            </div>
        </div>

        {{-- Card: Rata-rata per RT --}}
        <div
            class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#FF9F43]/10 flex items-center justify-center text-[#FF9F43] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Rata-rata/RT</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">
                    {{ number_format($avgPerRt, 0, ',', '.') }}
                </h3>
                <span class="text-[10px] text-slate-400">Warga per RT</span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    SECTION 1 – PERBANDINGAN ANTAR RT
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200/60 p-6 shadow-vuexy-sm mb-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-[#4B465C] text-base">Distribusi Warga per RT</h3>
                <p class="text-xs text-slate-400 mt-0.5">Perbandingan jumlah penduduk setiap Rukun Tetangga dalam
                    {{ $rwName }}
                </p>
            </div>
            <div class="flex gap-2">
                @foreach ($activeRts as $rt)
                    <button onclick="openRtModal('{{ $rt }}')"
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#7367F0]/10 text-[#7367F0] hover:bg-[#7367F0] hover:text-white transition-all duration-200">
                        {{ $rt }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Bar Chart Warga per RT --}}
            <div>
                <h4 class="text-sm font-semibold text-slate-500 mb-3">Jumlah Warga</h4>
                <div class="relative h-72">
                    <canvas id="wargaPerRtChart"></canvas>
                </div>
            </div>

            {{-- Grouped bar: laki vs perempuan per RT --}}
            <div>
                <h4 class="text-sm font-semibold text-slate-500 mb-3">Jenis Kelamin per RT</h4>
                <div class="relative h-72">
                    <canvas id="jenisKelaminPerRtChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    SECTION 2 – DEMOGRAFI KESELURUHAN RW
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        {{-- Jenis Kelamin --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Jenis Kelamin</h3>
            <p class="text-[10px] text-slate-400 mb-4">Distribusi di seluruh {{ $rwName }}</p>
            <div class="relative h-52"><canvas id="rwJenisKelaminChart"></canvas></div>
        </div>

        {{-- Usia --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Kelompok Usia</h3>
            <p class="text-[10px] text-slate-400 mb-4">Balita, Anak, Dewasa, Lansia</p>
            <div class="relative h-52"><canvas id="rwUsiaChart"></canvas></div>
        </div>

        {{-- Status Perkawinan --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Status Perkawinan</h3>
            <p class="text-[10px] text-slate-400 mb-4">Seluruh warga {{ $rwName }}</p>
            <div class="relative h-52"><canvas id="rwStatusPerkawinanChart"></canvas></div>
        </div>

        {{-- Agama --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Agama</h3>
            <p class="text-[10px] text-slate-400 mb-4">Distribusi kepercayaan warga</p>
            <div class="relative h-52"><canvas id="rwAgamaChart"></canvas></div>
        </div>

        {{-- Pendidikan --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Pendidikan</h3>
            <p class="text-[10px] text-slate-400 mb-4">Tingkat pendidikan warga</p>
            <div class="relative h-52"><canvas id="rwPendidikanChart"></canvas></div>
        </div>

        {{-- Pekerjaan --}}
        <div class="bg-white rounded-xl border border-slate-200/60 p-5 shadow-vuexy-sm">
            <h3 class="text-sm font-bold text-[#4B465C] mb-1">Pekerjaan</h3>
            <p class="text-[10px] text-slate-400 mb-4">10 profesi terbanyak</p>
            <div class="relative h-52"><canvas id="rwPekerjaanChart"></canvas></div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    SECTION 3 – TABEL RINGKASAN PER RT
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-vuexy-sm overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-[#4B465C] text-base">Tabel Ringkasan per RT</h3>
                <p class="text-xs text-slate-400 mt-0.5">Klik baris atau tombol detail untuk melihat statistik lengkap
                    setiap RT</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/60">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">RT
                        </th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Total Warga</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Total KK</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Laki-laki</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Perempuan</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Balita</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Anak</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Dewasa</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Lansia</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $totalWargaRwForPct = $totalWargaRw ?: 1; @endphp
                    @foreach ($perRtStats as $rt => $stat)
                        <tr class="hover:bg-[#7367F0]/5 transition-colors duration-150 cursor-pointer group"
                            onclick="openRtModal('{{ $rt }}')">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs shrink-0
                                                        @if($loop->index === 0) bg-gradient-to-br from-[#7367F0] to-[#8F85F3] shadow-md shadow-[#7367F0]/30
                                                        @elseif($loop->index === 1) bg-gradient-to-br from-[#28C76F] to-[#48DA89] shadow-md shadow-[#28C76F]/30
                                                        @elseif($loop->index === 2) bg-gradient-to-br from-[#FF9F43] to-[#FFB976] shadow-md shadow-[#FF9F43]/30
                                                        @else bg-gradient-to-br from-[#00CFDD] to-[#29D9E3] shadow-md shadow-[#00CFDD]/30 @endif">
                                        {{ str_replace('RT ', '', $rt) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#4B465C] text-sm">{{ $rt }}</p>
                                        <p class="text-[10px] text-slate-400">RW 13</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col items-center">
                                    <span
                                        class="font-bold text-[#4B465C] tabular-nums">{{ number_format($stat['jumlah_warga'], 0, ',', '.') }}</span>
                                    <div class="w-16 h-1 rounded-full bg-slate-100 mt-1">
                                        <div class="h-1 rounded-full bg-[#7367F0]"
                                            style="width: {{ $totalWargaRwForPct > 0 ? round(($stat['jumlah_warga'] / $totalWargaRwForPct) * 100) : 0 }}%">
                                        </div>
                                    </div>
                                    <span
                                        class="text-[9px] text-slate-400 mt-0.5">{{ $totalWargaRwForPct > 0 ? round(($stat['jumlah_warga'] / $totalWargaRwForPct) * 100) : 0 }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="font-semibold text-[#4B465C] tabular-nums">{{ number_format($stat['jumlah_kk'], 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 text-[#00CFDD] font-semibold text-sm">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2a4 4 0 100 8 4 4 0 000-8zm0 10c-4.42 0-8 1.79-8 4v2h16v-2c0-2.21-3.58-4-8-4z" />
                                    </svg>
                                    {{ number_format($stat['laki_laki'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 text-[#EA5455] font-semibold text-sm">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2a4 4 0 100 8 4 4 0 000-8zm0 10c-4.42 0-8 1.79-8 4v2h16v-2c0-2.21-3.58-4-8-4z" />
                                    </svg>
                                    {{ number_format($stat['perempuan'], 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#28C76F]/10 text-[#28C76F]">{{ $stat['balita'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#00CFDD]/10 text-[#00CFDD]">{{ $stat['anak'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#7367F0]/10 text-[#7367F0]">{{ $stat['dewasa'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FF9F43]/10 text-[#FF9F43]">{{ $stat['lansia'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="event.stopPropagation(); openRtModal('{{ $rt }}')"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#7367F0]/10 text-[#7367F0] text-xs font-semibold hover:bg-[#7367F0] hover:text-white transition-all duration-200 group-hover:bg-[#7367F0] group-hover:text-white">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                {{-- Footer Row: Total RW --}}
                <tfoot class="bg-[#7367F0]/5 border-t-2 border-[#7367F0]/20">
                    <tr>
                        <td class="px-6 py-3">
                            <span class="font-bold text-[#7367F0] text-sm">TOTAL {{ $rwName }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#4B465C] tabular-nums">{{ number_format($totalWargaRw, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#4B465C] tabular-nums">{{ number_format($totalKkRw, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#00CFDD] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'laki_laki')), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#EA5455] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'perempuan')), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#28C76F] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'balita')), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#00CFDD] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'anak')), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#7367F0] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'dewasa')), 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span
                                class="font-bold text-[#FF9F43] tabular-nums">{{ number_format(array_sum(array_column($perRtStats, 'lansia')), 0, ',', '.') }}</span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    MODAL DETAIL PER RT
    ══════════════════════════════════════════════════════════════════ --}}
    <div id="rtDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeRtModal()"></div>

        {{-- Modal Panel --}}
        <div
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-y-auto flex flex-col">
            {{-- Modal Header --}}
            <div
                class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between z-10 rounded-t-2xl">
                <div class="flex items-center gap-3">
                    <div id="modalRtBadge"
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#7367F0] to-[#8F85F3] flex items-center justify-center text-white font-bold text-sm">
                        —
                    </div>
                    <div>
                        <h3 id="modalRtTitle" class="font-bold text-[#4B465C] text-lg">Detail RT</h3>
                        <p class="text-xs text-slate-400">Statistik Kependudukan Lengkap · RW 13</p>
                    </div>
                </div>
                <button onclick="closeRtModal()"
                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Loading State --}}
            <div id="modalLoading" class="flex-1 flex items-center justify-center py-20">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-10 h-10 border-4 border-[#7367F0]/30 border-t-[#7367F0] rounded-full animate-spin">
                    </div>
                    <p class="text-sm text-slate-400 font-medium">Memuat data statistik...</p>
                </div>
            </div>

            {{-- Modal Content --}}
            <div id="modalContent" class="hidden p-6">
                {{-- Quick Stats --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-[#7367F0]/5 rounded-xl p-4 text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Warga</p>
                        <p id="mdJumlahWarga" class="text-2xl font-bold text-[#7367F0] mt-1 tabular-nums">-</p>
                    </div>
                    <div class="bg-[#28C76F]/5 rounded-xl p-4 text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total KK</p>
                        <p id="mdJumlahKk" class="text-2xl font-bold text-[#28C76F] mt-1 tabular-nums">-</p>
                    </div>
                    <div class="bg-[#00CFDD]/5 rounded-xl p-4 text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Laki-laki</p>
                        <p id="mdLakiLaki" class="text-2xl font-bold text-[#00CFDD] mt-1 tabular-nums">-</p>
                    </div>
                    <div class="bg-[#EA5455]/5 rounded-xl p-4 text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perempuan</p>
                        <p id="mdPerempuan" class="text-2xl font-bold text-[#EA5455] mt-1 tabular-nums">-</p>
                    </div>
                </div>

                {{-- Charts Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-5">
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Jenis Kelamin</h4>
                        <div class="relative h-44"><canvas id="mdJenisKelaminChart"></canvas></div>
                    </div>
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Kelompok Usia</h4>
                        <div class="relative h-44"><canvas id="mdUsiaChart"></canvas></div>
                    </div>
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Status Perkawinan</h4>
                        <div class="relative h-44"><canvas id="mdStatusPerkawinanChart"></canvas></div>
                    </div>
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Agama</h4>
                        <div class="relative h-44"><canvas id="mdAgamaChart"></canvas></div>
                    </div>
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Pendidikan</h4>
                        <div class="relative h-44"><canvas id="mdPendidikanChart"></canvas></div>
                    </div>
                    <div class="bg-slate-50/60 rounded-xl p-4">
                        <h4 class="text-xs font-bold text-slate-500 mb-3">Hubungan Keluarga</h4>
                        <div class="relative h-44"><canvas id="mdHubunganKeluargaChart"></canvas></div>
                    </div>
                </div>

                {{-- Pekerjaan bar full width --}}
                <div class="bg-slate-50/60 rounded-xl p-4">
                    <h4 class="text-xs font-bold text-slate-500 mb-3">Pekerjaan</h4>
                    <div class="relative h-52"><canvas id="mdPekerjaanChart"></canvas></div>
                </div>

                {{-- Status Penduduk --}}
                <div class="bg-slate-50/60 rounded-xl p-4 mt-5">
                    <h4 class="text-xs font-bold text-slate-500 mb-3">Status Penduduk</h4>
                    <div id="mdStatusPendudukBars" class="space-y-2"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
    SCRIPTS
    ══════════════════════════════════════════════════════════════════ --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ── COLOR PALETTE ────────────────────────────────────────────────────────
        const COLORS = {
            primary: '#7367F0',
            success: '#28C76F',
            info: '#00CFDD',
            warning: '#FF9F43',
            danger: '#EA5455',
            muted: '#808390',
            palette: ['#7367F0', '#28C76F', '#FF9F43', '#00CFDD', '#EA5455', '#808390', '#a8a29e', '#c084fc', '#f97316', '#22d3ee'],
        };

        const chartDefaults = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#808390', font: { family: 'Public Sans, Inter, sans-serif', size: 10 }, boxWidth: 12, padding: 10 }
                }
            }
        };

        function makeDonut(id, labels, data, colorsArr) {
            const ctx = document.getElementById(id)?.getContext('2d');
            if (!ctx) return null;
            return new Chart(ctx, {
                type: 'doughnut',
                data: { labels, datasets: [{ data, backgroundColor: colorsArr, borderWidth: 0 }] },
                options: { ...chartDefaults, cutout: '65%' }
            });
        }

        function makeBar(id, labels, data, color, horizontal = false) {
            const ctx = document.getElementById(id)?.getContext('2d');
            if (!ctx) return null;
            return new Chart(ctx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{ label: 'Jumlah', data, backgroundColor: color, borderRadius: 5 }]
                },
                options: {
                    ...chartDefaults,
                    indexAxis: horizontal ? 'y' : 'x',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: !horizontal, color: '#F1F0FE' }, ticks: { color: '#808390', font: { size: 9 } } },
                        y: { beginAtZero: true, grid: { display: horizontal, color: '#F1F0FE' }, ticks: { color: '#808390', font: { size: 9 } } }
                    }
                }
            });
        }

        // ── DATA FROM PHP ────────────────────────────────────────────────────────
        const perRtStats = @json($perRtStats);
        const wargaPerRtChart = @json($wargaPerRtChart);
        const rwDemografi = @json($rwDemografi);

        // ── RW-WIDE CHARTS ───────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function () {
            // Warga per RT (vertical bar)
            const rtColors = [COLORS.primary, COLORS.success, COLORS.warning, COLORS.info];
            makeBar('wargaPerRtChart', wargaPerRtChart.labels, wargaPerRtChart.data, rtColors);

            // Jenis Kelamin per RT (grouped bar)
            const rtKeys = Object.keys(perRtStats);
            const lakiData = rtKeys.map(k => perRtStats[k].laki_laki);
            const perempuanData = rtKeys.map(k => perRtStats[k].perempuan);

            const jkCtx = document.getElementById('jenisKelaminPerRtChart')?.getContext('2d');
            if (jkCtx) {
                new Chart(jkCtx, {
                    type: 'bar',
                    data: {
                        labels: rtKeys,
                        datasets: [
                            { label: 'Laki-laki', data: lakiData, backgroundColor: COLORS.info, borderRadius: 4 },
                            { label: 'Perempuan', data: perempuanData, backgroundColor: COLORS.danger, borderRadius: 4 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { color: '#808390', font: { size: 10 } } } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#808390' } },
                            y: { beginAtZero: true, grid: { color: '#F1F0FE' }, ticks: { color: '#808390', stepSize: 1 } }
                        }
                    }
                });
            }

            // RW Jenis Kelamin donut
            makeDonut('rwJenisKelaminChart',
                Object.keys(rwDemografi.jenisKelamin),
                Object.values(rwDemografi.jenisKelamin),
                [COLORS.info, COLORS.danger, COLORS.warning]);

            // RW Usia donut
            makeDonut('rwUsiaChart',
                Object.keys(rwDemografi.usiaStats),
                Object.values(rwDemografi.usiaStats),
                [COLORS.success, COLORS.info, COLORS.primary, COLORS.warning]);

            // RW Status Perkawinan donut
            makeDonut('rwStatusPerkawinanChart',
                Object.keys(rwDemografi.statusPerkawinan),
                Object.values(rwDemografi.statusPerkawinan),
                [COLORS.success, COLORS.primary, COLORS.danger, COLORS.warning]);

            // RW Agama donut
            makeDonut('rwAgamaChart',
                Object.keys(rwDemografi.agama),
                Object.values(rwDemografi.agama),
                COLORS.palette);

            // RW Pendidikan donut
            makeDonut('rwPendidikanChart',
                Object.keys(rwDemografi.pendidikan),
                Object.values(rwDemografi.pendidikan),
                COLORS.palette);

            // RW Pekerjaan horizontal bar
            makeBar('rwPekerjaanChart',
                Object.keys(rwDemografi.pekerjaan),
                Object.values(rwDemografi.pekerjaan),
                COLORS.warning, true);
        });

        // ── MODAL LOGIC ─────────────────────────────────────────────────────────
        const modalCharts = {};
        let currentRtData = null;

        function destroyModalCharts() {
            ['mdJenisKelaminChart', 'mdUsiaChart', 'mdStatusPerkawinanChart', 'mdAgamaChart', 'mdPendidikanChart', 'mdHubunganKeluargaChart', 'mdPekerjaanChart']
                .forEach(id => { if (modalCharts[id]) { modalCharts[id].destroy(); delete modalCharts[id]; } });
        }

        function openRtModal(rt) {
            const modal = document.getElementById('rtDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            // Reset state
            document.getElementById('modalLoading').classList.remove('hidden');
            document.getElementById('modalContent').classList.add('hidden');
            document.getElementById('modalRtTitle').textContent = 'Detail ' + rt;
            document.getElementById('modalRtBadge').textContent = rt.replace('RT ', '');
            destroyModalCharts();

            // AJAX fetch
            const baseUrl = "{{ url('admin/statistik-rw/rt') }}/";
            const rtSlug = rt.replace(/\s+/g, ''); // "RT 01" -> "RT01"
            fetch(baseUrl + encodeURIComponent(rtSlug), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(data => {
                    renderModalContent(data);
                })
                .catch(err => {
                    document.getElementById('modalLoading').innerHTML = `<p class="text-sm text-red-500 font-medium">Gagal memuat data. Silakan coba lagi.</p>`;
                    console.error(err);
                });
        }

        function renderModalContent(data) {
            currentRtData = data;

            // Quick stats
            document.getElementById('mdJumlahWarga').textContent = data.jumlah_warga.toLocaleString('id-ID');
            document.getElementById('mdJumlahKk').textContent = data.jumlah_kk.toLocaleString('id-ID');

            const lakiVal = data.jenis_kelamin['Laki-laki'] || 0;
            const prmpVal = data.jenis_kelamin['Perempuan'] || 0;
            document.getElementById('mdLakiLaki').textContent = lakiVal.toLocaleString('id-ID');
            document.getElementById('mdPerempuan').textContent = prmpVal.toLocaleString('id-ID');

            // Show content
            document.getElementById('modalLoading').classList.add('hidden');
            document.getElementById('modalContent').classList.remove('hidden');

            // Destroy old charts then build new
            destroyModalCharts();

            requestAnimationFrame(() => {
                modalCharts['mdJenisKelaminChart'] = makeDonut('mdJenisKelaminChart',
                    Object.keys(data.jenis_kelamin), Object.values(data.jenis_kelamin),
                    [COLORS.info, COLORS.danger, COLORS.warning]);

                modalCharts['mdUsiaChart'] = makeDonut('mdUsiaChart',
                    Object.keys(data.usia), Object.values(data.usia),
                    [COLORS.success, COLORS.info, COLORS.primary, COLORS.warning]);

                modalCharts['mdStatusPerkawinanChart'] = makeDonut('mdStatusPerkawinanChart',
                    Object.keys(data.status_perkawinan), Object.values(data.status_perkawinan),
                    [COLORS.success, COLORS.primary, COLORS.danger, COLORS.warning]);

                modalCharts['mdAgamaChart'] = makeDonut('mdAgamaChart',
                    Object.keys(data.agama), Object.values(data.agama), COLORS.palette);

                modalCharts['mdPendidikanChart'] = makeDonut('mdPendidikanChart',
                    Object.keys(data.pendidikan), Object.values(data.pendidikan), COLORS.palette);

                modalCharts['mdHubunganKeluargaChart'] = makeDonut('mdHubunganKeluargaChart',
                    Object.keys(data.hubungan_keluarga), Object.values(data.hubungan_keluarga), COLORS.palette);

                modalCharts['mdPekerjaanChart'] = makeBar('mdPekerjaanChart',
                    Object.keys(data.pekerjaan), Object.values(data.pekerjaan),
                    COLORS.warning, true);

                // Status Penduduk: progress bars
                const spContainer = document.getElementById('mdStatusPendudukBars');
                spContainer.innerHTML = '';
                const spEntries = Object.entries(data.status_penduduk);
                const spTotal = spEntries.reduce((s, [, v]) => s + v, 0) || 1;
                const spColors = [COLORS.info, COLORS.warning, COLORS.primary, COLORS.danger, COLORS.success];
                spEntries.forEach(([label, count], i) => {
                    const pct = Math.round((count / spTotal) * 100);
                    spContainer.innerHTML += `
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-slate-600">${label}</span>
                            <span class="font-bold text-slate-400">${count.toLocaleString('id-ID')} (${pct}%)</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full">
                            <div class="h-2 rounded-full transition-all duration-700" style="width:${pct}%;background:${spColors[i % spColors.length]}"></div>
                        </div>
                    </div>`;
                });
                if (spEntries.length === 0) {
                    spContainer.innerHTML = '<p class="text-xs text-slate-400 text-center py-3">Tidak ada data</p>';
                }
            });
        }

        function closeRtModal() {
            const modal = document.getElementById('rtDetailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // Close on Escape
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeRtModal(); });
    </script>
</x-app-layout>
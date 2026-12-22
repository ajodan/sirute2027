<x-app-layout>
    {{-- ════════════════════════════════════════════════════════════════
         HEADER
    ════════════════════════════════════════════════════════════════ --}}
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="text-xl font-bold text-[#4B465C]">Daftar Pemilih Tetap (DPT) — Berdasarkan NIK</h2>
                @if($isRwScope)
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">
                        {{ $rtFilter ?? 'Seluruh RW 13' }}
                    </span>
                @else
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">{{ $userRt }} / RW 13</span>
                @endif
                <span class="bg-[#28C76F]/10 text-[#28C76F] border border-[#28C76F]/20 text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                    Status Penduduk: Tetap
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">
                Berdasarkan <span class="font-semibold text-[#7367F0]">UU No. 7 Tahun 2017 tentang Pemilihan Umum</span>
                Pasal 198–200 · Hari-H Pemilihan:
                <span class="font-semibold text-[#4B465C]">{{ $tanggalHariH->isoFormat('D MMMM YYYY') }}</span>
            </p>
        </div>

        {{-- Tombol Export --}}
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.dpt.export', array_filter(['tanggal_hari_h' => $tanggalHariH->toDateString(), 'rt_filter' => $rtFilter, 'search' => $search, 'jenis_kelamin' => $filterJK])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#EA5455] text-white text-xs font-bold hover:bg-[#c93d3e] transition-all duration-200 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Export PDF (Per NIK)
            </a>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak
            </button>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         SUB-NAV TABS (KK vs NIK)
    ════════════════════════════════════════════════════════════════ --}}
    <div class="flex items-center gap-2 mb-6 bg-slate-100/80 p-1.5 rounded-xl w-fit">
        <a href="{{ route('admin.dpt.kk', request()->query()) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 text-slate-500 hover:text-[#7367F0] hover:bg-white flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
            </svg>
            Berdasarkan Kartu Keluarga (KK)
        </a>
        <a href="{{ route('admin.dpt.nik', request()->query()) }}"
           class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 bg-[#7367F0] text-white shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Berdasarkan NIK
        </a>
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         STAT CARDS
    ════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#7367F0]/10 flex items-center justify-center text-[#7367F0] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total Kartu Keluarga</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">{{ number_format($totalKk ?? 0, 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">KK memiliki pemilih DPT</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#28C76F]/10 flex items-center justify-center text-[#28C76F] shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Total Pemilih (DPT)</span>
                <h3 class="text-2xl font-bold text-[#4B465C] mt-0.5 tabular-nums">{{ number_format($totalDpt, 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">Status Penduduk: Tetap</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#00CFDD]/10 flex items-center justify-center text-[#00CFDD] shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2a4 4 0 100 8 4 4 0 000-8zm0 10c-4.42 0-8 1.79-8 4v2h16v-2c0-2.21-3.58-4-8-4z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Laki-laki</span>
                <h3 class="text-2xl font-bold text-[#00CFDD] mt-0.5 tabular-nums">{{ number_format($totalLaki, 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">
                    {{ $totalDpt > 0 ? round(($totalLaki / $totalDpt) * 100) : 0 }}% dari total DPT
                </span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200/60 shadow-vuexy-sm hover:shadow-vuexy transition-all duration-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EA5455]/10 flex items-center justify-center text-[#EA5455] shrink-0">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2a4 4 0 100 8 4 4 0 000-8zm0 10c-4.42 0-8 1.79-8 4v2h16v-2c0-2.21-3.58-4-8-4z"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Perempuan</span>
                <h3 class="text-2xl font-bold text-[#EA5455] mt-0.5 tabular-nums">{{ number_format($totalPerempuan, 0, ',', '.') }}</h3>
                <span class="text-[10px] text-slate-400">
                    {{ $totalDpt > 0 ? round(($totalPerempuan / $totalDpt) * 100) : 0 }}% dari total DPT
                </span>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         FILTER FORM
    ════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-vuexy-sm p-4 mb-6">
        <form action="{{ route('admin.dpt.index') }}" method="GET"
              class="flex flex-col md:flex-row gap-3 items-stretch md:items-end">

            {{-- Tanggal Hari-H --}}
            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hari-H Pemilihan</label>
                <input type="date" name="tanggal_hari_h"
                       value="{{ $tanggalHariH->toDateString() }}"
                       class="rounded-lg border-gray-300 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]">
            </div>

            {{-- Filter RT (khusus Superadmin/RW) --}}
            @if($isRwScope)
            <div class="flex flex-col gap-1 min-w-[120px]">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Filter RT</label>
                <select name="rt_filter"
                        class="rounded-lg border-gray-300 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]">
                    <option value="">Semua RT (RW 13)</option>
                    @foreach(['RT 01', 'RT 02', 'RT 03', 'RT 04'] as $rt)
                        <option value="{{ $rt }}" {{ $rtFilter === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Filter Jenis Kelamin --}}
            <div class="flex flex-col gap-1 min-w-[130px]">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                        class="rounded-lg border-gray-300 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]">
                    <option value="">Semua JK</option>
                    <option value="Laki-laki" {{ $filterJK === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $filterJK === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            {{-- Search --}}
            <div class="flex flex-col gap-1 flex-1">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Cari Pemilih</label>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Nama pemilih, NIK, atau No. KK..."
                       class="rounded-lg border-gray-300 text-sm focus:border-[#7367F0] focus:ring-[#7367F0]">
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#7367F0] text-white text-sm font-semibold hover:bg-[#5e50ee] transition-colors duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Cari
                </button>
                @if($search || $rtFilter || $filterJK || $tanggalHariH->toDateString() !== \Carbon\Carbon::today()->toDateString())
                <a href="{{ route('admin.dpt.index') }}"
                   class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 font-medium">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         TABEL DPT BERDASARKAN NIK
    ════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-slate-200/60 shadow-vuexy-sm overflow-hidden mb-6">
        {{-- Table Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
            <div>
                <h3 class="font-bold text-[#4B465C] text-base">Daftar Pemilih Tetap (Diurutkan Abjad Nama A–Z)</h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Menampilkan <span class="font-semibold text-[#7367F0]">{{ $dptList->firstItem() ?? 0 }}–{{ $dptList->lastItem() ?? 0 }}</span>
                    dari <span class="font-semibold">{{ number_format($totalDpt, 0, ',', '.') }}</span> pemilih
                    {{ $rtFilter ? '· ' . $rtFilter : '' }}
                </p>
            </div>
            <div class="text-xs text-slate-400 hidden md:block font-medium">
                Halaman {{ $dptList->currentPage() }} / {{ $dptList->lastPage() }}
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/60">
                    <tr>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider w-12">No.</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat, Tgl Lahir</th>
                        <th class="px-4 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Usia</th>
                        <th class="px-4 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">JK</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Kawin</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pekerjaan</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. KK</th>
                        @if($isRwScope && !$rtFilter)
                        <th class="px-4 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">RT</th>
                        @endif
                        <th class="px-4 py-3 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dptList as $index => $warga)
                    @php
                        $noUrut  = ($dptList->currentPage() - 1) * $dptList->perPage() + $index + 1;
                        $usia    = $warga->tanggal_lahir ? (int) \Carbon\Carbon::parse($warga->tanggal_lahir)->diffInYears($tanggalHariH) : '-';
                        $sudahKawin = in_array($warga->statusPerkawinan?->nama ?? '', ['Kawin', 'Cerai Hidup', 'Cerai Mati']);
                        $eligibleKarenaUsia  = is_numeric($usia) && $usia >= 17;
                        $eligibleKarenaKawin = $sudahKawin;
                        $alasanEligible = $eligibleKarenaUsia ? 'Usia' : 'Sudah Menikah';
                    @endphp
                    <tr class="hover:bg-[#7367F0]/5 transition-colors duration-150">
                        {{-- No. Urut --}}
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs font-bold text-slate-400 tabular-nums">{{ $noUrut }}</span>
                        </td>

                        {{-- NIK --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="font-mono text-xs text-[#4B465C] font-semibold tracking-wide">{{ $warga->nik }}</span>
                        </td>

                        {{-- Nama --}}
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#4B465C] text-sm leading-tight">{{ $warga->nama }}</p>
                        </td>

                        {{-- Tempat & Tanggal Lahir --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <p class="text-xs text-[#4B465C]">{{ $warga->tempat_lahir ?? '-' }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">
                                {{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->isoFormat('D MMM YYYY') : '-' }}
                            </p>
                        </td>

                        {{-- Usia --}}
                        <td class="px-4 py-3 text-center">
                            <span class="font-bold text-sm tabular-nums
                                {{ is_numeric($usia) && $usia < 17 ? 'text-[#FF9F43]' : 'text-[#4B465C]' }}">
                                {{ $usia }} thn
                            </span>
                            @if(is_numeric($usia) && $usia < 17 && $eligibleKarenaKawin)
                                <p class="text-[9px] text-[#28C76F] font-semibold">menikah</p>
                            @endif
                        </td>

                        {{-- JK --}}
                        <td class="px-4 py-3 text-center">
                            @if($warga->jenis_kelamin === 'Laki-laki')
                                <span class="inline-block w-6 h-6 leading-6 rounded-full bg-[#00CFDD]/10 text-[#00CFDD] font-bold text-[10px]">L</span>
                            @elseif($warga->jenis_kelamin === 'Perempuan')
                                <span class="inline-block w-6 h-6 leading-6 rounded-full bg-[#EA5455]/10 text-[#EA5455] font-bold text-[10px]">P</span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>

                        {{-- Status Kawin --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php $statusKawin = $warga->statusPerkawinan?->nama ?? '-'; @endphp
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold
                                {{ $sudahKawin ? 'bg-[#28C76F]/10 text-[#28C76F]' : 'bg-slate-100 text-slate-500' }}">
                                {{ $statusKawin }}
                            </span>
                        </td>

                        {{-- Pekerjaan --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="text-xs text-slate-600">{{ $warga->pekerjaan?->nama ?? '-' }}</span>
                        </td>

                        {{-- No. KK --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="font-mono text-xs text-slate-600">{{ $warga->kartuKeluarga?->no_kk ?? $warga->no_kk ?? '-' }}</span>
                        </td>

                        {{-- RT (hanya RW scope tanpa filter RT) --}}
                        @if($isRwScope && !$rtFilter)
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <span class="text-xs font-bold text-[#7367F0] px-2.5 py-0.5 rounded-full bg-[#7367F0]/10">
                                {{ $warga->kartuKeluarga?->rt ?? $warga->rt ?? '-' }}
                            </span>
                        </td>
                        @endif

                        {{-- Status Pemilih --}}
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-[#28C76F]/10 text-[#28C76F]">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                Memenuhi Syarat
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $isRwScope && !$rtFilter ? 11 : 10 }}" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-300">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada data pemilih yang memenuhi syarat</p>
                                <p class="text-xs text-slate-400">Periksa data warga atau ubah filter pencarian</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($dptList->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-xs text-slate-400">
                Menampilkan {{ $dptList->firstItem() }}–{{ $dptList->lastItem() }}
                dari {{ number_format($totalDpt, 0, ',', '.') }} pemilih
            </p>
            {{ $dptList->links() }}
        </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════════════════════════════
         CATATAN KAKI HUKUM
    ════════════════════════════════════════════════════════════════ --}}
    <div class="bg-slate-50 rounded-xl border border-slate-200/60 p-4 text-[10px] text-slate-400 leading-relaxed">
        <p class="font-bold text-slate-500 mb-1">Referensi Hukum & Ketentuan Pemilih DPT:</p>
        <ul class="list-disc list-inside space-y-0.5">
            <li>UU No. 7 Tahun 2017 tentang Pemilihan Umum – Pasal 198 (Syarat Pemilih), Pasal 200 (Larangan TNI/Polri)</li>
            <li>PKPU No. 7 Tahun 2022 tentang Penyusunan Daftar Pemilih dalam Penyelenggaraan Pemilihan Umum</li>
            <li>Hanya warga dengan <span class="font-semibold text-slate-600">Status Penduduk: Tetap</span> yang dimasukkan dalam DPT</li>
            <li>Pemilih yang belum berusia 17 tahun tetapi sudah/pernah menikah tetap memiliki hak pilih (Pasal 198 ayat 1)</li>
        </ul>
        <p class="mt-2">Data ini bersumber dari basis data kependudukan wilayah {{ $rtFilter ?? 'RW 13' }}. Dicetak pada {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB.</p>
    </div>
</x-app-layout>

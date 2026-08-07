<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-bold text-gray-800">Laporan Keuangan & Kas</h2>
                @if(in_array(auth()->user()->role_id, [3, 5]))
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Kas Wilayah: {{ $userRt ?? 'RT 01' }} / RW 13</span>
                @else
                    <span class="badge-vuexy-primary text-xs font-bold px-3 py-1">Kas RW 13 / {{ $rtFilter ?? 'Semua RT' }}</span>
                @endif
            </div>
            <p class="text-gray-600 mt-1">Riwayat transaksi dan rekap saldo kas bulanan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route(auth()->user()->role_id == 4 ? 'warga.laporan.index' : 'bendahara.laporan.index') }}" method="GET" class="flex items-center gap-2">
                @if(in_array(auth()->user()->role_id, [1, 2]))
                <!-- RT Filter dropdown for Bendahara RW & Superadmin -->
                <select name="rt_filter" class="rounded-lg border-slate-200 text-xs font-semibold text-[#7367F0] focus:border-[#7367F0] focus:ring-[#7367F0]/20">
                    <option value="">Kas RT (Semua RT)</option>
                    <option value="RT 01" {{ ($rtFilter ?? '') == 'RT 01' ? 'selected' : '' }}>Kas RT 01</option>
                    <option value="RT 02" {{ ($rtFilter ?? '') == 'RT 02' ? 'selected' : '' }}>Kas RT 02</option>
                    <option value="RT 03" {{ ($rtFilter ?? '') == 'RT 03' ? 'selected' : '' }}>Kas RT 03</option>
                    <option value="RT 04" {{ ($rtFilter ?? '') == 'RT 04' ? 'selected' : '' }}>Kas RT 04</option>
                </select>
                @endif

                <select name="bulan" class="rounded-lg border-gray-300 text-xs">
                    @for($i=1; $i<=12; $i++)
                        <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                        </option>
                    @endfor
                </select>
                <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2099" class="rounded-lg border-gray-300 text-xs w-20">
                <button type="submit" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-xs font-bold">
                    Filter
                </button>
            </form>
            <a href="{{ route(auth()->user()->role_id == 4 ? 'warga.laporan.export' : 'bendahara.laporan.export', ['bulan' => $bulan, 'tahun' => $tahun, 'rt_filter' => $rtFilter ?? '']) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition flex items-center text-xs font-bold">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">Total Pemasukan</div>
            <div class="text-2xl font-bold text-emerald-600">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">Total Pengeluaran</div>
            <div class="text-2xl font-bold text-rose-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wider">Saldo Kas Akhir</div>
            <div class="text-2xl font-bold {{ $saldo >= 0 ? 'text-indigo-600' : 'text-rose-600' }}">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Transaction List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 font-semibold text-sm">
            Rincian Transaksi {{ date('F', mktime(0, 0, 0, $bulan, 10)) }} {{ $tahun }}
            @if($rtFilter) <span class="text-indigo-600">({{ $rtFilter }})</span> @endif
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">RT / RW</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemasukan</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($transaksi as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge-vuexy-primary text-[10px]">{{ $item->user->rt ?? $item->user->wargaDetail->rt ?? 'RT 01' }} / RW 13</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->keterangan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-emerald-600">
                        {{ $item->jenis == 'pemasukan' ? 'Rp ' . number_format($item->jumlah, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-rose-600">
                        {{ $item->jenis == 'pengeluaran' ? 'Rp ' . number_format($item->jumlah, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                @endforeach
                @if($transaksi->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada transaksi kas pada bulan ini di wilayah RT ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Keuangan</h2>
            <p class="text-gray-600">Riwayat transaksi dan rekap kas bulanan.</p>
        </div>
        <div class="flex gap-2">
            <form action="{{ route(auth()->user()->role_id == 4 ? 'warga.laporan.index' : 'bendahara.laporan.index') }}" method="GET" class="flex gap-2">
                <select name="bulan" class="rounded-lg border-gray-300 text-sm">
                    @for($i=1; $i<=12; $i++)
                        <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $i, 10)) }}
                        </option>
                    @endfor
                </select>
                <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2099" class="rounded-lg border-gray-300 text-sm w-24">
                <button type="submit" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    Filter
                </button>
            </form>
            <a href="{{ route(auth()->user()->role_id == 4 ? 'warga.laporan.export' : 'bendahara.laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500 mb-1">Total Pemasukan</div>
            <div class="text-2xl font-bold text-green-600">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500 mb-1">Total Pengeluaran</div>
            <div class="text-2xl font-bold text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-sm font-medium text-gray-500 mb-1">Saldo Akhir Bulan</div>
            <div class="text-2xl font-bold {{ $saldo >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Transaction List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 font-semibold">Rincian Transaksi {{ date('F', mktime(0, 0, 0, $bulan, 10)) }} {{ $tahun }}</div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pemasukan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($transaksi as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d M Y', strtotime($item->tanggal)) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->keterangan }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-green-600">
                        {{ $item->jenis == 'pemasukan' ? 'Rp ' . number_format($item->jumlah, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-red-600">
                        {{ $item->jenis == 'pengeluaran' ? 'Rp ' . number_format($item->jumlah, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                @endforeach
                @if($transaksi->isEmpty())
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada transaksi pada bulan ini.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</x-app-layout>

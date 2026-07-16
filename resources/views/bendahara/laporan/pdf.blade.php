<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan RT</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; padding: 0; }
        .summary { margin-bottom: 20px; }
        .summary table { width: 100%; }
        .summary td { padding: 5px; }
        .table-transaksi { width: 100%; border-collapse: collapse; }
        .table-transaksi th, .table-transaksi td { border: 1px solid #ddd; padding: 8px; }
        .table-transaksi th { background-color: #f4f4f4; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-green { color: #059669; }
        .text-red { color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KEUANGAN KAS RT</h2>
        <p>Periode: {{ $namaBulan }} {{ $tahun }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td width="30%"><strong>Total Pemasukan:</strong></td>
                <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Pengeluaran:</strong></td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Saldo Akhir Bulan:</strong></td>
                <td><strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <table class="table-transaksi">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Tanggal</th>
                <th width="40%">Keterangan</th>
                <th width="20%" class="text-right">Pemasukan</th>
                <th width="20%" class="text-right">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                <td>{{ $item->keterangan }}</td>
                <td class="text-right {{ $item->jenis == 'pemasukan' ? 'text-green' : '' }}">
                    {{ $item->jenis == 'pemasukan' ? number_format($item->jumlah, 0, ',', '.') : '-' }}
                </td>
                <td class="text-right {{ $item->jenis == 'pengeluaran' ? 'text-red' : '' }}">
                    {{ $item->jenis == 'pengeluaran' ? number_format($item->jumlah, 0, ',', '.') : '-' }}
                </td>
            </tr>
            @endforeach
            @if($transaksi->isEmpty())
            <tr>
                <td colspan="5" class="text-center">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endif
        </tbody>
    </table>
</body>
</html>

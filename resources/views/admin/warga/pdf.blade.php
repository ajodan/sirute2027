<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Warga RT</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0 0; color: #666; }
        .stats-container { margin-bottom: 20px; width: 100%; border-collapse: collapse; }
        .stats-card { background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; text-align: center; width: 25%; }
        .stats-card .val { font-size: 16px; font-weight: bold; color: #4f46e5; }
        .stats-card .lbl { font-size: 10px; color: #64748b; margin-top: 4px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        .table th { background-color: #f1f5f9; font-weight: bold; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 10px; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
        .badge-aktif { background-color: #dcfce7; color: #166534; }
        .badge-pindah { background-color: #fef9c3; color: #854d0e; }
        .badge-menunggak { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA WARGA & DEMOGRAFI RT</h2>
        <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
    </div>

    <table class="stats-container">
        <tr>
            <td class="stats-card">
                <div class="val">{{ $totalWarga }}</div>
                <div class="lbl">TOTAL WARGA</div>
            </td>
            <td class="stats-card">
                <div class="val" style="color: #166534;">{{ $aktif }}</div>
                <div class="lbl">WARGA AKTIF</div>
            </td>
            <td class="stats-card">
                <div class="val" style="color: #854d0e;">{{ $pindah }}</div>
                <div class="lbl">PINDAH</div>
            </td>
            <td class="stats-card">
                <div class="val" style="color: #991b1b;">{{ $menunggak }}</div>
                <div class="lbl">MENUNGGAK</div>
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 25%">Nama Lengkap</th>
                <th style="width: 20%">No KK</th>
                <th style="width: 15%">Blok</th>
                <th style="width: 20%">No HP</th>
                <th style="width: 15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warga as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->fullname }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ $item->email }}</span>
                </td>
                <td>{{ $item->wargaDetail->no_kk ?? '-' }}</td>
                <td>{{ $item->wargaDetail->blok_rumah ?? '-' }}</td>
                <td>{{ $item->no_hp ?? '-' }}</td>
                <td>
                    @php $sw = $item->wargaDetail->status_warga ?? 'aktif'; @endphp
                    <span class="badge badge-{{ $sw }}">{{ $sw }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

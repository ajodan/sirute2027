<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Warga RT</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #333; padding-bottom: 8px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 4px 0 0 0; color: #666; }
        .stats-container { margin-bottom: 15px; width: 100%; border-collapse: collapse; }
        .stats-card { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: center; width: 25%; }
        .stats-card .val { font-size: 14px; font-weight: bold; color: #4f46e5; }
        .stats-card .lbl { font-size: 9px; color: #64748b; margin-top: 2px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 5px; text-align: left; font-size: 9px; }
        .table th { background-color: #f1f5f9; font-weight: bold; }
        .badge { display: inline-block; padding: 2px 4px; font-size: 8px; font-weight: bold; border-radius: 3px; text-transform: uppercase; }
        .badge-aktif { background-color: #dcfce7; color: #166534; }
        .badge-pindah { background-color: #fef9c3; color: #854d0e; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA WARGA & DEMOGRAFI KEPENDUDUKAN</h2>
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
                <th style="width: 4%">No</th>
                <th style="width: 20%">Nama & NIK</th>
                <th style="width: 15%">RT / Blok</th>
                <th style="width: 16%">No KK & Hubungan</th>
                <th style="width: 15%">TTL & Gender</th>
                <th style="width: 18%">Demografi (Pekerjaan/Agama)</th>
                <th style="width: 12%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warga as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->fullname }}</strong><br>
                    <span style="font-size: 8px; color: #555;">NIK: {{ $item->wargaDetail?->nik ?? '-' }}</span>
                </td>
                <td>
                    {{ $item->user->rt ?? $item->wargaDetail?->rt ?? 'RT 01' }} / RW 13<br>
                    No. Rumah {{ $item->wargaDetail?->kartuKeluarga?->no_rumah ?? '-' }}
                </td>
                <td>
                    {{ $item->wargaDetail?->no_kk ?? '-' }}<br>
                    <span style="font-weight: bold; color: #4f46e5;">{{ $item->wargaDetail?->hubunganKeluarga?->nama ?? '-' }}</span>
                </td>
                <td>
                    {{ $item->wargaDetail?->tempat_lahir ?? '-' }}, {{ ($item->wargaDetail?->tanggal_lahir) ? date('d/m/Y', strtotime($item->wargaDetail->tanggal_lahir)) : '-' }}<br>
                    <span>{{ $item->wargaDetail?->jenis_kelamin ?? '-' }}</span>
                </td>
                <td>
                    <strong>{{ $item->wargaDetail?->pekerjaan?->nama ?? '-' }}</strong><br>
                    <span style="color: #666;">Edu: {{ $item->wargaDetail?->pendidikan?->nama ?? '-' }}</span><br>
                    <span style="color: #888; font-size: 8px;">{{ $item->wargaDetail?->agama?->nama ?? '-' }} | {{ $item->wargaDetail?->statusPerkawinan?->nama ?? '-' }}</span>
                </td>
                <td>
                    @php $sw = $item->wargaDetail?->status_warga ?? 'aktif'; @endphp
                    <span class="badge badge-{{ $sw }}">{{ $sw }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

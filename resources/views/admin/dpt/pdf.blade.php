<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>DPT {{ $rtLabel }} / RW 13</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8pt;
            color: #1a1a2e;
            background: #fff;
        }

        /* ── KODE COVER / HEADER ─────────────────── */
        .kop-surat {
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .kop-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-sub {
            text-align: center;
            font-size: 9pt;
            margin-top: 3px;
        }
        .kop-info {
            text-align: center;
            font-size: 7.5pt;
            color: #555;
            margin-top: 4px;
        }

        /* ── FORM METADATA ──────────────────────── */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 7.5pt;
        }
        .meta-table td { padding: 2px 5px; }
        .meta-table .label { font-weight: bold; width: 160px; color: #333; }

        /* ── STATISTIK BOX ──────────────────────── */
        .stats-row {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px;
            margin-bottom: 10px;
        }
        .stat-box {
            display: table-cell;
            width: 33%;
            border: 1px solid #c8c8e8;
            border-radius: 4px;
            padding: 6px 10px;
            text-align: center;
            background: #f8f8ff;
        }
        .stat-label { font-size: 7pt; color: #666; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 16pt; font-weight: bold; color: #2c2c7c; margin-top: 2px; }

        /* ── TABEL DPT ──────────────────────────── */
        .dpt-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
        }
        .dpt-table thead th {
            background: #1a1a2e;
            color: #fff;
            padding: 5px 4px;
            text-align: center;
            font-size: 7pt;
            font-weight: bold;
            border: 1px solid #0d0d1a;
        }
        .dpt-table tbody td {
            padding: 4px 4px;
            border: 1px solid #d9d9e8;
            vertical-align: middle;
        }
        .dpt-table tbody tr:nth-child(even) { background: #f5f5fc; }
        .dpt-table tbody tr:nth-child(odd)  { background: #ffffff; }

        .center { text-align: center; }
        .mono   { font-family: 'Courier New', monospace; letter-spacing: 0.5px; }
        .small  { font-size: 6.5pt; color: #555; }

        /* ── FOOTER ─────────────────────────────── */
        .footer {
            margin-top: 16px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            font-size: 7pt;
            color: #666;
        }
        .ttd-table {
            width: 100%;
            margin-top: 20px;
        }
        .ttd-table td {
            width: 33%;
            text-align: center;
            vertical-align: top;
            padding: 0 10px;
            font-size: 7.5pt;
        }
        .ttd-box {
            height: 60px;
            border-bottom: 1px solid #1a1a2e;
            margin-bottom: 4px;
        }
        .ttd-label { font-weight: bold; font-size: 7pt; }
        .ttd-name  { font-size: 7pt; color: #555; margin-top: 2px; }

        /* ── PAGE BREAK ─────────────────────────── */
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    {{-- ═══ KOP SURAT ═══════════════════════════════════════════════════ --}}
    <div class="kop-surat">
        <div class="kop-title">Daftar Pemilih Tetap (DPT)</div>
        <div class="kop-sub">{{ $rtLabel }} / RW 13 — Kelurahan/Desa, Kecamatan, Kota</div>
        <div class="kop-info">
            Berdasarkan UU No. 7 Tahun 2017 tentang Pemilihan Umum, Pasal 198–200
            · PKPU No. 7 Tahun 2022 tentang Penyusunan Daftar Pemilih
        </div>
    </div>

    {{-- ═══ METADATA ════════════════════════════════════════════════════ --}}
    <table class="meta-table">
        <tr>
            <td class="label">Wilayah</td>
            <td>: {{ $rtLabel }} / RW 13</td>
            <td class="label">Referensi Hari-H</td>
            <td>: {{ $tanggalHariH->isoFormat('D MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td class="label">Dasar Hukum</td>
            <td>: UU No. 7 Tahun 2017 Pasal 198–200</td>
            <td class="label">Tanggal Cetak</td>
            <td>: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Syarat Pemilih</td>
            <td colspan="3">
                : WNI usia ≥ 17 thn atau sudah menikah; bukan TNI/Polri aktif; domisili tetap; memiliki NIK; status warga aktif
            </td>
        </tr>
    </table>

    {{-- ═══ STATISTIK ═══════════════════════════════════════════════════ --}}
    <table style="width:100%; margin-bottom:12px; border-collapse:collapse;">
        <tr>
            <td style="width:33%; padding:0 4px 0 0;">
                <div style="border:1.5px solid #7367F0; border-radius:5px; padding:6px 10px; text-align:center; background:#f8f7ff;">
                    <div style="font-size:7pt; color:#7367F0; font-weight:bold; text-transform:uppercase;">TOTAL DPT</div>
                    <div style="font-size:18pt; font-weight:bold; color:#4B465C;">{{ number_format($totalDpt, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width:33%; padding:0 2px;">
                <div style="border:1.5px solid #00CFDD; border-radius:5px; padding:6px 10px; text-align:center; background:#f0feff;">
                    <div style="font-size:7pt; color:#00CFDD; font-weight:bold; text-transform:uppercase;">Laki-laki</div>
                    <div style="font-size:18pt; font-weight:bold; color:#4B465C;">{{ number_format($totalLaki, 0, ',', '.') }}</div>
                    <div style="font-size:6.5pt; color:#666;">{{ $totalDpt > 0 ? round(($totalLaki/$totalDpt)*100) : 0 }}%</div>
                </div>
            </td>
            <td style="width:33%; padding:0 0 0 4px;">
                <div style="border:1.5px solid #EA5455; border-radius:5px; padding:6px 10px; text-align:center; background:#fff8f8;">
                    <div style="font-size:7pt; color:#EA5455; font-weight:bold; text-transform:uppercase;">Perempuan</div>
                    <div style="font-size:18pt; font-weight:bold; color:#4B465C;">{{ number_format($totalPerempuan, 0, ',', '.') }}</div>
                    <div style="font-size:6.5pt; color:#666;">{{ $totalDpt > 0 ? round(($totalPerempuan/$totalDpt)*100) : 0 }}%</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ═══ TABEL DPT ════════════════════════════════════════════════════ --}}
    <table class="dpt-table">
        <thead>
            <tr>
                <th style="width:28px;">No.</th>
                <th style="width:120px;">NIK</th>
                <th style="width:130px;">No. KK</th>
                <th>Nama Lengkap</th>
                <th style="width:90px;">Tempat Lahir</th>
                <th style="width:70px;">Tanggal Lahir</th>
                <th style="width:28px;">Usia</th>
                <th style="width:28px;">JK</th>
                <th style="width:72px;">Status Kawin</th>
                <th style="width:80px;">Pekerjaan</th>
                <th style="width:40px;">RT/RW</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dptList as $index => $warga)
            @php
                $usia = $warga->tanggal_lahir
                    ? (int) \Carbon\Carbon::parse($warga->tanggal_lahir)->diffInYears($tanggalHariH)
                    : '-';
                $jk   = $warga->jenis_kelamin === 'Laki-laki' ? 'L' : ($warga->jenis_kelamin === 'Perempuan' ? 'P' : '-');
            @endphp
            <tr>
                <td class="center" style="font-weight:bold; color:#666;">{{ $index + 1 }}</td>
                <td class="mono center">{{ $warga->nik ?? '-' }}</td>
                <td class="mono small center">{{ $warga->kartuKeluarga?->no_kk ?? $warga->no_kk ?? '-' }}</td>
                <td style="font-weight:600;">{{ $warga->nama ?? '-' }}</td>
                <td>{{ $warga->tempat_lahir ?? '-' }}</td>
                <td class="center">
                    {{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d/m/Y') : '-' }}
                </td>
                <td class="center" style="font-weight:bold;">{{ $usia }}</td>
                <td class="center" style="font-weight:bold; color:{{ $jk === 'L' ? '#0077aa' : '#cc3344' }};">{{ $jk }}</td>
                <td class="center">{{ $warga->statusPerkawinan?->nama ?? '-' }}</td>
                <td>{{ $warga->pekerjaan?->nama ?? '-' }}</td>
                <td class="center" style="font-weight:bold; color:#7367F0;">{{ $warga->kartuKeluarga?->rt ?? $warga->rt ?? '-' }}/{{ $warga->kartuKeluarga?->rw ?? $warga->rw ?? 'RW 13' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="center" style="padding: 20px; color:#999;">
                    Tidak ada data pemilih yang memenuhi syarat.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ═══ FOOTER & TANDA TANGAN ══════════════════════════════════════ --}}
    <div class="footer">
        <p>Catatan: DPT ini dibuat berdasarkan data kependudukan yang tercatat dalam sistem.
        Keaslian dan kebenaran data menjadi tanggung jawab pihak RT/RW yang berwenang.</p>
    </div>

    <table class="ttd-table">
        <tr>
            <td>
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-name">Ketua RW 13</div>
                <div class="ttd-box"></div>
                <div class="ttd-label">( _________________________ )</div>
            </td>
            <td>
                <div class="ttd-label">Diperiksa oleh,</div>
                <div class="ttd-name">Ketua {{ $rtLabel }}</div>
                <div class="ttd-box"></div>
                <div class="ttd-label">( _________________________ )</div>
            </td>
            <td>
                <div class="ttd-label" style="text-align:right; margin-bottom:4px;">
                    ............, {{ now()->isoFormat('D MMMM YYYY') }}
                </div>
                <div class="ttd-label">Dibuat oleh,</div>
                <div class="ttd-name">Sekretaris {{ $rtLabel }}</div>
                <div class="ttd-box"></div>
                <div class="ttd-label">( _________________________ )</div>
            </td>
        </tr>
    </table>

</body>
</html>

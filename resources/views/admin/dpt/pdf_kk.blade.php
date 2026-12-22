<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>DPT Per KK - {{ $rtLabel }} / RW 13</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8pt;
            color: #1a1a2e;
            background: #fff;
            padding: 15px;
        }

        /* ── KOP SURAT ─────────────────── */
        .kop-surat {
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 8px;
            margin-bottom: 10px;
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
            margin-top: 2px;
        }
        .kop-info {
            text-align: center;
            font-size: 7.5pt;
            color: #555;
            margin-top: 3px;
        }

        /* ── FORM METADATA ──────────────────────── */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 7.5pt;
        }
        .meta-table td { padding: 2px 4px; }
        .meta-table .label { font-weight: bold; width: 140px; color: #333; }

        /* ── KK SECTION HEADER ──────────────────── */
        .kk-box {
            margin-bottom: 12px;
            page-break-inside: avoid;
        }
        .kk-header {
            background: #f0effc;
            border: 1px solid #7367F0;
            border-left: 4px solid #7367F0;
            padding: 6px 10px;
            margin-bottom: 4px;
        }
        .kk-title {
            font-size: 9pt;
            font-weight: bold;
            color: #4B465C;
        }
        .kk-sub {
            font-size: 7.5pt;
            color: #555;
            margin-top: 2px;
        }

        /* ── TABEL DPT ──────────────────────────── */
        .dpt-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
            margin-bottom: 6px;
        }
        .dpt-table thead th {
            background: #1a1a2e;
            color: #fff;
            padding: 4px 4px;
            text-align: center;
            font-size: 7pt;
            font-weight: bold;
            border: 1px solid #0d0d1a;
        }
        .dpt-table tbody td {
            padding: 3.5px 4px;
            border: 1px solid #d9d9e8;
            vertical-align: middle;
        }
        .dpt-table tbody tr:nth-child(even) { background: #f8f8fd; }
        .dpt-table tbody tr:nth-child(odd)  { background: #ffffff; }

        .center { text-align: center; }
        .mono   { font-family: 'Courier New', monospace; letter-spacing: 0.5px; }

        /* ── SIGNATURE ────────────────────────────── */
        .ttd-table {
            width: 100%;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .ttd-table td {
            width: 33%;
            text-align: center;
            vertical-align: top;
            padding: 0 10px;
            font-size: 7.5pt;
        }
        .ttd-box {
            height: 50px;
            border-bottom: 1px solid #1a1a2e;
            margin-bottom: 4px;
        }
        .ttd-label { font-weight: bold; font-size: 7pt; }
        .ttd-name  { font-size: 7pt; color: #555; margin-top: 2px; }
    </style>
</head>
<body>

    {{-- ═══ KOP SURAT ═══════════════════════════════════════════════════ --}}
    <div class="kop-surat">
        <div class="kop-title">Daftar Pemilih Tetap (DPT) — Per Kartu Keluarga</div>
        <div class="kop-sub">{{ $rtLabel }} / RW 13 — Kelurahan/Desa, Kecamatan, Kota</div>
        <div class="kop-info">
            Berdasarkan UU No. 7 Tahun 2017 tentang Pemilihan Umum, Pasal 198–200
            · PKPU No. 7 Tahun 2022 tentang Penyusunan Daftar Pemilih · Status Penduduk: Tetap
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
            <td class="label">Kriteria Pemilih</td>
            <td>: Status Penduduk Tetap, Usia ≥ 17 thn / Pernah Nikah, Bukan TNI/Polri</td>
            <td class="label">Tanggal Cetak</td>
            <td>: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB</td>
        </tr>
    </table>

    {{-- ═══ STATISTIK SUMMARY ═══════════════════════════════════════════ --}}
    <table style="width:100%; margin-bottom:10px; border-collapse:collapse;">
        <tr>
            <td style="width:25%; padding:0 3px 0 0;">
                <div style="border:1.5px solid #7367F0; border-radius:4px; padding:4px 8px; text-align:center; background:#f8f7ff;">
                    <div style="font-size:6.5pt; color:#7367F0; font-weight:bold;">TOTAL KK</div>
                    <div style="font-size:14pt; font-weight:bold; color:#4B465C;">{{ number_format($totalKk, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width:25%; padding:0 3px;">
                <div style="border:1.5px solid #28C76F; border-radius:4px; padding:4px 8px; text-align:center; background:#f0fdf4;">
                    <div style="font-size:6.5pt; color:#28C76F; font-weight:bold;">TOTAL DPT</div>
                    <div style="font-size:14pt; font-weight:bold; color:#4B465C;">{{ number_format($totalDpt, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width:25%; padding:0 3px;">
                <div style="border:1.5px solid #00CFDD; border-radius:4px; padding:4px 8px; text-align:center; background:#f0feff;">
                    <div style="font-size:6.5pt; color:#00CFDD; font-weight:bold;">LAKI-LAKI</div>
                    <div style="font-size:14pt; font-weight:bold; color:#4B465C;">{{ number_format($totalLaki, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width:25%; padding:0 0 0 3px;">
                <div style="border:1.5px solid #EA5455; border-radius:4px; padding:4px 8px; text-align:center; background:#fff8f8;">
                    <div style="font-size:6.5pt; color:#EA5455; font-weight:bold;">PEREMPUAN</div>
                    <div style="font-size:14pt; font-weight:bold; color:#4B465C;">{{ number_format($totalPerempuan, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ═══ LIST PER KARTU KELUARGA ═════════════════════════════════════ --}}
    @php $noKkCounter = 1; @endphp
    @foreach($dptGrouped as $noKk => $members)
        @php
            $kepalaKeluarga = $members->firstWhere('hubunganKeluarga.nama', 'Kepala Keluarga') ?? $members->first();
            $kkData = $members->first()?->kartuKeluarga;
            $namaKepala = $kkData?->kepalaKeluargaUser?->fullname ?? $kepalaKeluarga?->nama ?? '-';
            $rtWarga = $kkData?->rt ?? $members->first()?->rt ?? $kepalaKeluarga?->user?->rt ?? 'RT 01';
            $alamatWarga = $kkData?->alamat ?? $kepalaKeluarga?->user?->alamat ?? '-';
        @endphp

        <div class="kk-box">
            <div class="kk-header">
                <div class="kk-title">
                    {{ $noKkCounter++ }}. No. KK: <span class="mono">{{ $noKk }}</span> @if($kkData?->no_rumah)(No. Rumah {{ $kkData->no_rumah }})@endif — {{ $rtWarga }} / RW 13
                </div>
                <div class="kk-sub">
                    Kepala Keluarga: <strong>{{ $namaKepala }}</strong> · Alamat: {{ $alamatWarga }} @if($kkData?->no_rumah) (No. {{ $kkData->no_rumah }}) @endif · Total Pemilih: <strong>{{ $members->count() }} orang</strong> ({{ $members->where('jenis_kelamin', 'Laki-laki')->count() }} L, {{ $members->where('jenis_kelamin', 'Perempuan')->count() }} P)
                </div>
            </div>

            <table class="dpt-table">
                <thead>
                    <tr>
                        <th style="width:24px;">No.</th>
                        <th style="width:115px;">NIK</th>
                        <th>Nama Lengkap</th>
                        <th style="width:90px;">Hub. Keluarga</th>
                        <th style="width:100px;">Tempat, Tgl Lahir</th>
                        <th style="width:28px;">Usia</th>
                        <th style="width:24px;">JK</th>
                        <th style="width:70px;">Status Kawin</th>
                        <th style="width:80px;">Pekerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $mIdx => $warga)
                        @php
                            $usia = $warga->tanggal_lahir
                                ? (int) \Carbon\Carbon::parse($warga->tanggal_lahir)->diffInYears($tanggalHariH)
                                : '-';
                            $jk = $warga->jenis_kelamin === 'Laki-laki' ? 'L' : ($warga->jenis_kelamin === 'Perempuan' ? 'P' : '-');
                        @endphp
                        <tr>
                            <td class="center" style="font-weight:bold; color:#555;">{{ $mIdx + 1 }}</td>
                            <td class="mono center">{{ $warga->nik ?? '-' }}</td>
                            <td style="font-weight:600;">{{ $warga->nama ?? '-' }}</td>
                            <td class="center">{{ $warga->hubunganKeluarga?->nama ?? '-' }}</td>
                            <td>
                                {{ $warga->tempat_lahir ?? '-' }},
                                {{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="center font-bold">{{ $usia }}</td>
                            <td class="center font-bold">{{ $jk }}</td>
                            <td>{{ $warga->statusPerkawinan?->nama ?? '-' }}</td>
                            <td>{{ $warga->pekerjaan?->nama ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    {{-- ═══ TANDA TANGAN ═════════════════════════════════════════════════ --}}
    <table class="ttd-table">
        <tr>
            <td>
                <div class="ttd-label">Mengetahui,<br>Ketua Panitia Pemilihan</div>
                <div class="ttd-box"></div>
                <div class="ttd-name">( ......................................... )</div>
            </td>
            <td>
                <div class="ttd-label">Menyetujui,<br>Ketua RW 13</div>
                <div class="ttd-box"></div>
                <div class="ttd-name">( ......................................... )</div>
            </td>
            <td>
                <div class="ttd-label">Dibuat Oleh,<br>Petugas Pemutakhiran Data</div>
                <div class="ttd-box"></div>
                <div class="ttd-name">( ......................................... )</div>
            </td>
        </tr>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>KARTU KELUARGA - {{ $no_kk }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #111; margin: 10px; }
        .header-title { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 5px; }
        .header-title h2 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; }
        .header-title h3 { margin: 3px 0 0 0; font-size: 14px; font-weight: normal; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table td { padding: 3px; font-size: 9px; vertical-align: top; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #000; padding: 4px; text-align: left; font-size: 8px; }
        .table th { background-color: #e2e8f0; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header-title">
        <h2>KARTU KELUARGA</h2>
        <h3>No. {{ $no_kk }}</h3>
    </div>

    <table class="info-table">
        <tr>
            <td style="width: 18%">Nama Kepala Keluarga</td>
            <td style="width: 2%">:</td>
            <td style="width: 30%"><strong>{{ $kepalaKeluarga->user->fullname ?? '-' }}</strong></td>
            <td style="width: 18%">RT / RW</td>
            <td style="width: 2%">:</td>
            <td style="width: 30%">{{ $kepalaKeluarga->rt ?? 'RT 01' }} / RW 13</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $kepalaKeluarga->user->alamat ?? '-' }} (Blok {{ $kepalaKeluarga->blok_rumah ?? '-' }})</td>
            <td>Kelurahan / Desa</td>
            <td>:</td>
            <td>Kelurahan Bersih</td>
        </tr>
        <tr>
            <td>Kecamatan</td>
            <td>:</td>
            <td>Kecamatan Sejahtera</td>
            <td>Kabupaten / Kota</td>
            <td>:</td>
            <td>Kota Idaman</td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 3%">No</th>
                <th style="width: 22%">Nama Lengkap</th>
                <th style="width: 16%">NIK</th>
                <th style="width: 12%">Jenis Kelamin</th>
                <th style="width: 15%">Tempat / Tgl Lahir</th>
                <th style="width: 10%">Agama</th>
                <th style="width: 12%">Pekerjaan</th>
                <th style="width: 10%">Status Kawin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $m)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $m->user->fullname ?? '-' }}</strong></td>
                <td class="text-center">{{ $m->nik ?? '-' }}</td>
                <td class="text-center">{{ $m->jenis_kelamin ?? '-' }}</td>
                <td>{{ $m->tempat_lahir ?? '-' }}, {{ $m->tanggal_lahir ? date('d/m/Y', strtotime($m->tanggal_lahir)) : '-' }}</td>
                <td class="text-center">{{ $m->agama->nama ?? '-' }}</td>
                <td>{{ $m->pekerjaan->nama ?? '-' }}</td>
                <td class="text-center">{{ $m->statusPerkawinan->nama ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="table" style="margin-top: 15px;">
        <thead>
            <tr>
                <th style="width: 3%">No</th>
                <th style="width: 20%">Status Perkawinan</th>
                <th style="width: 25%">Status Hubungan Keluarga</th>
                <th style="width: 20%">Kewarganegaraan</th>
                <th style="width: 32%">Status Penduduk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $m)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $m->statusPerkawinan->nama ?? '-' }}</td>
                <td><strong>{{ $m->hubunganKeluarga->nama ?? '-' }}</strong></td>
                <td class="text-center">WNI</td>
                <td>{{ $m->statusPenduduk->nama ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 40px; text-align: center;">
        <tr>
            <td style="width: 50%;">
                Dikeluarkan Tanggal: {{ date('d F Y') }}<br>
                Kepala Keluarga<br><br><br><br>
                <strong><u>{{ $kepalaKeluarga->user->fullname ?? '-' }}</u></strong>
            </td>
            <td style="width: 50%;">
                Mengetahui,<br>
                Ketua RT / RW 13<br><br><br><br>
                <strong><u>Pengurus {{ $kepalaKeluarga->rt ?? 'RT 01' }}</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Surat Keterangan RT</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 14px; line-height: 1.6; color: #000; margin: 40px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h3 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop-surat p { margin: 5px 0 0 0; font-size: 12px; font-style: italic; }
        .judul-surat { text-align: center; margin-bottom: 30px; }
        .judul-surat h4 { margin: 0; font-size: 16px; text-decoration: underline; text-transform: uppercase; }
        .judul-surat p { margin: 5px 0 0 0; font-size: 13px; }
        .content { margin-bottom: 35px; text-align: justify; }
        .citizen-details { margin: 20px auto; width: 90%; }
        .citizen-details td { padding: 4px 10px; }
        .citizen-details td.label { width: 35%; }
        .citizen-details td.colon { width: 5%; }
        .signature { float: right; width: 45%; text-align: center; margin-top: 40px; }
        .signature .date { margin-bottom: 60px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>RUKUN TETANGGA {{ $namaRt }}</h2>
        <h3>KECAMATAN SEJAHTERA KOTA INDAH</h3>
        <p>Sekretariat: Balai Warga RT, Kota Indah Telp: 0812-3456-7890</p>
    </div>

    <div class="judul-surat">
        @if($surat->jenis_surat == 'domisili')
            <h4>SURAT KETERANGAN DOMISILI</h4>
        @else
            <h4>SURAT PENGANTAR RT</h4>
        @endif
        <p>Nomor: {{ $surat->nomor_surat ?? '... / RT-05 / ...' }}</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini Ketua RT {{ $namaRt }} Kecamatan Sejahtera Kota Indah, menerangkan bahwa:</p>
        
        <table class="citizen-details">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="colon">:</td>
                <td><strong>{{ $user->fullname }}</strong></td>
            </tr>
            <tr>
                <td class="label">Nomor KK</td>
                <td class="colon">:</td>
                <td>{{ $user->wargaDetail->no_kk ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Blok Rumah</td>
                <td class="colon">:</td>
                <td>{{ $user->wargaDetail->blok_rumah ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">No. Telepon</td>
                <td class="colon">:</td>
                <td>{{ $user->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat Asal</td>
                <td class="colon">:</td>
                <td>{{ $user->alamat ?? '-' }}</td>
            </tr>
        </table>

        @if($surat->jenis_surat == 'domisili')
            <p>Adalah benar merupakan warga yang berdomisili sah di lingkungan RT {{ $namaRt }} Kecamatan Sejahtera Kota Indah.</p>
        @else
            <p>Adalah benar merupakan warga yang tinggal di lingkungan RT {{ $namaRt }} Kecamatan Sejahtera Kota Indah.</p>
        @endif

        <p>Surat keterangan ini diberikan kepada yang bersangkutan untuk dipergunakan sebagai: <strong>{{ $surat->keperluan }}</strong>.</p>
        <p>Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <div class="date">Kota Indah, {{ date('d F Y', strtotime($surat->updated_at)) }}</div>
        <div><strong>Ketua RT {{ $namaRt }}</strong></div>
        <div style="height: 70px;"></div>
        <div>(....................................................)</div>
    </div>
</body>
</html>

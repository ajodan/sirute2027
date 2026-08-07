<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agama;
use App\Models\StatusPerkawinan;
use App\Models\HubunganKeluarga;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\StatusPenduduk;
use App\Models\JenisDokumen;

class MasterDataController extends Controller
{
    public function index()
    {
        $agamas = Agama::all();
        $statusPerkawinans = StatusPerkawinan::all();
        $hubunganKeluargas = HubunganKeluarga::all();
        $pekerjaans = Pekerjaan::all();
        $pendidikans = Pendidikan::all();
        $statusPenduduks = StatusPenduduk::all();
        $jenisDokumens = JenisDokumen::all();

        return view('admin.master.index', compact(
            'agamas',
            'statusPerkawinans',
            'hubunganKeluargas',
            'pekerjaans',
            'pendidikans',
            'statusPenduduks',
            'jenisDokumens'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:agama,status_perkawinan,hubungan_keluarga,pekerjaan,pendidikan,status_penduduk,jenis_dokumen',
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $type = $request->type;
        $nama = $request->nama;
        $keterangan = $request->keterangan;

        switch ($type) {
            case 'agama':
                Agama::create(['nama' => $nama]);
                break;
            case 'status_perkawinan':
                StatusPerkawinan::create(['nama' => $nama]);
                break;
            case 'hubungan_keluarga':
                HubunganKeluarga::create(['nama' => $nama]);
                break;
            case 'pekerjaan':
                Pekerjaan::create(['nama' => $nama]);
                break;
            case 'pendidikan':
                Pendidikan::create(['nama' => $nama]);
                break;
            case 'status_penduduk':
                StatusPenduduk::create(['nama' => $nama]);
                break;
            case 'jenis_dokumen':
                JenisDokumen::create(['nama' => $nama, 'keterangan' => $keterangan]);
                break;
        }

        return back()->with('success', 'Data Master berhasil ditambahkan.');
    }

    public function destroy(Request $request, $type, $id)
    {
        switch ($type) {
            case 'agama':
                Agama::destroy($id);
                break;
            case 'status_perkawinan':
                StatusPerkawinan::destroy($id);
                break;
            case 'hubungan_keluarga':
                HubunganKeluarga::destroy($id);
                break;
            case 'pekerjaan':
                Pekerjaan::destroy($id);
                break;
            case 'pendidikan':
                Pendidikan::destroy($id);
                break;
            case 'status_penduduk':
                StatusPenduduk::destroy($id);
                break;
            case 'jenis_dokumen':
                JenisDokumen::destroy($id);
                break;
        }

        return back()->with('success', 'Data Master berhasil dihapus.');
    }
}

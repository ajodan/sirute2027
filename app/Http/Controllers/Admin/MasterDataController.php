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
use App\Models\Banner;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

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
        $banners = Schema::hasTable('banners')
            ? Banner::orderBy('urutan')->latest('id')->get()
            : collect();

        return view('admin.master.index', compact(
            'agamas',
            'statusPerkawinans',
            'hubunganKeluargas',
            'pekerjaans',
            'pendidikans',
            'statusPenduduks',
            'jenisDokumens',
            'banners'
        ));
    }

    private function resolveModel(string $type): string
    {
        return match ($type) {
            'agama' => Agama::class,
            'status_perkawinan' => StatusPerkawinan::class,
            'hubungan_keluarga' => HubunganKeluarga::class,
            'pekerjaan' => Pekerjaan::class,
            'pendidikan' => Pendidikan::class,
            'status_penduduk' => StatusPenduduk::class,
            'jenis_dokumen' => JenisDokumen::class,
            default => abort(404, 'Tipe data master tidak ditemukan.'),
        };
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:agama,status_perkawinan,hubungan_keluarga,pekerjaan,pendidikan,status_penduduk,jenis_dokumen',
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $modelClass = $this->resolveModel($request->type);
        $data = ['nama' => $request->nama];

        if ($request->type === 'jenis_dokumen') {
            $data['keterangan'] = $request->keterangan;
        }

        $modelClass::create($data);

        return back()->with('success', 'Data Master berhasil ditambahkan.');
    }

    public function update(Request $request, string $type, $id)
    {
        $modelClass = $this->resolveModel($type);

        $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $item = $modelClass::findOrFail($id);
        $data = ['nama' => $request->nama];

        if ($type === 'jenis_dokumen') {
            $data['keterangan'] = $request->keterangan;
        }

        $item->update($data);

        return back()->with('success', 'Data Master berhasil diperbarui.');
    }

    public function destroy(Request $request, $type, $id)
    {
        $modelClass = $this->resolveModel($type);
        $modelClass::destroy($id);

        return back()->with('success', 'Data Master berhasil dihapus.');
    }

    public function storeBanner(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $gambarPath = $request->file('gambar')->store('banners', 'public');

        Banner::create([
            'judul' => $validated['judul'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'link' => $validated['link'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'gambar' => $gambarPath,
        ]);

        return back()->with('success', 'Banner berhasil ditambahkan.');
    }

    public function updateBanner(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'judul' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $gambarPath = $banner->gambar;
        if ($request->hasFile('gambar')) {
            if ($banner->gambar && Storage::disk('public')->exists($banner->gambar)) {
                Storage::disk('public')->delete($banner->gambar);
            }
            $gambarPath = $request->file('gambar')->store('banners', 'public');
        }

        $banner->update([
            'judul' => $validated['judul'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'link' => $validated['link'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->has('is_active'),
            'gambar' => $gambarPath,
        ]);

        return back()->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroyBanner(Banner $banner)
    {
        if ($banner->gambar && Storage::disk('public')->exists($banner->gambar)) {
            Storage::disk('public')->delete($banner->gambar);
        }

        $banner->delete();

        return back()->with('success', 'Banner berhasil dihapus.');
    }
}

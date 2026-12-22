<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Agama;
use App\Models\StatusPerkawinan;
use App\Models\HubunganKeluarga;
use App\Models\Pekerjaan;
use App\Models\Pendidikan;
use App\Models\StatusPenduduk;

class WargaController extends Controller
{
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $roleId = $user->role_id;
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;
        $userNoKk = $user->wargaDetail->no_kk ?? null;

        $query = \App\Models\User::whereHas('role', function ($q) {
            $q->where('name', 'warga');
        })->with([
                    'wargaDetail.kartuKeluarga',
                    'wargaDetail.agama',
                    'wargaDetail.statusPerkawinan',
                    'wargaDetail.hubunganKeluarga',
                    'wargaDetail.pekerjaan',
                    'wargaDetail.pendidikan',
                    'wargaDetail.statusPenduduk',
                    'tagihans'
                ]);

        if ($roleId == 4) {
            if ($userNoKk) {
                $query->whereHas('wargaDetail', fn($q) => $q->where('no_kk', $userNoKk));
            } else {
                $query->where('id', $user->id);
            }
        } elseif ($roleId == 3 && $userRt) {
            $query->where(function ($q) use ($userRt) {
                $q->where('rt', $userRt)
                    ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
        }

        $warga = $query->get();

        $totalWarga = $warga->count();
        $aktif = $warga->filter(fn($w) => ($w->wargaDetail->status_warga ?? 'aktif') === 'aktif')->count();
        $pindah = $warga->filter(fn($w) => ($w->wargaDetail->status_warga ?? '') === 'pindah')->count();
        $menunggak = $warga->filter(fn($w) => $w->payment_status === 'menunggak')->count();

        $pdf = Pdf::loadView('admin.warga.pdf', compact('warga', 'totalWarga', 'aktif', 'pindah', 'menunggak'));
        return $pdf->download('Laporan_Data_Warga_' . ($roleId == 4 ? 'Keluarga' : ($userRt ?? 'RW13')) . '.pdf');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusWarga = $request->input('status_warga');
        $statusIuran = $request->input('status_iuran');
        $rtFilter = $request->input('rt_filter');
        $statusPendudukFilter = $request->input('status_penduduk_id');

        $user = auth()->user();
        $roleId = $user->role_id;
        $userRt = $user->rt ?? $user->wargaDetail->rt ?? null;
        $userNoKk = $user->wargaDetail->no_kk ?? null;

        $query = \App\Models\User::whereHas('role', function ($q) {
            $q->where('name', 'warga');
        })->with([
                    'wargaDetail.kartuKeluarga',
                    'wargaDetail.agama',
                    'wargaDetail.statusPerkawinan',
                    'wargaDetail.hubunganKeluarga',
                    'wargaDetail.pekerjaan',
                    'wargaDetail.pendidikan',
                    'wargaDetail.statusPenduduk',
                    'tagihans'
                ])->orderBy('created_at', 'desc');

        if ($roleId == 4) {
            if ($userNoKk) {
                $query->whereHas('wargaDetail', function ($q) use ($userNoKk) {
                    $q->where('no_kk', $userNoKk);
                });
            } else {
                $query->where('id', $user->id);
            }
        } elseif ($roleId == 3 && $userRt) {
            $query->where(function ($q) use ($userRt) {
                $q->where('rt', $userRt)
                    ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $userRt));
            });
            $rtFilter = $userRt;
        } elseif ($rtFilter) {
            $query->where(function ($q) use ($rtFilter) {
                $q->where('rt', $rtFilter)
                    ->orWhereHas('wargaDetail', fn($wd) => $wd->where('rt', $rtFilter));
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhereHas('wargaDetail', fn($wd) => $wd->where('nik', 'like', "%{$search}%"));
            });
        }

        if ($statusWarga) {
            $query->whereHas('wargaDetail', function ($q) use ($statusWarga) {
                $q->where('status_warga', $statusWarga);
            });
        }

        if ($statusPendudukFilter) {
            $query->whereHas('wargaDetail', function ($q) use ($statusPendudukFilter) {
                $q->where('status_penduduk_id', $statusPendudukFilter);
            });
        }

        if ($statusIuran) {
            if ($statusIuran === 'menunggak') {
                $query->whereHas('tagihans', function ($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'lunas') {
                $query->whereHas('tagihans')->whereDoesntHave('tagihans', function ($q) {
                    $q->whereIn('status', ['menunggak', 'belum_dibayar']);
                });
            } else if ($statusIuran === 'belum_ada') {
                $query->whereDoesntHave('tagihans');
            }
        }

        $warga = $query->paginate(10);
        $statusPenduduks = StatusPenduduk::all();
        return view('admin.warga.index', compact('warga', 'search', 'statusWarga', 'statusIuran', 'rtFilter', 'userRt', 'userNoKk', 'roleId', 'statusPenduduks', 'statusPendudukFilter'));
    }

    public function create()
    {
        $agamas = Agama::all();
        $statusPerkawinans = StatusPerkawinan::all();
        $hubunganKeluargas = HubunganKeluarga::all();
        $pekerjaans = Pekerjaan::all();
        $pendidikans = Pendidikan::all();
        $statusPenduduks = StatusPenduduk::all();

        return view('admin.warga.create', compact(
            'agamas',
            'statusPerkawinans',
            'hubunganKeluargas',
            'pekerjaans',
            'pendidikans',
            'statusPenduduks'
        ));
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();
        $userRt = $authUser->rt ?? $authUser->wargaDetail->rt ?? null;
        $roleId = $authUser->role_id;
        $targetRt = (in_array($roleId, [3, 5]) && $userRt) ? $userRt : $request->rt;

        $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'no_kk' => ['required', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:20'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama_id' => ['nullable', 'exists:agamas,id'],
            'status_perkawinan_id' => ['nullable', 'exists:status_perkawinans,id'],
            'hubungan_keluarga_id' => ['nullable', 'exists:hubungan_keluargas,id'],
            'pekerjaan_id' => ['nullable', 'exists:pekerjaans,id'],
            'pendidikan_id' => ['nullable', 'exists:pendidikans,id'],
            'status_penduduk_id' => ['nullable', 'exists:status_penduduks,id'],
            'no_rumah' => ['nullable', 'string', 'max:30'],
            'alamat_domisili' => ['nullable', 'string'],
            'alamat_ktp' => ['nullable', 'string'],
            'status_warga' => ['required', 'in:aktif,pindah,meninggal,tidak_aktif'],
            'rt' => in_array($roleId, [3, 5]) ? ['nullable'] : ['required', 'string', 'in:RT 01,RT 02,RT 03,RT 04'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ]);

        $roleWarga = \App\Models\Role::where('name', 'warga')->first();

        // Ambil 8 angka terakhir dari No KTP / NIK (fallback ke No KK jika NIK kosong)
        $cleanKtp = preg_replace('/[^0-9]/', '', $request->nik ?: $request->no_kk);
        $rawPassword = strlen($cleanKtp) >= 8 ? substr($cleanKtp, -8) : ($request->password ?: '12345678');

        // Auto-set username menggunakan NIK (jika NIK sudah terpakai user lain, tambahkan suffix unik)
        $baseUsername = $request->nik ?: ($request->no_kk ?: 'warga');
        $autoUsername = $baseUsername;
        if (\App\Models\User::where('username', $autoUsername)->exists()) {
            $autoUsername = $baseUsername . '_' . substr(uniqid(), -4);
        }

        // Upload Foto Warga jika ada
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'warga_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/warga_photos'), $filename);
            $photoPath = 'uploads/warga_photos/' . $filename;
        }

        // Generate email otomatis berformat nik@blokc.web.id jika email kosong
        $cleanUsername = preg_replace('/[^a-zA-Z0-9_\-]/', '', $autoUsername);
        $emailValue = $request->filled('email')
            ? $request->email
            : (strtolower($cleanUsername) . '@blokc.web.id');

        $user = \App\Models\User::create([
            'fullname' => $request->fullname,
            'username' => $autoUsername,
            'email' => $emailValue,
            'password' => Hash::make($rawPassword),
            'role_id' => $roleWarga->id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat_domisili ?: $request->alamat,
            'status_aktif' => 'aktif',
            'rt' => $targetRt,
        ]);

        // Cek apakah Hubungan Keluarga adalah Kepala Keluarga
        $isKepalaKeluarga = false;
        if ($request->filled('hubungan_keluarga_id')) {
            $hk = \App\Models\HubunganKeluarga::find($request->hubungan_keluarga_id);
            if ($hk && str_contains(strtolower($hk->nama), 'kepala keluarga')) {
                $isKepalaKeluarga = true;
            }
        }

        // Simpan / dapatkan tabel KartuKeluarga
        $kartuKeluarga = \App\Models\KartuKeluarga::firstOrCreate(
            ['no_kk' => $request->no_kk],
            [
                'no_rumah' => $request->no_rumah,
                'alamat_domisili' => $request->alamat_domisili,
                'alamat_ktp' => $request->alamat_ktp,
                'rt' => $targetRt,
                'rw' => 'RW 13',
                'kepala_keluarga_user_id' => $isKepalaKeluarga ? $user->id : null,
            ]
        );

        if ($isKepalaKeluarga) {
            $kartuKeluarga->update([
                'no_rumah' => $request->no_rumah ?: $kartuKeluarga->no_rumah,
                'alamat_domisili' => $request->alamat_domisili ?: $kartuKeluarga->alamat_domisili,
                'alamat_ktp' => $request->alamat_ktp ?: $kartuKeluarga->alamat_ktp,
                'kepala_keluarga_user_id' => $user->id,
                'rt' => $targetRt,
            ]);
        }

        \App\Models\WargaDetail::create([
            'user_id' => $user->id,
            'kartu_keluarga_id' => $kartuKeluarga->id,
            'no_kk' => $request->no_kk,
            'nik' => $request->nik,
            'photo' => $photoPath,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama_id' => $request->agama_id,
            'status_perkawinan_id' => $request->status_perkawinan_id,
            'hubungan_keluarga_id' => $request->hubungan_keluarga_id,
            'pekerjaan_id' => $request->pekerjaan_id,
            'pendidikan_id' => $request->pendidikan_id,
            'status_penduduk_id' => $request->status_penduduk_id,
            'status_warga' => $request->status_warga,
            'rw' => 'RW 13',
            'rt' => $targetRt,
        ]);

        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil ditambahkan');
    }

    public function edit(\App\Models\User $warga)
    {
        $warga->load(['wargaDetail.kartuKeluarga']);

        if ($warga->wargaDetail && !$warga->wargaDetail->kartuKeluarga && $warga->wargaDetail->no_kk) {
            $kk = \App\Models\KartuKeluarga::where('no_kk', $warga->wargaDetail->no_kk)->first();
            if ($kk) {
                $warga->wargaDetail->kartu_keluarga_id = $kk->id;
                $warga->wargaDetail->save();
                $warga->wargaDetail->setRelation('kartuKeluarga', $kk);
            }
        }

        $agamas = Agama::all();
        $statusPerkawinans = StatusPerkawinan::all();
        $hubunganKeluargas = HubunganKeluarga::all();
        $pekerjaans = Pekerjaan::all();
        $pendidikans = Pendidikan::all();
        $statusPenduduks = StatusPenduduk::all();

        return view('admin.warga.edit', compact(
            'warga',
            'agamas',
            'statusPerkawinans',
            'hubunganKeluargas',
            'pekerjaans',
            'pendidikans',
            'statusPenduduks'
        ));
    }

    public function update(Request $request, \App\Models\User $warga)
    {
        $rtMap = ['1' => 'RT 01', '2' => 'RT 02', '3' => 'RT 03', '4' => 'RT 04'];
        if ($request->filled('rt') && isset($rtMap[$request->rt])) {
            $request->merge(['rt' => $rtMap[$request->rt]]);
        }

        $authUser = auth()->user();
        $userRt = $authUser->rt ?? $authUser->wargaDetail->rt ?? null;
        $roleId = $authUser->role_id;
        $targetRt = (in_array($roleId, [3, 5]) && $userRt) ? $userRt : ($request->rt ?? $warga->rt ?? 'RT 01');

        $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'no_kk' => ['required', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:20'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama_id' => ['nullable', 'exists:agamas,id'],
            'status_perkawinan_id' => ['nullable', 'exists:status_perkawinans,id'],
            'hubungan_keluarga_id' => ['nullable', 'exists:hubungan_keluargas,id'],
            'pekerjaan_id' => ['nullable', 'exists:pekerjaans,id'],
            'pendidikan_id' => ['nullable', 'exists:pendidikans,id'],
            'status_penduduk_id' => ['nullable', 'exists:status_penduduks,id'],
            'no_rumah' => ['nullable', 'string', 'max:30'],
            'alamat_domisili' => ['nullable', 'string'],
            'alamat_ktp' => ['nullable', 'string'],
            'status_warga' => ['required', 'in:aktif,pindah,meninggal,tidak_aktif'],
            'rt' => in_array($roleId, [3, 5]) ? ['nullable'] : ['required', 'string', 'in:RT 01,RT 02,RT 03,RT 04'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ]);

        $baseUsernameUpdate = $request->nik ?: ($warga->username ?: $request->no_kk);
        $usernameUpdate = $baseUsernameUpdate;
        if (\App\Models\User::where('username', $usernameUpdate)->where('id', '!=', $warga->id)->exists()) {
            $usernameUpdate = $baseUsernameUpdate . '_' . substr(uniqid(), -4);
        }
        $cleanUsername = preg_replace('/[^a-zA-Z0-9_\-]/', '', $usernameUpdate);
        $emailValue = $request->filled('email')
            ? $request->email
            : (strtolower($cleanUsername) . '@blokc.web.id');

        $warga->update([
            'fullname' => $request->fullname,
            'username' => $usernameUpdate,
            'email' => $emailValue,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat_domisili ?: $request->alamat,
            'rt' => $targetRt,
        ]);

        $wargaDetail = $warga->wargaDetail;
        $photoPath = $wargaDetail->photo ?? null;

        if ($request->hasFile('photo')) {
            if ($photoPath && file_exists(public_path($photoPath))) {
                @unlink(public_path($photoPath));
            }
            $file = $request->file('photo');
            $filename = 'warga_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/warga_photos'), $filename);
            $photoPath = 'uploads/warga_photos/' . $filename;
        }

        // Cek Hubungan Keluarga
        $isKepalaKeluarga = false;
        if ($request->filled('hubungan_keluarga_id')) {
            $hk = \App\Models\HubunganKeluarga::find($request->hubungan_keluarga_id);
            if ($hk && str_contains(strtolower($hk->nama), 'kepala keluarga')) {
                $isKepalaKeluarga = true;
            }
        }

        $kartuKeluarga = \App\Models\KartuKeluarga::firstOrCreate(
            ['no_kk' => $request->no_kk],
            [
                'no_rumah' => $request->no_rumah,
                'alamat_domisili' => $request->alamat_domisili,
                'alamat_ktp' => $request->alamat_ktp,
                'rt' => $targetRt,
                'rw' => 'RW 13',
            ]
        );

        if ($isKepalaKeluarga) {
            $kartuKeluarga->update([
                'no_rumah' => $request->no_rumah ?: $kartuKeluarga->no_rumah,
                'alamat_domisili' => $request->alamat_domisili ?: $kartuKeluarga->alamat_domisili,
                'alamat_ktp' => $request->alamat_ktp ?: $kartuKeluarga->alamat_ktp,
                'kepala_keluarga_user_id' => $warga->id,
                'rt' => $targetRt,
            ]);
        }

        $warga->wargaDetail()->updateOrCreate(
            ['user_id' => $warga->id],
            [
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'no_kk' => $request->no_kk,
                'nik' => $request->nik,
                'photo' => $photoPath,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama_id' => $request->agama_id,
                'status_perkawinan_id' => $request->status_perkawinan_id,
                'hubungan_keluarga_id' => $request->hubungan_keluarga_id,
                'pekerjaan_id' => $request->pekerjaan_id,
                'pendidikan_id' => $request->pendidikan_id,
                'status_penduduk_id' => $request->status_penduduk_id,
                'status_warga' => $request->status_warga,
                'rw' => 'RW 13',
                'rt' => $targetRt,
            ]
        );

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $warga->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil diupdate');
    }

    public function destroy(\App\Models\User $warga)
    {
        if ($warga->wargaDetail && $warga->wargaDetail->photo && file_exists(public_path($warga->wargaDetail->photo))) {
            @unlink(public_path($warga->wargaDetail->photo));
        }
        $warga->delete();
        return redirect()->route('admin.warga.index')->with('success', 'Data Warga berhasil dihapus');
    }

    public function verifikasi(\App\Models\User $warga)
    {
        $warga->update(['status_aktif' => 'aktif']);
        return redirect()->route('admin.warga.index')->with('success', 'Akun Warga berhasil diverifikasi dan diaktifkan.');
    }
}

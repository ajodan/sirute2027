<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\RtProfile;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::all()->pluck('setting_value', 'setting_key');
        $rtProfile = \App\Models\RtProfile::first();
        
        return view('superadmin.settings.index', compact('settings', 'rtProfile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required',
            'app_description' => 'required',
        ]);

        \App\Models\Setting::updateOrCreate(['setting_key' => 'app_name'], ['setting_value' => $request->app_name]);
        \App\Models\Setting::updateOrCreate(['setting_key' => 'app_description'], ['setting_value' => $request->app_description]);

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan');
    }

    public function updateRtProfile(Request $request)
    {
        $data = $request->validate([
            'nama_rt' => 'required|string',
            'ketua_rt' => 'required|string',
            'alamat_lengkap' => 'nullable|string',
            'kota' => 'nullable|string',
            'provinsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/logo');
            $data['logo'] = str_replace('public/', 'storage/', $path);
        }

        $profile = RtProfile::first();
        if ($profile) {
            $profile->update($data);
        } else {
            RtProfile::create($data);
        }

        return back()->with('success', 'Profil RT berhasil diperbarui.');
    }

    public function updateMaintenanceMode(Request $request)
    {
        $request->validate([
            'maintenance_mode' => 'required|in:0,1'
        ]);

        Setting::updateOrCreate(
            ['setting_key' => 'maintenance_mode'],
            ['setting_value' => $request->maintenance_mode]
        );

        $msg = $request->maintenance_mode == '1' ? 'Mode Maintenance diaktifkan!' : 'Mode Maintenance dinonaktifkan.';
        return back()->with('success', $msg);
    }
}

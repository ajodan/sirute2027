<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['nullable', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'no_kk' => ['required', 'string', 'max:30'],
            'blok_rumah' => ['required', 'string', 'max:30'],
            'rt' => ['required', 'string', 'in:RT 01,RT 02,RT 03,RT 04'],
        ]);

        $roleWarga = \App\Models\Role::where('name', 'warga')->first();

        // Ambil 8 angka terakhir dari No KK jika password kosong
        $cleanKk = preg_replace('/[^0-9]/', '', $request->no_kk);
        $rawPassword = $request->filled('password') ? $request->password : (strlen($cleanKk) >= 8 ? substr($cleanKk, -8) : '12345678');

        $cleanUsername = preg_replace('/[^a-zA-Z0-9_\-]/', '', $request->username ?: $request->no_kk);
        $emailValue = $request->filled('email') ? $request->email : (strtolower($cleanUsername) . '@blokc.web.id');

        $user = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $roleWarga, $emailValue, $rawPassword) {
            $user = User::create([
                'fullname' => $request->fullname,
                'username' => $request->username,
                'email' => $emailValue,
                'password' => Hash::make($rawPassword),
                'role_id' => $roleWarga->id,
                'no_hp' => $request->no_hp,
                'status_aktif' => 'nonaktif', // Pending RT verification
                'rt' => $request->rt,
            ]);

            $kartuKeluarga = \App\Models\KartuKeluarga::firstOrCreate(
                ['no_kk' => $request->no_kk],
                [
                    'no_rumah' => $request->blok_rumah,
                    'rt' => $request->rt,
                    'rw' => 'RW 13',
                    'kepala_keluarga_user_id' => $user->id,
                ]
            );

            \App\Models\WargaDetail::create([
                'user_id' => $user->id,
                'kartu_keluarga_id' => $kartuKeluarga->id,
                'no_kk' => $request->no_kk,
                'status_warga' => 'aktif',
                'rw' => 'RW 13',
                'rt' => $request->rt,
            ]);

            return $user;
        });


        event(new Registered($user));

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil. Akun Anda sedang menunggu verifikasi dari Ketua RT. Anda baru bisa login setelah diverifikasi.');
    }
}

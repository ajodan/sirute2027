<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::with('role')->paginate(10);
        $roles = \App\Models\Role::all();
        return view('superadmin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users',
            'fullname' => 'required',
            'email' => 'required|email|unique:users',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|min:8',
        ]);
        
        $validated['password'] = bcrypt($validated['password']);
        \App\Models\User::create($validated);

        return back()->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, \App\Models\User $user)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username,'.$user->id,
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role_id' => 'required|exists:roles,id',
            'status_aktif' => 'required|in:aktif,nonaktif',
        ]);

        $user->update($validated);
        return back()->with('success', 'User berhasil diupdate');
    }

    public function destroy(\App\Models\User $user)
    {
        if($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus diri sendiri');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus');
    }

    public function resetPassword(\App\Models\User $user)
    {
        $user->update(['password' => bcrypt('12345678')]);
        return back()->with('success', 'Password berhasil direset ke: 12345678');
    }
}

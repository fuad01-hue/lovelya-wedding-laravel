<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => Pengguna::orderBy('id_user')->get(),
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:pengguna,username',
            'password'     => 'required|string|min:6',
            'peran'        => 'required|string|max:50',
        ]);

        Pengguna::create([
            'nama_lengkap'  => trim($request->input('nama_lengkap')),
            'username'      => trim($request->input('username')),
            'password_hash' => Hash::make($request->input('password')),
            'peran'         => $request->input('peran'),
            'sub_peran'     => $request->input('sub_peran'),
            'status_aktif'  => 1,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        $user = Pengguna::findOrFail($id);
        $user->status_aktif = $user->status_aktif ? 0 : 1;
        $user->save();

        return redirect()->route('pengguna.index')->with('success', 'Status pengguna berhasil diperbarui.');
    }
}

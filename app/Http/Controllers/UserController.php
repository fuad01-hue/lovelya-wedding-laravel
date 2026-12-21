<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private const OWNER_ROLES = ['Pemilik', 'Owner'];
    private const MANAGER_ROLES = ['Administrator', 'Admin', 'Pemilik', 'Owner'];

    private function authorizeManager(): void
    {
        $user = Auth::user();
        abort_unless(
            $user && $user->hasRole(self::MANAGER_ROLES),
            403,
            'Akses ditolak: Hanya Owner atau Admin yang dapat mengakses manajemen pengguna.'
        );
    }

    private function isOwnerRole(?string $peran): bool
    {
        return in_array($peran, self::OWNER_ROLES, true);
    }

    public function index()
    {
        $this->authorizeManager();

        $currentUser = Auth::user();

        return view('users.index', [
            'users'   => Pengguna::orderBy('id_user')->get(),
            'isOwner' => $currentUser && $currentUser->hasRole(self::OWNER_ROLES),
        ]);
    }

    public function simpan(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:pengguna,username',
            'password'     => 'required|string|min:6',
            'peran'        => 'required|string|max:50',
        ]);

        $peran = trim((string) $request->input('peran'));
        $currentUser = Auth::user();
        $isOwner = $currentUser && $currentUser->hasRole(self::OWNER_ROLES);

        if ($this->isOwnerRole($peran) && !$isOwner) {
            abort(403, 'Akses ditolak: Admin tidak diizinkan membuat akun dengan peran Owner.');
        }

        Pengguna::create([
            'nama_lengkap'  => trim($request->input('nama_lengkap')),
            'username'      => trim($request->input('username')),
            'password_hash' => Hash::make($request->input('password')),
            'peran'         => $peran,
            'sub_peran'     => $request->input('sub_peran'),
            'status_aktif'  => 1,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        $this->authorizeManager();

        $targetUser = Pengguna::findOrFail($id);

        if ($this->isOwnerRole($targetUser->peran)) {
            abort(403, 'Akun Owner dilindungi dan status aktifnya tidak dapat diubah.');
        }

        if ((int) $targetUser->id_user === (int) Auth::id()) {
            return redirect()->route('pengguna.index')->with('danger', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang login.');
        }

        $targetUser->status_aktif = $targetUser->status_aktif ? 0 : 1;
        $targetUser->save();

        return redirect()->route('pengguna.index')->with('success', 'Status pengguna berhasil diperbarui.');
    }
}

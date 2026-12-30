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
    private const TIM_LAPANGAN_ROLES = ['Tim Lapangan', 'MUA', 'Dekorasi'];

    private function authorizeManager(): void
    {
        $user = Auth::user();
        abort_unless(
            $user && $user->hasRole(self::MANAGER_ROLES),
            403,
            'Akses ditolak: Hanya Owner atau Admin yang dapat mengakses manajemen pengguna.'
        );
    }

    private function authorizeOwner(): void
    {
        $user = Auth::user();
        abort_unless(
            $user && $user->hasRole(self::OWNER_ROLES),
            403,
            'Akses ditolak: Hanya Owner yang dapat melakukan aksi ini.'
        );
    }

    private function isOwnerRole(?string $peran): bool
    {
        return in_array($peran, self::OWNER_ROLES, true);
    }

    private function isTimLapanganRole(?string $peran): bool
    {
        return in_array($peran, self::TIM_LAPANGAN_ROLES, true);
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
        $this->authorizeOwner();

        $peran = trim((string) $request->input('peran'));
        $isTimLapangan = $this->isTimLapanganRole($peran);

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:pengguna,username',
            'password'     => 'required|string|min:6',
            'peran'        => 'required|string|max:50',
            'divisi'       => $isTimLapangan ? 'required|in:Dekor,MUA' : 'nullable|in:Dekor,MUA',
        ], [
            'divisi.required' => 'Divisi wajib dipilih untuk akun Tim Lapangan.',
            'divisi.in'       => 'Divisi harus bernilai Dekor atau MUA.',
        ]);

        $divisi = $isTimLapangan ? trim((string) $request->input('divisi')) : null;

        Pengguna::create([
            'nama_lengkap'  => trim((string) $request->input('nama_lengkap')),
            'username'      => trim((string) $request->input('username')),
            'password_hash' => Hash::make((string) $request->input('password')),
            'peran'         => $peran,
            'divisi'        => $divisi,
            'sub_peran'     => $request->input('sub_peran'),
            'status_aktif'  => 1,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function updateDivisi(Request $request, $id)
    {
        $this->authorizeOwner();

        $request->validate([
            'divisi' => 'required|in:Dekor,MUA',
        ], [
            'divisi.required' => 'Divisi wajib dipilih.',
            'divisi.in'       => 'Divisi harus bernilai Dekor atau MUA.',
        ]);

        $targetUser = Pengguna::findOrFail($id);

        if (!$this->isTimLapanganRole($targetUser->peran)) {
            return redirect()->route('pengguna.index')->with('danger', 'Divisi hanya dapat diatur untuk akun Tim Lapangan.');
        }

        $targetUser->divisi = trim((string) $request->input('divisi'));
        $targetUser->save();

        return redirect()->route('pengguna.index')->with('success', 'Divisi pengguna berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $currentUser = Auth::user();
        if (!$currentUser || !$currentUser->hasRole(self::OWNER_ROLES)) {
            return redirect()->back()->with('danger', 'Akses ditolak: Hanya Owner yang dapat menonaktifkan atau mengaktifkan akun pengguna.');
        }

        $targetUser = Pengguna::findOrFail($id);

        if ((int) $targetUser->id_user === (int) Auth::id()) {
            return redirect()->route('pengguna.index')->with('danger', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang login.');
        }

        if ($this->isOwnerRole($targetUser->peran)) {
            abort(403, 'Akun Owner dilindungi dan status aktifnya tidak dapat diubah.');
        }

        $targetUser->status_aktif = $targetUser->status_aktif ? 0 : 1;
        $targetUser->save();

        return redirect()->route('pengguna.index')->with('success', 'Status pengguna berhasil diperbarui.');
    }
}
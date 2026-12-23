<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = Pengguna::where('username', trim($request->input('username')))->first();

        $plainPassword = (string) $request->input('password');
        $storedHash = (string) ($user->password_hash ?? '');
        $passwordValid = $user && (
            password_verify($plainPassword, $storedHash)
            || hash_equals($storedHash, $plainPassword)
        );

        if (!$passwordValid) {
            return back()->withInput($request->only('username'))
                ->with('danger', 'Username atau password salah.');
        }

        if (password_needs_rehash($storedHash, PASSWORD_BCRYPT)) {
            $user->password_hash = Hash::make($plainPassword);
            $user->save();
        }

        if ((int) $user->status_aktif !== 1) {
            return back()->withInput($request->only('username'))
                ->with('danger', 'Akun Anda dinonaktifkan. Hubungi Administrator.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang, ' . $user->nama_lengkap . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah keluar dari sistem.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $namaLengkap = trim((string) $request->input('nama_lengkap'));
        $request->merge([
            'nama_lengkap' => $namaLengkap,
            'username'     => $namaLengkap !== '' ? mb_substr($namaLengkap, 0, 50) : null,
        ]);

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'nullable|string|max:50|unique:pengguna,username',
            'password'     => 'required|string|min:6',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.unique'       => 'Nama lengkap tersebut sudah terdaftar sebagai username, silakan gunakan nama lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
        ]);

        $user = Pengguna::create([
            'nama_lengkap'  => $namaLengkap,
            'username'      => mb_substr($namaLengkap, 0, 50),
            'password_hash' => Hash::make($request->input('password')),
            'peran'         => 'customer',
            'status_aktif'  => 1,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->nama_lengkap . '.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot_password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'username'     => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'username.required'      => 'Nama lengkap atau username wajib diisi.',
            'new_password.required'  => 'Kata sandi baru wajib diisi.',
            'new_password.min'       => 'Kata sandi baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = Pengguna::where('username', trim($request->input('username')))->first();
        if (!$user) {
            return back()->withInput(['username' => $request->input('username')])
                ->with('danger', 'Username tidak ditemukan.');
        }

        $user->password_hash = Hash::make($request->input('new_password'));
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru.');
    }
}

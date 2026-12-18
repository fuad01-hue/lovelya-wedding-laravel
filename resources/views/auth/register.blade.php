@extends('layouts.app')

@section('title', 'Daftar Akun - Lovelya Wedding')

@section('content')
<div style="min-height:85vh; display:flex; align-items:center; justify-content:center; padding:24px 16px;">
    <div style="width:100%; max-width:440px; background:#FFFFFF; border:1px solid #E8DFD5; border-radius:16px; padding:28px; box-shadow:0 12px 30px rgba(107, 68, 35, 0.12);">
        <div style="text-align:center; margin-bottom:20px;">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo Lovelya Wedding" style="height:44px; width:44px; margin-bottom:6px;">
            <h1 style="margin:0; font-size:1.75rem; color:#2C221E;">Daftar Akun Pelanggan</h1>
            <p style="margin:6px 0 0; color:#5C4B43; font-size:0.9rem;">Buat akun untuk memesan paket layanan</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label for="nama_lengkap" style="display:block; font-weight:500; margin-bottom:6px;">Nama Lengkap</label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>
            <div style="margin-bottom:14px;">
                <label for="username" style="display:block; font-weight:500; margin-bottom:6px;">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>
            <div style="margin-bottom:14px;">
                <label for="password" style="display:block; font-weight:500; margin-bottom:6px;">Password</label>
                <input id="password" name="password" type="password" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>
            <div style="margin-bottom:18px;">
                <label for="password_confirmation" style="display:block; font-weight:500; margin-bottom:6px;">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>
            <button type="submit"
                    style="width:100%; min-height:44px; background:#7A2E3A; color:#FFFFFF; border:none; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer;">
                Daftar Sekarang
            </button>
        </form>

        <div style="margin-top:16px; text-align:center; font-size:0.9rem;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:#7A2E3A; font-weight:500; text-decoration:none;">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection

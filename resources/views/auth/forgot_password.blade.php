@extends('layouts.app')

@section('title', 'Reset Password - Lovelya Wedding')

@section('content')
<div style="min-height:85vh; display:flex; align-items:center; justify-content:center; padding:24px 16px;">
    <div style="width:100%; max-width:420px; background:#FFFFFF; border:1px solid #E8DFD5; border-radius:16px; padding:28px; box-shadow:0 12px 30px rgba(107, 68, 35, 0.12);">
        <h1 style="margin:0 0 8px; font-size:1.7rem; color:#2C221E;">Reset Password</h1>
        <p style="margin:0 0 18px; color:#5C4B43; font-size:0.9rem;">Masukkan username Anda dan password baru.</p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label for="username" style="display:block; font-weight:500; margin-bottom:6px;">Username</label>
                <input id="username" name="username" type="text" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="margin-bottom:14px;">
                <label for="new_password" style="display:block; font-weight:500; margin-bottom:6px;">Password Baru</label>
                <input id="new_password" name="new_password" type="password" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="margin-bottom:18px;">
                <label for="new_password_confirmation" style="display:block; font-weight:500; margin-bottom:6px;">Konfirmasi Password Baru</label>
                <input id="new_password_confirmation" name="new_password_confirmation" type="password" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <button type="submit"
                    style="width:100%; min-height:44px; background:#7A2E3A; color:#FFFFFF; border:none; border-radius:10px; font-weight:600; cursor:pointer;">
                Simpan Password Baru
            </button>
        </form>
        <div style="margin-top:14px; text-align:center;">
            <a href="{{ route('login') }}" style="color:#5C4B43; text-decoration:none; font-size:0.9rem;">Kembali ke Login</a>
        </div>
    </div>
</div>
@endsection

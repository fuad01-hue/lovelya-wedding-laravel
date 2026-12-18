@extends('layouts.app')

@section('title', 'Masuk - Lovelya Wedding')

@section('content')
<div style="min-height:85vh; display:flex; align-items:center; justify-content:center; padding:24px 16px;">
    <div style="width:100%; max-width:420px; background:#FFFFFF; border:1px solid #E8DFD5; border-radius:16px; padding:28px; box-shadow:0 12px 30px rgba(107, 68, 35, 0.12);">
        <div style="text-align:center; margin-bottom:22px;">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo Lovelya Wedding" style="height:48px; width:48px; margin-bottom:8px;">
            <h1 style="margin:0; font-size:1.85rem; color:#2C221E;">Lovelya Wedding</h1>
            <p style="margin:6px 0 0; color:#5C4B43; font-size:0.92rem;">Masuk ke akun Anda</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div style="margin-bottom:16px;">
                <label for="username" style="display:block; font-weight:500; margin-bottom:6px; color:#2C221E;">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>

            <div style="margin-bottom:18px;">
                <label for="password" style="display:block; font-weight:500; margin-bottom:6px; color:#2C221E;">Password</label>
                <input id="password" name="password" type="password" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; font-size:1rem;">
            </div>

            <button type="submit"
                    style="width:100%; min-height:44px; background:#7A2E3A; color:#FFFFFF; border:none; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer;">
                Masuk
            </button>
        </form>

        <div style="margin-top:18px; display:flex; justify-content:space-between; font-size:0.9rem;">
            <a href="{{ route('register') }}" style="color:#7A2E3A; font-weight:500; text-decoration:none; min-height:44px; display:inline-flex; align-items:center;">Daftar Akun Baru</a>
            <a href="{{ route('password.request') }}" style="color:#5C4B43; text-decoration:none; min-height:44px; display:inline-flex; align-items:center;">Lupa Password?</a>
        </div>
    </div>
</div>
@endsection

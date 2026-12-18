@extends('layouts.app')

@section('title', 'Masuk - Lovelya Wedding')

@section('content')
<style>
    .login-split {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        min-height: 100vh;
        width: 100%;
    }

    .login-showcase {
        background: linear-gradient(160deg, #F6EFE6 0%, #EFE4D6 100%);
        color: #1C201E;
        padding: 56px 64px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        min-width: 0;
        border-right: 1px solid #E5D9CA;
    }

    .login-showcase-copy {
        max-width: 500px;
        position: relative;
        z-index: 2;
    }

    .login-showcase-kicker {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        color: #9B4631;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .login-showcase-title {
        font-size: 46px;
        font-weight: 600;
        line-height: 1.12;
        color: #1C201E;
        margin-bottom: 18px;
    }

    .login-showcase-desc {
        color: #4E524F;
        font-size: 14.5px;
        line-height: 1.65;
        margin-bottom: 0;
    }

    .login-showcase-footer {
        font-size: 12px;
        color: #6B655D;
        border-top: 1px solid rgba(28, 32, 30, 0.1);
        padding-top: 16px;
        position: relative;
        z-index: 2;
    }

    .login-form-pane {
        background-color: #FAF6F2;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2.5rem 1.75rem;
        min-width: 0;
    }

    .login-card {
        background: #FFFFFF;
        border: 1px solid #E7DDD1;
        border-radius: 18px;
        padding: 2.25rem 2rem;
        box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06);
        width: 100%;
        max-width: 430px;
        min-width: 0;
    }

    .lw-pw-wrap {
        position: relative;
        width: 100%;
        display: block;
    }

    .lw-pw-wrap input {
        padding-right: 2.85rem !important;
    }

    .lw-pw-eye {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #8C8075;
        cursor: pointer;
        padding: 6px;
        margin: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: color 0.15s ease;
    }

    .lw-pw-eye:hover {
        color: #1C201E;
    }

    .lw-register-cta {
        margin-top: 1.5rem;
        text-align: center;
    }

    .lw-register-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #9A9086;
        font-size: 12px;
        margin-bottom: 0.75rem;
    }

    .lw-register-divider::before,
    .lw-register-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #E7DDD1;
    }

    .lw-register-hint {
        font-size: 12.5px;
        color: var(--ink-secondary);
        margin-bottom: 0.75rem;
    }

    .lw-btn-register {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 0.68rem 1rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-strong);
        background: #FCFBF9;
        color: var(--ink-primary);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .lw-btn-register:hover {
        border-color: var(--accent-terracotta);
        color: var(--accent-terracotta);
        background: #FFF9F7;
    }

    @media (max-width: 860px) {
        .login-split {
            grid-template-columns: 1fr;
            min-height: 100vh;
        }

        .login-showcase {
            padding: 1.5rem 1.25rem;
            justify-content: flex-start;
            gap: 0.85rem;
        }

        .login-showcase-title {
            font-size: 1.55rem;
            margin-bottom: 0.4rem;
        }

        .login-showcase-desc,
        .login-showcase-footer,
        .login-showcase-art {
            display: none !important;
        }

        .login-showcase-kicker {
            margin-bottom: 0.35rem;
        }

        .login-form-pane {
            padding: 1.5rem 1rem 2.25rem;
            align-items: flex-start;
        }

        .login-card {
            padding: 1.65rem 1.35rem;
            border-radius: 16px;
        }
    }
</style>

<div class="login-split">
    <!-- Left Editorial Showcase -->
    <div class="login-showcase">
        <div class="d-flex align-items-center gap-3">
            <div class="rail-monogram" style="width:44px;height:44px;font-size:19px;background-color:#1C201E;color:#E8C988;border-color:#B88E4A;">LW</div>
            <div>
                <div class="rail-brand-title" style="font-size:23px;color:#1C201E;">Lovelya Wedding</div>
                <div class="rail-brand-sub" style="color:#6B655D;">Wedding Organizer &amp; Bridal Atelier</div>
            </div>
        </div>

        <div class="login-showcase-copy">
            <div class="login-showcase-kicker">Sistem Informasi Manajemen Terpadu</div>
            <h1 class="font-serif-display login-showcase-title">
                Presisi jadwal, kejelasan transaksi, dan kendali penuh inventaris acara.
            </h1>
            <p class="login-showcase-desc">
                Dirancang khusus untuk operasional internal Lovelya Wedding&mdash;menghubungkan Admin, Tim MUA &amp; Dekorasi, serta laporan eksekutif Owner dalam satu alur kerja tanpa bentrok.
            </p>
        </div>

        <div class="login-showcase-footer">
            Sponsor Proyek: Bapak Zulfikar &middot; Arsitektur 3 Lapis (PHP PDO &amp; MySQL)
        </div>

        <!-- Subtle Architectural Botanical Line Motif -->
        <svg class="login-showcase-art" viewBox="0 0 200 200" fill="none" stroke="#E5C185" stroke-width="1">
            <circle cx="100" cy="100" r="88"/>
            <circle cx="100" cy="100" r="68"/>
            <path d="M100 12 C125 55, 125 145, 100 188"/>
            <path d="M100 12 C75 55, 75 145, 100 188"/>
            <path d="M12 100 C55 75, 145 75, 188 100"/>
            <path d="M12 100 C55 125, 145 125, 188 100"/>
        </svg>
    </div>

    <!-- Right Clean Authentication Form -->
    <div class="login-form-pane">
        <div class="login-card">
            <div class="page-kicker">PORTAL AKSES LOVELYA WEDDING</div>
            <h2 class="font-serif-display" style="font-size: 32px; font-weight: 600; margin-bottom: 6px;">Masuk ke Akun Anda</h2>
            <p style="color: var(--ink-secondary); font-size: 13.5px; margin-bottom: 24px;">
                Gunakan Nama Lengkap (Pelanggan) atau Username Staf untuk melanjutkan.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger" style="font-size: 13px; border-radius: 8px; padding: 10px 14px; margin-bottom: 16px; background: #FDF2F2; border: 1px solid #F5C6CB; color: #842029;">
                    @foreach ($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label-atelier" for="usernameInput">Username / Nama Lengkap</label>
                    <input type="text" id="usernameInput" name="username" value="{{ old('username') }}" class="form-control-atelier" required autofocus placeholder="Contoh: Nadia Putri atau admin">
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-atelier mb-0" for="passwordInput">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" style="font-size: 12px; font-weight: 600; color: var(--accent-terracotta); text-decoration: none;">Lupa kata sandi?</a>
                    </div>
                    <div class="lw-pw-wrap">
                        <input type="password" id="passwordInput" name="password" class="form-control-atelier" required placeholder="Masukkan kata sandi">
                        <button type="button" class="lw-pw-eye" id="toggleLoginPw" aria-label="Tampilkan kata sandi">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-atelier-primary w-100 py-2">Masuk ke Sistem</button>
            </form>

            <div class="lw-register-cta">
                <div class="lw-register-divider"><span>Pelanggan Baru?</span></div>
                <p class="lw-register-hint">Belum punya akun untuk memesan paket pernikahan?</p>
                <a href="{{ route('register') }}" class="lw-btn-register">Daftar Akun Pelanggan Baru &rarr;</a>
                <div style="margin-top: 14px; text-align: center;">
                    <a href="{{ route('landing') }}" style="font-size: 13px; color: var(--accent-terracotta); font-weight: 600; text-decoration: none;">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var pwInput = document.getElementById('passwordInput');
    var toggleBtn = document.getElementById('toggleLoginPw');
    if (!pwInput || !toggleBtn) return;

    var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

    toggleBtn.addEventListener('click', function () {
        var isHidden = pwInput.type === 'password';
        pwInput.type = isHidden ? 'text' : 'password';
        toggleBtn.innerHTML = isHidden ? eyeOff : eyeOpen;
        toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
})();
</script>
@include('layouts.whatsapp_float')
@endsection

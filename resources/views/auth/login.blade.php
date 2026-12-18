@extends('layouts.app')

@section('title', 'Masuk - Lovelya Wedding')

@section('content')
<style>
    html, body, main {
        margin: 0 !important;
        padding: 0 !important;
    }

    .lw-flash {
        display: none !important;
    }

    .lw-login-stage {
        min-height: 100dvh;
        width: 100%;
        background: #FFFFFF;
        padding: 0;
        margin: 0;
    }

    .lw-login-shell {
        width: 100%;
        min-height: 100dvh;
        background: #FFFFFF;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        overflow: hidden;
        position: relative;
        margin-top: 0;
        padding-top: 0;
    }

    .lw-login-form-col {
        padding: 48px 56px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #FFFFFF;
        position: relative;
        z-index: 3;
    }

    .lw-login-form-inner {
        width: 100%;
        max-width: 520px;
    }

    .lw-login-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        text-decoration: none;
        color: #1C201E;
    }

    .lw-login-monogram {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #1C201E;
        color: #E8C988;
        border: 1.5px solid #B88E4A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }

    .lw-login-brand-text {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.1;
        color: #1C201E;
    }

    .lw-login-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 44px;
        font-weight: 700;
        color: #1C201E;
        margin: 0 0 8px;
        line-height: 1.15;
    }

    .lw-login-sub {
        font-size: 15.5px;
        color: #5A554F;
        margin: 0 0 28px;
        line-height: 1.5;
    }

    .lw-field-group {
        margin-bottom: 20px;
    }

    .lw-field-label {
        display: block;
        font-size: 14.5px;
        font-weight: 600;
        color: #2C221E;
        margin-bottom: 8px;
    }

    .lw-pill-input {
        width: 100%;
        box-sizing: border-box;
        min-height: 54px;
        padding: 14px 22px;
        border: 1.5px solid #DECFC0;
        border-radius: 999px;
        font-size: 16px;
        color: #1C201E;
        background: #FFFFFF;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .lw-pill-input:focus {
        outline: none;
        border-color: #9e472a;
        box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.14);
    }

    .lw-pw-wrap {
        position: relative;
    }

    .lw-pw-wrap .lw-pill-input {
        padding-right: 48px;
    }

    .lw-pw-eye {
        position: absolute;
        right: 4px;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border: none;
        background: transparent;
        color: #5A554F;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .lw-pw-eye:hover {
        color: #9e472a;
    }

    .lw-pw-eye:focus-visible,
    .lw-pill-submit:focus-visible,
    .lw-login-link:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }

    .lw-pw-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }

    .lw-forgot-link {
        font-size: 12.5px;
        font-weight: 600;
        color: #9e472a;
        text-decoration: none;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
    }

    .lw-forgot-link:hover {
        text-decoration: underline;
    }

    .lw-pill-submit {
        width: 100%;
        min-height: 56px;
        border: none;
        border-radius: 999px;
        background: #9e472a;
        color: #FFFFFF;
        font-size: 16.5px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        box-shadow: 0 8px 20px rgba(158, 71, 42, 0.24);
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .lw-pill-submit:hover {
        background: #843920;
        transform: translateY(-1px);
    }

    .lw-login-footer {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #EFE6DB;
        text-align: center;
        font-size: 13px;
        color: #5A554F;
    }

    .lw-login-link {
        color: #9e472a;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        min-height: 44px;
    }

    .lw-login-link:hover {
        text-decoration: underline;
    }

    /* Right Paper-Cut Visual Panel */
    .lw-login-art-col {
        position: relative;
        overflow: hidden;
        background: #2C221E;
        min-height: 100%;
    }

    .lw-art-photo {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 15%;
        display: block;
    }

    .lw-art-tint {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(28, 33, 29, 0.18) 0%, rgba(158, 71, 42, 0.14) 100%);
        pointer-events: none;
    }

    .lw-papercut-svg {
        position: absolute;
        top: 0;
        right: -2px;
        height: 100%;
        width: 155px;
        z-index: 2;
        pointer-events: none;
        display: block;
        transform: scaleX(-1);
    }

    @media (max-width: 820px) {
        .lw-login-stage {
            padding: 0 0 84px;
        }

        .lw-login-shell {
            grid-template-columns: 1fr;
            min-height: 100dvh;
        }

        .lw-login-form-col {
            padding: 32px 22px;
        }

        .lw-login-art-col {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lw-pill-input,
        .lw-pill-submit {
            transition: none;
        }
    }
</style>

<div class="lw-login-stage">
    <div class="lw-login-shell">
        <div class="lw-login-art-col" aria-hidden="true">
            <img class="lw-art-photo" src="{{ asset('assets/img/pengantin-minang.jpg') }}" alt="Rias Pengantin Adat Minang Lovelya Wedding" width="600" height="750">
            <div class="lw-art-tint"></div>
            <svg class="lw-papercut-svg" viewBox="0 0 155 600" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <filter id="lwPaperShadow" x="-30%" y="-10%" width="180%" height="120%">
                        <feDropShadow dx="6" dy="0" stdDeviation="6" flood-color="#1C201E" flood-opacity="0.22"/>
                    </filter>
                </defs>
                <!-- Layer 3 (Warm Gold/Sand) -->
                <path d="M0,0 L126,0 C94,78 148,136 108,218 C72,292 142,354 102,438 C68,508 134,556 112,600 L0,600 Z" fill="#E8D8C6" filter="url(#lwPaperShadow)"/>
                <!-- Layer 2 (Soft Cream) -->
                <path d="M0,0 L96,0 C66,86 118,148 80,232 C46,306 110,368 74,452 C44,520 102,562 82,600 L0,600 Z" fill="#F5EDE3" filter="url(#lwPaperShadow)"/>
                <!-- Layer 1 (Pure White Form Edge) -->
                <path d="M0,0 L64,0 C38,94 86,158 50,242 C18,316 78,382 44,464 C16,530 68,568 52,600 L0,600 Z" fill="#FFFFFF" filter="url(#lwPaperShadow)"/>
            </svg>
        </div>

        <div class="lw-login-form-col">
            <div class="lw-login-form-inner">
            <a href="{{ route('landing') }}" class="lw-login-brand">
                <span class="lw-login-monogram" aria-hidden="true">LW</span>
                <span class="lw-login-brand-text">Lovelya Wedding</span>
            </a>

            <h1 class="lw-login-title">Masuk ke Akun Anda</h1>
            <p class="lw-login-sub">Gunakan Nama Lengkap (Pelanggan) atau Username Staf untuk melanjutkan.</p>

            @if (session('danger') || session('error'))
                <div role="alert" style="font-size: 13.5px; border-radius: 12px; padding: 12px 16px; margin-bottom: 18px; background: #FDF2F2; border: 1px solid #F5C6CB; color: #842029; font-weight: 500;">
                    {{ session('danger') ?? session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" style="font-size: 13.5px; border-radius: 12px; padding: 12px 16px; margin-bottom: 18px; background: #FDF2F2; border: 1px solid #F5C6CB; color: #842029; font-weight: 500;">
                    @foreach ($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf
                <div class="lw-field-group">
                    <label class="lw-field-label" for="usernameInput">Username / Nama Lengkap</label>
                    <input type="text" id="usernameInput" name="username" value="{{ old('username') }}" class="lw-pill-input" required autofocus placeholder="Contoh: Nadia Putri atau admin">
                </div>

                <div class="lw-field-group">
                    <div class="lw-pw-row">
                        <label class="lw-field-label" style="margin-bottom:0;" for="passwordInput">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="lw-forgot-link">Lupa kata sandi?</a>
                    </div>
                    <div class="lw-pw-wrap">
                        <input type="password" id="passwordInput" name="password" class="lw-pill-input" required placeholder="Masukkan kata sandi">
                        <button type="button" class="lw-pw-eye" id="toggleLoginPw" aria-label="Tampilkan kata sandi">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="lw-pill-submit">Masuk ke Sistem</button>
            </form>

            <div class="lw-login-footer">
                <div>Belum punya akun pelanggan? <a href="{{ route('register') }}" class="lw-login-link">Daftar Akun Baru &rarr;</a></div>
                <div><a href="{{ route('landing') }}" class="lw-login-link">&larr; Kembali ke Beranda</a></div>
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

    var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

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

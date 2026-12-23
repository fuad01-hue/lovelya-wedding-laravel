<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Lovelya Wedding</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-color: #f8f4ef;
            color: #1f1b18;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            line-height: 1.5;
            overflow-x: hidden;
        }
        .fp-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .fp-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e4d9cc;
            border-radius: 14px;
            padding: 2.25rem;
            box-shadow: 0 12px 32px -16px rgba(45, 29, 20, 0.14);
        }
        .fp-brand {
            text-align: center;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e4d9cc;
        }
        .fp-monogram {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1.5px solid #8b3e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: #8b3e20;
            margin-bottom: 10px;
        }
        .fp-brand-name {
            margin: 0;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #1f1b18;
            line-height: 1.15;
        }
        .fp-brand-sub {
            margin: 4px 0 0;
            font-size: 0.8rem;
            color: #5c4b43;
        }
        .fp-title {
            margin: 0 0 6px;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f1b18;
            line-height: 1.2;
        }
        .fp-desc {
            margin: 0 0 20px;
            font-size: 0.88rem;
            color: #4a3b34;
        }
        .fp-field {
            margin-bottom: 14px;
        }
        .fp-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #1f1b18;
            margin-bottom: 6px;
        }
        .fp-input {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            background: #fdfaf7;
            border: 1px solid #d5cabf;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #1f1b18;
            font-family: inherit;
        }
        .fp-input:focus-visible {
            outline: 2px solid #8b3e20;
            outline-offset: 2px;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #fdfaf7 inset !important;
            -webkit-text-fill-color: #1f1b18 !important;
            border-color: #d5cabf !important;
        }
        .fp-pw-wrap {
            position: relative;
        }
        .fp-pw-wrap .fp-input {
            padding-right: 46px;
        }
        .fp-pw-eye {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border: none;
            background: transparent;
            color: #5c4b43;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
        }
        .fp-pw-eye:hover {
            color: #1f1b18;
        }
        .fp-pw-eye:focus-visible {
            outline: 2px solid #8b3e20;
            outline-offset: 1px;
        }
        .fp-alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.86rem;
            margin-bottom: 16px;
        }
        .fp-alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .fp-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }
        .fp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 44px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .fp-btn:focus-visible,
        .fp-back-link:focus-visible {
            outline: 2px solid #8b3e20;
            outline-offset: 2px;
        }
        .fp-btn-primary {
            background: #8b3e20;
            color: #ffffff;
            border: 1px solid #8b3e20;
            margin-top: 4px;
        }
        .fp-btn-primary:hover {
            background: #703118;
            border-color: #703118;
        }
        .fp-btn-wa {
            background: #ffffff;
            color: #15803d;
            border: 1px solid #15803d;
            margin-top: 10px;
        }
        .fp-btn-wa:hover {
            background: #f0fdf4;
        }
        .fp-footer {
            margin-top: 14px;
            text-align: center;
        }
        .fp-back-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #8b3e20;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
        }
        .fp-back-link:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .fp-card {
                padding: 1.75rem 1.25rem;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .fp-btn {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <main class="fp-page">
        <div class="fp-card">
            <div class="fp-brand">
                <div class="fp-monogram" aria-hidden="true">LW</div>
                <div class="fp-brand-name">Lovelya Wedding</div>
                <p class="fp-brand-sub">Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</p>
            </div>

            <h1 class="fp-title">Reset Kata Sandi</h1>
            <p class="fp-desc">Masukkan Nama Lengkap (pelanggan) atau Username (staf) beserta kata sandi baru Anda.</p>

            @if ($errors->any())
                <div class="fp-alert fp-alert-danger" role="alert">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="fp-alert fp-alert-success" role="status">
                    <div style="margin-bottom:10px;">{{ session('success') }}</div>
                    <a href="{{ route('login') }}" class="fp-btn fp-btn-primary">Masuk ke Akun Sekarang</a>
                </div>
            @else
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <div class="fp-field">
                        <label class="fp-label" for="identifierInput">Nama Lengkap / Username</label>
                        <input type="text" id="identifierInput" name="username" value="{{ old('username') }}" class="fp-input" required autofocus placeholder="Contoh: Nadia Putri atau admin">
                    </div>

                    <div class="fp-field">
                        <label class="fp-label" for="new_password">Kata Sandi Baru</label>
                        <div class="fp-pw-wrap">
                            <input type="password" id="new_password" name="new_password" class="fp-input" required minlength="6" placeholder="Minimal 6 karakter" @error('new_password') aria-invalid="true" style="border-color:#991b1b;" @enderror>
                            <button type="button" class="fp-pw-eye" data-target="new_password" aria-label="Tampilkan kata sandi baru">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="fp-field">
                        <label class="fp-label" for="new_password_confirmation">Konfirmasi Kata Sandi Baru</label>
                        <div class="fp-pw-wrap">
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="fp-input" required minlength="6" placeholder="Ulangi kata sandi baru" @error('new_password') aria-invalid="true" style="border-color:#991b1b;" @enderror>
                            <button type="button" class="fp-pw-eye" data-target="new_password_confirmation" aria-label="Tampilkan konfirmasi kata sandi baru">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="fp-btn fp-btn-primary">Simpan Kata Sandi Baru</button>
                </form>

                <a href="https://wa.me/6285178026366?text={{ rawurlencode('Halo Admin Lovelya Wedding, saya memerlukan bantuan reset kata sandi akun saya.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="fp-btn fp-btn-wa">
                    Bantuan Reset via WhatsApp Admin
                </a>
            @endif

            <div class="fp-footer">
                <a href="{{ route('login') }}" class="fp-back-link">Kembali ke Halaman Masuk</a>
            </div>
        </div>
    </main>

    <script>
    (function () {
        var toggles = document.querySelectorAll('.fp-pw-eye');
        toggles.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-target');
                var input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;
                var showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
            });
        });
    })();
    </script>
</body>
</html>

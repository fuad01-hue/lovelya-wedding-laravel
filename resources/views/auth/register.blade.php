<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pelanggan â€” Lovelya Wedding</title>
    <link rel="icon" type="image/svg+xml" href="../../assets/img/logo.svg?v=13">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #faf6f2;
            color: #261f1c;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
        }
        .page-grid {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Panel Kiri: Kartu Foto Melengkung */
        .left-showcase {
            flex: 0 0 36%;
            max-width: 480px;
            padding: 18px;
            display: flex;
        }
        .showcase-card {
            position: relative;
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(28, 33, 29, 0.12) 0%, rgba(28, 33, 29, 0.45) 48%, rgba(20, 23, 20, 0.92) 100%),
                url('{{ asset('assets/img/pengantin-jawa.jpg') }}') center top/cover no-repeat,
                linear-gradient(155deg, #2d2622 0%, #1c211d 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.25rem 2rem;
            color: #ffffff;
            box-shadow: 0 12px 32px rgba(28, 33, 29, 0.12);
        }
        .showcase-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: #f3e5ab;
            margin-bottom: 0.65rem;
        }
        .showcase-card h2 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.85rem;
            font-weight: 400;
            line-height: 1.26;
            margin: 0 0 1.25rem 0;
            color: #ffffff;
        }
        .showcase-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 0.65rem;
        }
        .showcase-list li {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.86rem;
            color: rgba(255, 255, 255, 0.92);
        }
        .check-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Panel Kanan: Topbar + Form Bersih */
        .right-panel {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            padding: 1.4rem 2.5rem 2.5rem;
        }
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            width: 100%;
            margin-bottom: 1.5rem;
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            min-height: 44px;
            text-decoration: none;
            color: #241d19;
            cursor: pointer;
            border-radius: 8px;
        }
        .brand-mark:focus-visible {
            outline: 2px solid #9e472a;
            outline-offset: 3px;
        }
        .brand-wordmark {
            font-family: 'Alex Brush', 'Georgia', serif;
            font-weight: 400;
            line-height: 1.05;
            letter-spacing: 0.015em;
            font-size: clamp(1.5rem, 2.2vw, 1.9rem);
            white-space: nowrap;
            padding-block: 2px;
            color: #241d19;
        }
        .brand-mark img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .top-login-hint {
            font-size: 0.88rem;
            color: #5e544c;
        }
        .top-login-hint a {
            color: #9e472a;
            font-weight: 700;
            text-decoration: none;
            margin-left: 3px;
        }
        .top-login-hint a:hover {
            text-decoration: underline;
        }

        .form-center {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-wrapper {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e7ddd1;
            border-radius: 18px;
            padding: 2rem 1.85rem;
            box-shadow: 0 16px 38px rgba(28, 33, 29, 0.06);
        }
        .form-wrapper h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.9rem;
            font-weight: 400;
            color: #231c18;
            margin: 0 0 0.4rem 0;
        }
        .form-subtitle {
            font-size: 0.88rem;
            color: #6e645c;
            line-height: 1.5;
            margin: 0 0 1.25rem 0;
        }

        /* Segmented Tab Toggle */
        .segmented-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #efe7df;
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 1.2rem;
        }
        .tab-btn {
            border: none;
            background: transparent;
            padding: 0.58rem 0.75rem;
            border-radius: 9px;
            font-size: 0.86rem;
            font-weight: 600;
            color: #6b6057;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            background: #ffffff;
            color: #231c18;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        /* Alert Pesan */
        .alert-err {
            background: #fdf0ed;
            border: 1px solid #eab8ad;
            color: #8f2d18;
            padding: 0.8rem 0.95rem;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .alert-err ul {
            margin: 0;
            padding-left: 1.15rem;
        }
        .alert-ok {
            background: #eef8f1;
            border: 1px solid #b5dfc2;
            color: #1c5e35;
            padding: 0.95rem 1rem;
            border-radius: 12px;
            font-size: 0.87rem;
            line-height: 1.5;
            margin-bottom: 1.1rem;
        }
        .cred-badge {
            display: inline-block;
            margin-top: 0.4rem;
            padding: 0.3rem 0.65rem;
            background: #ffffff;
            border: 1px dashed #69b384;
            border-radius: 7px;
            font-weight: 700;
            color: #164b2a;
        }
        .btn-login-now {
            display: inline-block;
            margin-top: 0.65rem;
            padding: 0.55rem 0.95rem;
            background: #1c5e35;
            color: #ffffff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Kolom Form */
        .field {
            margin-bottom: 0.95rem;
        }
        .field label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #332a25;
            margin-bottom: 0.38rem;
        }
        .field input[type="text"],
        .field input[type="password"],
        .field input[type="tel"] {
            width: 100%;
            padding: 0.78rem 0.95rem;
            border: 1px solid #dcd2c6;
            border-radius: 11px;
            background: #ffffff;
            font-size: 16px;
            color: #231c18;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .field input::placeholder {
            color: #ada399;
        }
        .field input:focus {
            outline: none;
            border-color: #9e472a;
            box-shadow: 0 0 0 3px rgba(158, 71, 42, 0.13);
        }
        .field-helper {
            display: block;
            font-size: 0.77rem;
            color: #7d7268;
            margin-top: 0.35rem;
        }

        .pw-wrap {
            position: relative;
            width: 100%;
        }
        .pw-wrap input {
            padding-right: 2.85rem !important;
        }
        .pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #8c8075;
            cursor: pointer;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }
        .pw-toggle:hover {
            color: #332a25;
        }

        .two-col-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 0.95rem;
        }
        .two-col-fields .field {
            margin-bottom: 0;
        }

        .terms-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin: 0.35rem 0 1.15rem 0;
            font-size: 0.84rem;
            color: #4a4039;
        }
        .terms-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #9e472a;
            cursor: pointer;
            flex-shrink: 0;
        }
        .terms-row span.accent-text {
            color: #9e472a;
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            padding: 0.85rem 1rem;
            background: #9e472a;
            color: #ffffff;
            border: none;
            border-radius: 11px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 6px 16px rgba(158, 71, 42, 0.22);
        }
        .btn-submit:hover {
            background: #853920;
        }
        .btn-submit:active {
            transform: scale(0.99);
        }

        .bottom-note {
            margin-top: 1.15rem;
            text-align: center;
            font-size: 0.84rem;
            color: #6b6057;
        }
        .bottom-note a {
            color: #9e472a;
            font-weight: 700;
            text-decoration: none;
        }
        .bottom-note a:hover {
            text-decoration: underline;
        }

        @media (max-width: 860px) {
            .page-grid {
                flex-direction: column;
            }
            .left-showcase {
                flex: none;
                max-width: 100%;
                padding: 12px 14px 0;
            }
            .showcase-card {
                border-radius: 16px;
                padding: 1.25rem 1.2rem;
                min-height: auto;
            }
            .showcase-card h2 {
                font-size: 1.3rem;
                margin-bottom: 0;
            }
            .showcase-list {
                display: none;
            }
            .right-panel {
                padding: 1rem 1rem 2rem;
            }
            .top-bar {
                margin-bottom: 1rem;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            .brand-mark {
                gap: 0.45rem;
            }
            .brand-wordmark {
                font-size: 1.45rem;
            }
            .top-login-hint {
                font-size: 0.8rem;
            }
            .form-wrapper {
                padding: 1.5rem 1.25rem;
                border-radius: 16px;
            }
            .form-wrapper h1 {
                font-size: 1.55rem;
            }
            .two-col-fields {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }
        }
    </style>
    <link rel="icon" type="image/svg+xml" href="../../assets/img/logo.svg?v=15">
    <link rel="shortcut icon" href="../../assets/img/logo.svg?v=15">
    <link rel="apple-touch-icon" href="../../assets/img/logo.svg?v=15">
</head>
<body>
    <div class="page-grid">
        <div class="left-showcase">
            <div class="showcase-card">
                <div class="showcase-eyebrow">Lovelya Wedding</div>
                <h2>Mulai Rencanakan Hari Bahagia Anda.</h2>
                <ul class="showcase-list">
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Cek jadwal &amp; slot waktu acara secara langsung
                    </li>
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Transparansi paket, DP, dan progres pelunasan
                    </li>
                    <li>
                        <span class="check-badge">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        Koordinasi cepat bersama tim Lovelya Wedding
                    </li>
                </ul>
            </div>
        </div>

        <div class="right-panel">
            <div class="top-bar">
                <a href="{{ url('/') }}" class="brand-mark">
                    <img src="{{ asset('assets/img/logo.svg?v=13') }}" alt="" width="34" height="34">
                    <span class="brand-wordmark">Lovelya Wedding</span>
                </a>
                <div class="top-login-hint">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                </div>
            </div>

            <div class="form-center">
                <div class="form-wrapper">
                    <h1>Buat akun pelanggan</h1>
                    <p class="form-subtitle">Daftar menggunakan Nama Lengkap Anda sebagai username untuk masuk ke portal Lovelya Wedding.</p>

                    <div class="segmented-tabs" role="tablist">
                        <button type="button" class="tab-btn {{ old('jenis_acara', 'Pernikahan') === 'Pernikahan' ? 'active' : '' }}" data-tab="Pernikahan">Pernikahan</button>
                        <button type="button" class="tab-btn {{ old('jenis_acara') === 'Acara lain' ? 'active' : '' }}" data-tab="Acara lain">Acara lain</button>
                    </div>

                    @if ($errors->any())
                        <div class="alert-err">
                            <ul>
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert-ok">
                            <div>{{ session('success') }}</div>
                            <br>
                            <a href="{{ route('login') }}" class="btn-login-now">Masuk ke Akun Sekarang &rarr;</a>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.post') }}" autocomplete="off">
                        @csrf
                        <input type="hidden" name="jenis_acara" id="jenis_acara" value="{{ old('jenis_acara', 'Pernikahan') }}">

                        <div class="field">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Contoh: Nadia Putri" value="{{ old('nama_lengkap') }}" required>
                            <span class="field-helper">Nama lengkap ini sekaligus digunakan sebagai username saat masuk.</span>
                        </div>

                        <div class="field">
                            <label for="password">Password</label>
                            <div class="pw-wrap">
                                <input type="password" id="password" name="password" placeholder="Buat password (minimal 6 karakter)" required>
                                <button type="button" class="pw-toggle" id="togglePw" aria-label="Tampilkan password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="field">
                            <label for="no_hp">Nomor WhatsApp (Opsional)</label>
                            <input type="tel" id="no_hp" name="no_hp" placeholder="6281234567890" value="{{ old('no_hp') }}">
                            <span class="field-helper">Awalan 0 otomatis diganti 62.</span>
                        </div>

                        @php $isAcaraLain = old('jenis_acara') === 'Acara lain'; @endphp
                        <div class="two-col-fields">
                            <div class="field">
                                <label for="panggilan_wanita" id="label_kiri">{{ $isAcaraLain ? 'Jenis acara' : 'Nama panggilan wanita' }}</label>
                                <input type="text" id="panggilan_wanita" name="panggilan_wanita" placeholder="{{ $isAcaraLain ? 'Lamaran / Wisuda' : 'Adinda' }}" value="{{ old('panggilan_wanita') }}">
                            </div>
                            <div class="field">
                                <label for="panggilan_pria" id="label_kanan">{{ $isAcaraLain ? 'Perkiraan lokasi' : 'Nama panggilan pria' }}</label>
                                <input type="text" id="panggilan_pria" name="panggilan_pria" placeholder="{{ $isAcaraLain ? 'Gedung / Rumah' : 'Rizky' }}" value="{{ old('panggilan_pria') }}">
                            </div>
                        </div>

                        <label class="terms-row">
                            <input type="checkbox" name="setuju" required checked>
                            <span>Saya menyetujui <span class="accent-text">syarat penggunaan</span> layanan</span>
                        </label>
                        <p style="margin:-6px 0 14px; font-size:0.78rem; color:#5e544c; line-height:1.45;">
                            Metode bayar: Transfer Bank, QRIS (nominal kecil), atau Tunai di studio. DP minimal 30% dalam 24 jam (jadwal belum terkunci sebelum DP diterima), pelunasan maksimal H-2 acara. Pembatalan setelah DP hanya melalui keputusan Owner. Konfirmasi bukti bayar ke WA <a href="https://wa.me/6285178026366" target="_blank" rel="noopener noreferrer" style="color:#135E32; font-weight:600;">+62 851-7802-6366</a>.
                        </p>

                        <button type="submit" class="btn-submit">Buat akun pelanggan</button>
                    </form>

                    <div class="bottom-note">
                        Staf internal atau admin? <a href="{{ route('login') }}">Masuk ke Workspace</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var pwInput = document.getElementById('password');
            var togglePw = document.getElementById('togglePw');
            var eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            var eyeOff  = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

            if (pwInput && togglePw) {
                togglePw.addEventListener('click', function () {
                    var isHidden = pwInput.type === 'password';
                    pwInput.type = isHidden ? 'text' : 'password';
                    togglePw.innerHTML = isHidden ? eyeOff : eyeOpen;
                    togglePw.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            var waInput = document.getElementById('no_hp');
            if (waInput) {
                waInput.addEventListener('input', function () {
                    var val = this.value.replace(/[^0-9]/g, '');
                    if (val.startsWith('0')) {
                        val = '62' + val.substring(1);
                    }
                    this.value = val;
                });
            }

            var tabBtns = document.querySelectorAll('.tab-btn');
            var jenisInput = document.getElementById('jenis_acara');
            var labelKiri = document.getElementById('label_kiri');
            var labelKanan = document.getElementById('label_kanan');
            var inputKiri = document.getElementById('panggilan_wanita');
            var inputKanan = document.getElementById('panggilan_pria');

            tabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    tabBtns.forEach(function (b) { b.classList.remove('active'); });
                    this.classList.add('active');
                    var val = this.getAttribute('data-tab');
                    jenisInput.value = val;

                    if (val === 'Acara lain') {
                        labelKiri.textContent = 'Jenis acara';
                        inputKiri.placeholder = 'Lamaran / Wisuda';
                        labelKanan.textContent = 'Perkiraan lokasi';
                        inputKanan.placeholder = 'Gedung / Rumah';
                    } else {
                        labelKiri.textContent = 'Nama panggilan wanita';
                        inputKiri.placeholder = 'Adinda';
                        labelKanan.textContent = 'Nama panggilan pria';
                        inputKanan.placeholder = 'Rizky';
                    }
                });
            });
        })();
    </script>
@include('layouts.whatsapp_float')
</body>
</html>

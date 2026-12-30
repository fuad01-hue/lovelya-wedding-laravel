<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <title>@yield('title', 'Lovelya Wedding')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cormorant+Garamond:wght@600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/atelier.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <style>
        html {
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }
        body {
            font-family: 'Roboto', system-ui, -apple-system, sans-serif;
            background-color: #FAF7F2;
            color: #2C221E;
            margin: 0;
        }
        h1, h2, h3, .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .lw-navbar {
            width: 100%;
            background: #FFFFFF;
            border-bottom: 1px solid #E8DFD5;
            box-shadow: 0 2px 10px rgba(44, 34, 30, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .lw-navbar-inner {
            width: 100%;
            max-width: 1640px;
            box-sizing: border-box;
            margin: 0 auto;
            padding: 10px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .lw-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: #2C221E;
            min-height: 44px;
            cursor: pointer;
            border-radius: 8px;
        }
        .lw-brand:focus-visible {
            outline: 2px solid #9e472a;
            outline-offset: 3px;
        }
        .lw-brand img {
            height: 36px;
            width: 36px;
            flex-shrink: 0;
        }
        .brand-wordmark {
            font-family: 'Alex Brush', 'Georgia', serif;
            font-weight: 400;
            line-height: 1.05;
            letter-spacing: 0.015em;
            font-size: clamp(1.5rem, 2.2vw, 1.9rem);
            white-space: nowrap;
            padding-block: 2px;
            color: #2C221E;
        }
        .lw-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .lw-nav-link {
            text-decoration: none;
            color: #4A3B34;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            transition: background 0.15s;
        }
        .lw-nav-link:hover, .lw-nav-link.active {
            background: #F4EDE4;
            color: #2C221E;
        }
        .lw-user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .lw-user-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: #2C221E;
        }
        .lw-btn-logout {
            background: #9e472a;
            color: #FFFFFF;
            border: none;
            border-radius: 9999px;
            padding: 0 20px;
            min-height: 44px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .lw-btn-logout:hover {
            background: #843920;
        }
        input[data-rupiah] {
            font-variant-numeric: tabular-nums;
        }
        .lw-btn-logout:focus-visible {
            outline: 2px solid #9e472a;
            outline-offset: 2px;
        }
        .lw-flash {
            width: 100%;
            max-width: 1640px;
            box-sizing: border-box;
            margin: 16px auto 0;
            padding: 0 48px;
        }
        .lw-alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.92rem;
            margin-bottom: 12px;
        }
        .lw-alert-success { background: #E7F5EC; color: #14532D; border: 1px solid #BBF7D0; }
        .lw-alert-danger  { background: #FEE2E2; color: #7F1D1D; border: 1px solid #FECACA; }
        .lw-alert-warning { background: #FEF3C7; color: #78350F; border: 1px solid #FDE68A; }
        .lw-alert-info    { background: #E0F2FE; color: #0C4A6E; border: 1px solid #BAE6FD; }
        @media (max-width: 768px) {
            .lw-navbar-inner {
                padding: 8px 14px;
                gap: 8px;
            }
            .lw-flash {
                padding: 0 14px;
            }
            .lw-user-area {
                width: 100%;
                justify-content: space-between;
                border-top: 1px solid #F0E8DF;
                padding-top: 8px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <header class="lw-navbar">
        <div class="lw-navbar-inner">
            <a href="{{ url('/') }}" class="lw-brand">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="" width="36" height="36">
                <span class="brand-wordmark">Lovelya Wedding</span>
            </a>

            @if(!Auth::user()->isCustomer())
            <nav class="lw-nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}" class="lw-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                @if(Auth::user()->hasRole(['Administrator', 'Admin', 'Pemilik', 'Owner', 'Kasir']))
                    <a href="{{ route('pesanan.index') }}" class="lw-nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pesanan</a>
                    <a href="{{ route('pembayaran.index') }}" class="lw-nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">Pembayaran</a>
                    <a href="{{ route('master.index') }}" class="lw-nav-link {{ request()->routeIs('master.*') ? 'active' : '' }}">Master</a>
                @endif
                @if(Auth::user()->hasRole(['Pemilik', 'Owner']))
                    <a href="{{ route('laporan.index') }}" class="lw-nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan</a>
                @endif
                @if(Auth::user()->hasRole(['Administrator', 'Admin', 'Pemilik', 'Owner', 'Tim Lapangan', 'MUA', 'Dekorasi']))
                    <a href="{{ route('inventaris.index') }}" class="lw-nav-link {{ request()->routeIs('inventaris.*') ? 'active' : '' }}">Inventaris</a>
                @endif
                @if(Auth::user()->hasRole(['Administrator', 'Admin', 'Pemilik', 'Owner']))
                    <a href="{{ route('pengguna.index') }}" class="lw-nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">Pengguna</a>
                @endif
                @if(Auth::user()->hasRole(['Tim Lapangan', 'MUA', 'Dekorasi']))
                    <a href="{{ route('jadwal.tim') }}" class="lw-nav-link {{ request()->routeIs('jadwal.tim') ? 'active' : '' }}">Jadwal Tim</a>
                @endif
            </nav>
            @endif

            <div class="lw-user-area">
                <span class="lw-user-name">{{ Auth::user()->nama_lengkap }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="lw-btn-logout">Keluar Sesi</button>
                </form>
            </div>
        </div>
    </header>
    @endauth

    <div class="lw-flash">
        @foreach (['success', 'danger', 'warning', 'info'] as $msgType)
            @if (session($msgType))
                <div class="lw-alert lw-alert-{{ $msgType }}" role="alert">
                    {{ session($msgType) }}
                </div>
            @endif
        @endforeach
        @if ($errors->any())
            <div class="lw-alert lw-alert-danger" role="alert">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main>
        @yield('content')
    </main>

    @if(!Auth::check() || Auth::user()->isCustomer())
        @include('layouts.whatsapp_float')
    @endif
    <script src="{{ asset('assets/js/responsive.js') }}"></script>
    <script>
    (function () {
        function cleanDigits(raw) {
            var d = String(raw || '').replace(/\D+/g, '');
            if (d === '') return '';
            var stripped = d.replace(/^0+/, '');
            return stripped === '' ? '0' : stripped;
        }

        function formatThousands(digits) {
            if (digits === '') return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function countDigitsBefore(str, pos) {
            return str.slice(0, pos).replace(/\D+/g, '').length;
        }

        function posForDigitIndex(formatted, idx) {
            if (idx <= 0) return 0;
            var seen = 0;
            for (var i = 0; i < formatted.length; i++) {
                if (/\d/.test(formatted.charAt(i))) {
                    seen++;
                    if (seen >= idx) return i + 1;
                }
            }
            return formatted.length;
        }

        function applyFormat(input, caretDigitIdx) {
            if (!input) return;
            var digits = cleanDigits(input.value);
            var formatted = formatThousands(digits);
            input.value = formatted;
            if (typeof caretDigitIdx === 'number' && typeof input.setSelectionRange === 'function') {
                var pos = posForDigitIndex(formatted, caretDigitIdx);
                input.setSelectionRange(pos, pos);
            }
        }

        window.formatRupiahInput = function (input) {
            applyFormat(input);
        };

        document.addEventListener('keydown', function (e) {
            var el = e.target;
            if (!el || el.tagName !== 'INPUT' || !el.hasAttribute('data-rupiah')) return;
            var start = el.selectionStart;
            var end = el.selectionEnd;
            if (start !== end || start === null) return;

            if (e.key === 'Backspace' && start > 0 && el.value.charAt(start - 1) === '.') {
                e.preventDefault();
                var idxBefore = countDigitsBefore(el.value, start - 1);
                var digits = cleanDigits(el.value);
                if (idxBefore > 0) {
                    el.value = digits.slice(0, idxBefore - 1) + digits.slice(idxBefore);
                    applyFormat(el, idxBefore - 1);
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            } else if (e.key === 'Delete' && start < el.value.length && el.value.charAt(start) === '.') {
                e.preventDefault();
                var idxAt = countDigitsBefore(el.value, start);
                var digitsDel = cleanDigits(el.value);
                if (idxAt < digitsDel.length) {
                    el.value = digitsDel.slice(0, idxAt) + digitsDel.slice(idxAt + 1);
                    applyFormat(el, idxAt);
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
        }, true);

        document.addEventListener('input', function (e) {
            if (e.isComposing) return;
            var el = e.target;
            if (!el || el.tagName !== 'INPUT' || !el.hasAttribute('data-rupiah')) return;
            var raw = el.value;
            var caret = el.selectionStart !== null ? el.selectionStart : raw.length;
            var beforeCaret = raw.slice(0, caret).replace(/\D+/g, '');
            var allDigits = raw.replace(/\D+/g, '');
            var leadingZerosRemoved = 0;
            if (allDigits !== '') {
                var stripped = allDigits.replace(/^0+/, '');
                leadingZerosRemoved = allDigits.length - (stripped === '' ? 1 : stripped.length);
            }
            var targetIdx = Math.max(0, beforeCaret.length - leadingZerosRemoved);
            applyFormat(el, targetIdx);
        }, true);

        function initAll() {
            var inputs = document.querySelectorAll('input[data-rupiah]');
            inputs.forEach(function (inp) {
                if (inp.value !== '') {
                    applyFormat(inp);
                }
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAll);
        } else {
            initAll();
        }
    })();
    </script>
    @stack('scripts')
</body>
</html>

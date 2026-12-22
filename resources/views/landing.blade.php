@php
$services = [
    [
        'kategori' => 'Pelaminan',
        'nama' => 'Pelaminan Sedang (Ukuran 5 Meter)',
        'harga' => 'Rp 10.000.000',
        'deskripsi' => 'Dekorasi pelaminan ukuran 5 meter dengan tata bunga dan pencahayaan rapi untuk gedung maupun rumah.',
        'foto' => 'assets/img/pelaminan-sedang.png',
    ],
    [
        'kategori' => 'Pelaminan',
        'nama' => 'Pelaminan Tinggi',
        'harga' => 'Rp 25.000.000 - Rp 30.000.000',
        'deskripsi' => 'Pelaminan megah berstruktur tinggi dengan detail dekorasi eksklusif untuk resepsi skala besar.',
        'foto' => 'assets/img/pelaminan-tinggi.png',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Wedding',
        'harga' => 'Rp 3.500.000',
        'deskripsi' => 'Tata rias dan busana pengantin lengkap untuk hari resepsi dengan sentuhan adat maupun modern.',
        'foto' => 'assets/img/pengantin-minang.jpg',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Unduh Mantu',
        'harga' => 'Rp 3.000.000',
        'deskripsi' => 'Paket rias dan busana pengantin untuk acara ngunduh mantu yang tetap anggun dan tahan lama.',
        'foto' => 'assets/img/unduh-mantu.jpg',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Rias Akad Nikah',
        'harga' => 'Rp 2.000.000',
        'deskripsi' => 'Rias pengantin khusus prosesi akad nikah yang lembut, rapi, dan nyaman sepanjang acara.',
        'foto' => 'assets/img/pengantin-jawa.jpg',
    ],
    [
        'kategori' => 'Rias & Makeup',
        'nama' => 'Makeup Wisuda',
        'harga' => 'Rp 300.000',
        'deskripsi' => 'Makeup wisuda natural hingga glam ringan yang tahan lama untuk momen kelulusan.',
        'foto' => 'assets/img/makeup-wisuda-standard.png',
    ],
    [
        'kategori' => 'Dekorasi Tambahan',
        'nama' => 'Dekor Photobooth Wedding & Tunangan',
        'harga' => 'Rp 1.000.000',
        'deskripsi' => 'Area photobooth tematik untuk tamu undangan di acara pernikahan maupun pertunangan.',
        'foto' => 'assets/img/photobooth-wedding.jpg',
    ],
    [
        'kategori' => 'Paket Bundling',
        'nama' => 'Paket Akad Nikah Intimate (All-In)',
        'harga' => 'Rp 6.500.000',
        'deskripsi' => 'Paket lengkap prosesi sakral: Rias Akad Nikah pengantin, dekorasi backdrop akad minimalis bunga segar/artificial, meja akad, dan sudut photobooth estetik.',
        'foto' => 'images/paket-akad-intimate.jpg',
        'label_foto' => 'Intimate Akad',
    ],
];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo.svg?v=15') }}">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.svg?v=15') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo.svg?v=15') }}">
    <title>Lovelya Wedding - Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #faf6f2;
            --bg-surface: #ffffff;
            --ink-dark: #1c211d;
            --ink-muted: #5a554f;
            --terracotta: #9e472a;
            --terracotta-dark: #843920;
            --gold: #d6ae66;
            --border-soft: #eadfd5;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
        }
        body {
            margin: 0;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-cream);
            color: var(--ink-dark);
            line-height: 1.6;
        }
        a {
            color: inherit;
        }
        .container {
            width: 100%;
            max-width: 1640px;
            margin: 0 auto;
            padding: 0 48px;
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(250, 246, 242, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e7ddd1;
        }
        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 72px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            min-height: 44px;
            text-decoration: none;
            color: var(--ink-dark);
            white-space: nowrap;
            cursor: pointer;
            border-radius: 8px;
        }
        .brand:focus-visible {
            outline: 2px solid var(--terracotta);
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
            color: var(--ink-dark);
        }
        .brand img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--gold);
            flex-shrink: 0;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink-dark);
            transition: color 0.2s ease;
        }
        .nav-links a:hover {
            color: var(--terracotta);
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        .nav-actions .btn {
            white-space: nowrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }
        .btn-outline {
            background: transparent;
            border-color: var(--ink-dark);
            color: var(--ink-dark);
        }
        .btn-outline:hover {
            background: var(--ink-dark);
            color: #ffffff;
        }
        .nav-actions .btn-outline {
            background: #E4D8C7;
            border-color: #BAAB99;
            color: #1C211D;
        }
        .nav-actions .btn-outline:hover {
            background: #D8C9B4;
            border-color: #948472;
            color: #1C211D;
        }
        .nav-actions .btn-outline:active {
            background: #CCB9A0;
            border-color: #756555;
            color: #1C211D;
        }
        .nav-actions .btn-outline:focus-visible {
            outline: 2px solid var(--terracotta);
            outline-offset: 2px;
        }
        .btn-primary {
            background: var(--terracotta);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: var(--terracotta-dark);
        }
        .btn-gold {
            background: var(--gold);
            color: var(--ink-dark);
        }
        .btn-gold:hover {
            filter: brightness(0.95);
        }

        /* Hero */
        .hero {
            padding: 96px 0 104px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 72px;
            align-items: center;
        }
        .hero-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(214, 174, 102, 0.2);
            border: 1px solid var(--gold);
            color: var(--ink-dark);
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .hero h1 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(3.1rem, 5.4vw, 5.2rem);
            line-height: 1.06;
            letter-spacing: -0.02em;
            margin: 0 0 22px;
            color: var(--ink-dark);
        }
        .hero p {
            font-size: clamp(1.2rem, 1.7vw, 1.45rem);
            line-height: 1.65;
            color: var(--ink-muted);
            margin: 0 0 36px;
            max-width: 56ch;
        }
        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .hero-frame {
            position: relative;
            padding: 12px;
            background: var(--bg-surface);
            border-radius: 24px;
            border: 2px solid var(--gold);
            box-shadow: 0 20px 44px rgba(28, 33, 29, 0.12);
        }
        .hero-frame img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center top;
            border-radius: 16px;
        }

        /* Section Common */
        .section {
            padding: 64px 0;
        }
        .section-alt {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
        }
        .section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 36px;
        }
        .section-header h2 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(1.75rem, 3vw, 2.75rem);
            line-height: 1.18;
            letter-spacing: -0.015em;
            margin: 0 0 10px;
            color: var(--ink-dark);
        }
        .section-header p {
            margin: 0 auto;
            color: var(--ink-muted);
            font-size: clamp(1rem, 1.3vw, 1.125rem);
            line-height: 1.6;
            max-width: 62ch;
            text-wrap: balance;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .filter-btn {
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: var(--bg-surface);
            color: var(--ink-dark);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-btn.active,
        .filter-btn:hover {
            background: var(--terracotta);
            border-color: var(--terracotta);
            color: #ffffff;
        }

        /* Service Cards */
        .services-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 20px;
            padding: 8px 0 16px;
        }
        .service-card {
            box-sizing: border-box;
            flex: 0 0 calc((100% - 40px) / 3);
            background: var(--bg-surface);
            border: 1px solid rgba(58, 42, 28, 0.08);
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 16px 34px -12px rgba(58, 42, 28, 0.18), 0 5px 12px -3px rgba(58, 42, 28, 0.08);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
        }
        .service-card.is-hidden {
            display: none;
        }
        .service-media {
            overflow: hidden;
            border-radius: 18px 18px 0 0;
            background: var(--bg-cream);
        }
        .service-thumb {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .service-thumb.pos-portrait {
            object-position: center 15%;
        }
        .service-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .service-cat {
            display: inline-block;
            align-self: flex-start;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--terracotta);
            background: rgba(158, 71, 42, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .service-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 6px;
            color: var(--ink-dark);
        }
        .service-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--terracotta);
            margin-bottom: 10px;
        }
        .service-desc {
            font-size: 14px;
            color: var(--ink-muted);
            margin: 0 0 18px;
            flex: 1;
        }
        .service-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
        }
        .service-actions .btn {
            flex: 1;
            padding: 9px 12px;
            font-size: 13px;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            padding: 8px 0 16px;
        }
        .gallery-card {
            background: var(--bg-surface);
            border: 1px solid rgba(58, 42, 28, 0.08);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 34px -12px rgba(58, 42, 28, 0.18), 0 5px 12px -3px rgba(58, 42, 28, 0.08);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
        }
        .gallery-media {
            overflow: hidden;
            border-radius: 18px 18px 0 0;
        }
        .gallery-media img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            object-position: center 15%;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (hover: hover) {
            .service-card:hover,
            .gallery-card:hover {
                transform: translateY(-6px);
                border-color: rgba(58, 42, 28, 0.15);
                box-shadow: 0 26px 50px -14px rgba(58, 42, 28, 0.25), 0 10px 20px -6px rgba(58, 42, 28, 0.10);
            }
            .service-card:hover .service-thumb,
            .gallery-card:hover .gallery-media img {
                transform: scale(1.035);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .service-card,
            .service-thumb,
            .gallery-card,
            .gallery-media img {
                transition: none;
            }
            .service-card:hover,
            .service-card:hover .service-thumb,
            .gallery-card:hover,
            .gallery-card:hover .gallery-media img {
                transform: none;
            }
        }
        .gallery-caption {
            padding: 16px 20px;
        }
        .gallery-caption h3 {
            margin: 0 0 4px;
            font-size: 17px;
        }
        .gallery-caption p {
            margin: 0;
            font-size: 14px;
            color: var(--ink-muted);
        }
        .gallery-cta {
            text-align: center;
            margin-top: 28px;
        }
        .gallery-cta .btn-ig-portfolio {
            background: #E4D8C7;
            border: 1px solid #BAAB99;
            color: #1C211D;
            min-height: 44px;
            max-width: 100%;
            padding: 11px 22px;
            text-align: center;
            line-height: 1.4;
            white-space: normal;
            cursor: pointer;
        }
        .gallery-cta .btn-ig-portfolio:hover {
            background: #D8C9B4;
            border-color: #948472;
            color: #1C211D;
        }
        .gallery-cta .btn-ig-portfolio:active {
            background: #CCB9A0;
            border-color: #756555;
            color: #1C211D;
        }
        .gallery-cta .btn-ig-portfolio:focus-visible {
            outline: 2px solid var(--terracotta);
            outline-offset: 3px;
        }

        /* Steps */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .step-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 24px;
        }
        .step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--ink-dark);
            color: var(--gold);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .step-card h3 {
            margin: 0 0 8px;
            font-size: 17px;
        }
        .step-card p {
            margin: 0;
            font-size: 14px;
            color: var(--ink-muted);
        }

        /* Footer */
        .footer {
            background: var(--ink-dark);
            color: #f5efe8;
            padding: 44px 0 2.75rem;
        }
        .footer-grid {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            justify-content: space-between;
            gap: 32px;
        }
        .footer-brand {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .footer h3 {
            margin: 0 0 6px;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 26px;
            color: var(--gold);
        }
        .footer p {
            margin: 0;
            color: #d6cec4;
            font-size: 14px;
        }
        .footer-address {
            font-style: normal;
            max-width: 34rem;
            line-height: 1.55;
            color: #dcd6ca;
            font-size: 14px;
            margin: 2px 0 0;
            overflow-wrap: break-word;
        }
        .footer-links {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
            font-size: 14px;
        }
        .footer-links a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #f5efe8;
            text-decoration: none;
            cursor: pointer;
            border-radius: 6px;
            transition: color 0.2s ease;
        }
        .footer-links a:hover {
            color: var(--gold);
        }
        .footer-links a:focus-visible {
            outline: 2px solid #d8b872;
            outline-offset: 3px;
        }
        .footer-copy {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 13px;
            color: #b7afa5;
        }

        @media (max-width: 1023px) {
            .service-card {
                flex: 0 0 calc((100% - 20px) / 2);
            }
        }
        @media (max-width: 960px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .navbar-inner {
                min-height: auto;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem;
                padding: 0.65rem 0.9rem;
            }
            .brand {
                gap: 0.45rem;
                font-size: 0.98rem;
                white-space: nowrap;
            }
            .brand img {
                width: 36px;
                height: 36px;
            }
            .nav-actions {
                gap: 0.35rem;
                flex-shrink: 0;
            }
            .nav-actions .btn {
                white-space: nowrap !important;
                padding: 0.42rem 0.72rem;
                font-size: 0.78rem;
                border-radius: 999px;
                gap: 0.35rem;
            }
            .hero {
                padding: 1.35rem 1rem 1.75rem 1rem;
            }
            .hero .container {
                padding: 0;
            }
            .hero-badge {
                font-size: 0.66rem;
                padding: 0.35rem 0.75rem;
                margin-bottom: 12px;
            }
            .hero-frame {
                padding: 6px;
            }
            .hero-frame img {
                width: 100%;
                aspect-ratio: 4 / 3;
                object-fit: cover;
                object-position: center 15%;
            }
            .section {
                padding: 44px 0;
            }
            .filter-tabs {
                justify-content: flex-start;
                flex-wrap: nowrap;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 4px;
            }
            .filter-tabs::-webkit-scrollbar {
                display: none;
            }
            .filter-btn {
                white-space: nowrap;
                flex-shrink: 0;
            }
            .gallery-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }
            .footer {
                padding-bottom: 5.5rem;
            }
        }
        @media (max-width: 767px) {
            .service-card {
                flex: 0 0 100%;
            }
            .footer-grid {
                flex-direction: column;
                gap: 18px;
            }
        }
        @media (max-width: 480px) {
            .hero-cta {
                display: grid;
                grid-template-columns: 1fr;
                gap: 0.6rem;
                width: 100%;
            }
            .hero-cta .btn {
                width: 100%;
            }
        }
        @media (max-width: 420px) {
            .brand {
                gap: 0.45rem;
            }
            .brand-wordmark {
                font-size: 1.45rem;
            }
            .nav-actions .btn {
                padding: 0.38rem 0.62rem;
                font-size: 0.74rem;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="" width="38" height="38">
                <span class="brand-wordmark">Lovelya Wedding</span>
            </a>
            <ul class="nav-links">
                <li><a href="#layanan">Layanan &amp; Harga</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#alur">Alur Booking</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar Akun</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <h1>Wujudkan Hari Bahagia yang Anggun &amp; Tertata</h1>
                    <p>Lovelya Wedding melayani Wedding Organizer, Rias Pengantin adat maupun modern, serta Dekorasi Pelaminan dengan jadwal terkelola dan harga transparan.</p>
                    <div class="hero-cta">
                        <a href="#layanan" class="btn btn-primary">Lihat Paket &amp; Harga</a>
                        <a href="{{ route('register') }}" class="btn btn-gold">Booking Sekarang</a>
                    </div>
                </div>
                <div class="hero-frame">
                    <img src="{{ asset('assets/img/pengantin-minang.jpg') }}" alt="Rias Pengantin Adat Minang Lovelya Wedding" width="600" height="450" fetchpriority="high">
                </div>
            </div>
        </section>

        <section id="layanan" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <h2>Katalog Layanan &amp; Harga Resmi</h2>
                    <p>Pilih paket pelaminan, rias pengantin, atau dekorasi tambahan sesuai kebutuhan acara Anda.</p>
                </div>

                <div class="filter-tabs" role="tablist" aria-label="Filter kategori layanan">
                    <button type="button" class="filter-btn active" data-filter="Semua">Semua</button>
                    <button type="button" class="filter-btn" data-filter="Pelaminan">Pelaminan</button>
                    <button type="button" class="filter-btn" data-filter="Rias &amp; Makeup">Rias &amp; Makeup</button>
                    <button type="button" class="filter-btn" data-filter="Dekorasi Tambahan">Dekorasi Tambahan</button>
                    <button type="button" class="filter-btn" data-filter="Paket Bundling">Paket Bundling</button>
                </div>

                <div class="services-grid">
                    @foreach ($services as $item)
                        <article class="service-card" data-category="{{ $item['kategori'] }}">
                            @if ($item['foto'] !== '' && file_exists(public_path($item['foto'])))
                                <div class="service-media">
                                    <img class="service-thumb {{ $item['kategori'] === 'Rias & Makeup' ? 'pos-portrait' : '' }}" src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" width="400" height="240" loading="lazy">
                                </div>
                            @endif
                            <div class="service-body">
                                <span class="service-cat">{{ $item['kategori'] }}</span>
                                <h3 class="service-title">{{ $item['nama'] }}</h3>
                                <div class="service-price">{{ $item['harga'] }}</div>
                                <p class="service-desc">{{ $item['deskripsi'] }}</p>
                                <div class="service-actions">
                                    <a href="{{ route('login') }}" class="btn btn-primary">Pesan Layanan</a>
                                    <a href="https://wa.me/6285178026366?text={{ rawurlencode('Halo Lovelya Wedding, saya ingin bertanya tentang ' . $item['nama'] . '.') }}" class="btn btn-outline" target="_blank" rel="noopener">Tanya WA</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="galeri" class="section">
            <div class="container">
                <div class="section-header">
                    <h2>Galeri Portofolio Rias &amp; Busana</h2>
                    <p>Cuplikan hasil rias dan busana pengantin adat oleh tim Lovelya Wedding.</p>
                </div>

                <div class="gallery-grid">
                    <div class="gallery-card">
                        <div class="gallery-media">
                            <img src="assets/img/pengantin-minang.jpg" alt="Portofolio Rias Pengantin Adat Minang">
                        </div>
                        <div class="gallery-caption">
                            <h3>Adat Minang — Rias Wedding</h3>
                            <p>Busana dan suntiang adat Minang dengan tata rias pengantin yang tegas dan elegan.</p>
                        </div>
                    </div>
                    <div class="gallery-card">
                        <div class="gallery-media">
                            <img src="assets/img/pengantin-jawa.jpg" alt="Portofolio Rias Pengantin Adat Jawa">
                        </div>
                        <div class="gallery-caption">
                            <h3>Adat Jawa — Rias Akad Nikah</h3>
                            <p>Rias pengantin adat Jawa yang lembut dan sakral untuk prosesi akad nikah.</p>
                        </div>
                    </div>
                </div>

                <div class="gallery-cta">
                    <a href="https://instagram.com/lovelya_rias_pengantin" target="_blank" rel="noopener" class="btn btn-ig-portfolio">Lihat Portofolio di Instagram @lovelya_rias_pengantin</a>
                </div>
            </div>
        </section>

        <section id="alur" class="section section-alt">
            <div class="container">
                <div class="section-header">
                    <h2>Alur Pemesanan Singkat</h2>
                    <p>Tiga langkah mudah untuk mengunci jadwal acara Anda bersama Lovelya Wedding.</p>
                </div>
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h3>Daftar / Masuk Akun</h3>
                        <p>Buat akun pelanggan baru atau masuk ke akun Anda untuk mulai memesan layanan.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h3>Pilih Paket &amp; Cek Tanggal</h3>
                        <p>Tentukan paket pelaminan atau rias yang diinginkan lalu periksa ketersediaan tanggal acara.</p>
                    </div>
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h3>Konfirmasi &amp; Kunci Jadwal</h3>
                        <p>Kirim pesanan dan lakukan konfirmasi agar jadwal acara Anda resmi terkunci di sistem.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div>
                        <h3>Lovelya Wedding</h3>
                        <p>Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</p>
                    </div>
                    <address class="footer-address">
                        Jl. Medan - Banda Aceh, Blang Crum, Kec. Muara Dua, Kota Lhokseumawe, Aceh 24355
                    </address>
                </div>
                <div class="footer-links">
                    <a href="https://wa.me/6285178026366" target="_blank" rel="noopener noreferrer">WhatsApp 1: +62 851-7802-6366</a>
                    {{-- // TODO: Konfirmasi apakah nomor telepon Google Maps (+62 852-6042-4317) ini aktif di WhatsApp --}}
                    <a href="https://wa.me/6285178026366" target="_blank" rel="noopener noreferrer">WhatsApp 2: +62 852-6042-4317</a>
                    <a href="https://www.instagram.com/lovelya_rias_pengantin" target="_blank" rel="noopener noreferrer">Instagram: @lovelya_rias_pengantin</a>
                </div>
            </div>
            <div class="footer-copy">
                &copy; {{ date('Y') }} Lovelya Wedding. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var buttons = document.querySelectorAll('.filter-btn');
            var cards = document.querySelectorAll('.service-card');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.getAttribute('data-filter');
                    buttons.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    cards.forEach(function (card) {
                        var cat = card.getAttribute('data-category');
                        if (filter === 'Semua' || cat === filter) {
                            card.classList.remove('is-hidden');
                        } else {
                            card.classList.add('is-hidden');
                        }
                    });
                });
            });
        })();
    </script>

    @include('layouts.whatsapp_float')
</body>
</html>

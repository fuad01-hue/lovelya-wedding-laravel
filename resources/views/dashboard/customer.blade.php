@php
    $namaLengkap = trim((string) ($user->nama_lengkap ?? $user->username ?? 'Pelanggan'));
    $namaDepan = explode(' ', $namaLengkap)[0] ?: $namaLengkap;
    $hasRiwayat = isset($riwayatPesanan) && $riwayatPesanan->isNotEmpty();
    $imgMap = [
        1 => asset('assets/img/pelaminan-sedang.png'),
        2 => asset('assets/img/pelaminan-tinggi.png'),
        3 => asset('assets/img/pengantin-jawa.jpg'),
        4 => asset('assets/img/unduh-mantu.jpg'),
        5 => asset('assets/img/pengantin-minang.jpg'),
        6 => asset('assets/img/makeup-wisuda-standard.png'),
        7 => asset('assets/img/photobooth-wedding.jpg'),
        8 => asset('images/paket-akad-intimate.jpg'),
    ];
    $jumlahPaket = count($paketList);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Layanan - Lovelya Wedding</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo.svg?v=15') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #faf6f2;
            --bg-surface: #ffffff;
            --ink-dark: #1c211d;
            --ink-muted: #5a554f;
            --terracotta: #8b3e20;
            --terracotta-hover: #703118;
            --terracotta-active: #5b2612;
            --gold: #d6ae66;
            --border-soft: #eadfd5;
            --footer-bg: #1e201d;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-cream);
            color: var(--ink-dark);
            line-height: 1.6;
        }
        h1, h2, h3, .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        /* Navbar Sticky */
        .cust-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: rgba(250, 246, 242, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e7ddd1;
        }
        .cust-navbar-inner {
            width: 100%;
            max-width: 1640px;
            margin: 0 auto;
            padding: 10px 48px;
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .cust-brand {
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
        .cust-brand img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--gold);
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
            color: var(--ink-dark);
        }
        .cust-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }
        .cust-nav-links a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 14px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink-dark);
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .cust-nav-links a:hover {
            background: rgba(139, 62, 32, 0.08);
            color: var(--terracotta);
        }
        .cust-user-area {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .cust-user-name {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink-dark);
            white-space: nowrap;
        }
        .cust-btn-logout {
            background: var(--terracotta);
            color: #ffffff;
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
            white-space: nowrap;
            transition: background-color 0.2s ease, transform 0.12s ease;
        }
        .cust-btn-logout:hover {
            background: var(--terracotta-hover);
        }
        .cust-btn-logout:active {
            background: var(--terracotta-active);
            transform: scale(0.98);
        }

        /* Main Container */
        .cust-shell {
            width: 100%;
            max-width: 1640px;
            margin: 0 auto;
            padding: 36px 48px 6.5rem;
        }
        .cust-section-heading {
            margin: 0 0 20px;
            font-size: clamp(2rem, 3.2vw, 2.6rem);
            font-weight: 700;
            line-height: 1.15;
            color: var(--ink-dark);
            text-align: left;
        }

        /* Toolbar */
        .catalog-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            margin-bottom: 1.5rem;
        }
        .filter-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.625rem;
        }
        .cust-filter-btn {
            background: #ffffff;
            color: #2c221e;
            border: 1px solid #d8cbb8;
            border-radius: 999px;
            padding: 8px 18px;
            min-height: 44px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        .cust-filter-btn:hover {
            border-color: var(--terracotta);
            color: var(--terracotta);
        }
        .cust-filter-btn.active {
            background: var(--terracotta);
            color: #ffffff;
            border-color: var(--terracotta);
        }
        .toolbar-cta {
            margin-left: auto;
            background: var(--terracotta);
            color: #ffffff;
            text-decoration: none;
            padding: 0 22px;
            min-height: 44px;
            border-radius: 9999px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.12s ease;
        }
        .toolbar-cta:hover {
            background: var(--terracotta-hover);
        }
        .toolbar-cta:active {
            background: var(--terracotta-active);
            transform: scale(0.98);
        }

        /* Catalog Flexbox Grid */
        .cust-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 1.5rem;
            padding: 8px 0 24px;
        }
        .cust-card {
            width: calc((100% - 3rem - 1px) / 3);
            background: #ffffff;
            border: 1px solid #e4d9cc;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9), 0 2px 6px rgba(58, 42, 28, 0.06), 0 14px 28px -10px rgba(58, 42, 28, 0.16);
            display: flex;
            flex-direction: column;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s ease;
        }
        .cust-card-media {
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
        }
        .cust-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .cust-card:focus-within {
            transform: translateY(-6px);
            border-color: #cbb8a3;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95), 0 6px 14px rgba(58, 42, 28, 0.1), 0 24px 44px -14px rgba(58, 42, 28, 0.24);
        }
        .cust-card:active {
            transform: translateY(-2px);
        }
        @media (hover: hover) {
            .cust-card:hover {
                transform: translateY(-6px);
                border-color: #cbb8a3;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95), 0 6px 14px rgba(58, 42, 28, 0.1), 0 24px 44px -14px rgba(58, 42, 28, 0.24);
            }
            .cust-card:hover .cust-card-img {
                transform: scale(1.03);
            }
            .cust-card:active {
                transform: translateY(-2px);
            }
        }
        @media (hover: none) {
            .cust-card:hover,
            .cust-card:active {
                transform: none;
            }
            .cust-card:hover .cust-card-img {
                transform: none;
            }
        }
        .cust-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .cust-card-title {
            margin: 0 0 6px;
            font-size: 1.3rem;
            color: #2c221e;
        }
        .cust-card-price {
            font-weight: 700;
            color: #2d6a4f;
            font-variant-numeric: tabular-nums;
            font-size: 0.98rem;
            margin-bottom: 8px;
        }
        .cust-card-desc {
            font-size: 0.88rem;
            color: #4a3b34;
            line-height: 1.55;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cust-card-actions {
            display: flex;
            gap: 8px;
            margin-top: auto;
            padding-top: 14px;
        }
        .btn-lw-sm {
            flex: 1;
            min-height: 44px;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 14px;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.12s ease;
        }
        .btn-lw-detail {
            background: #ffffff;
            color: #2c221e;
            border: 1px solid #c8b8a8;
        }
        .btn-lw-detail:hover {
            background: #fbf8f3;
            border-color: var(--terracotta);
            color: var(--terracotta);
        }
        .btn-lw-detail:active {
            background: #f4ece1;
            transform: scale(0.98);
        }
        .btn-lw-pesan {
            background: var(--terracotta);
            color: #ffffff;
            border: 1px solid var(--terracotta);
        }
        .btn-lw-pesan:hover {
            background: var(--terracotta-hover);
            border-color: var(--terracotta-hover);
        }
        .btn-lw-pesan:active {
            background: var(--terracotta-active);
            transform: scale(0.98);
        }

        /* Empty state */
        .cust-empty-state {
            display: none;
            text-align: center;
            padding: 48px 24px;
            background: #ffffff;
            border: 1px solid #ede4da;
            border-radius: 14px;
            margin-top: 8px;
        }
        .cust-empty-state p {
            margin: 0 0 16px;
            color: var(--ink-muted);
            font-size: 1rem;
        }

        /* Riwayat Pesanan */
        .cust-riwayat {
            background: #ffffff;
            border: 1px solid #ede4da;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 40px;
            overflow-x: auto;
        }

        /* Focus visible */
        .cust-brand:focus-visible,
        .cust-nav-links a:focus-visible,
        .cust-btn-logout:focus-visible,
        .cust-filter-btn:focus-visible,
        .toolbar-cta:focus-visible,
        .btn-lw-sm:focus-visible {
            outline: 2px solid var(--terracotta);
            outline-offset: 2px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cust-card {
                width: calc((100% - 1.5rem - 1px) / 2);
            }
        }
        @media (max-width: 768px) {
            .cust-navbar-inner {
                padding: 10px 16px;
                gap: 10px;
            }
            .cust-nav-links {
                order: 3;
                width: 100%;
                justify-content: flex-start;
                border-top: 1px solid #e7ddd1;
                padding-top: 6px;
            }
            .cust-hero-inner {
                padding: 48px 20px;
            }
            .cust-shell {
                padding: 36px 16px 48px;
            }
            .catalog-toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            .toolbar-cta {
                width: 100%;
                margin-left: 0;
            }
            .footer {
                padding: 40px 0 8.5rem;
            }
            .footer-inner {
                padding: 0 20px;
            }
            .footer-grid {
                flex-direction: column;
                gap: 20px;
            }
        }
        @media (max-width: 640px) {
            .cust-shell {
                padding: 28px 16px 8.5rem;
            }
            .cust-card {
                width: 100%;
            }
            .cust-card-body {
                padding: 14px;
            }
            .cust-card-actions {
                flex-direction: column;
            }
            .cust-hero-actions {
                flex-direction: column;
            }
            .cust-cta-primary,
            .cust-cta-secondary {
                width: 100%;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .cust-nav-links a,
            .cust-btn-logout,
            .cust-filter-btn,
            .toolbar-cta,
            .cust-card,
            .cust-card-img,
            .btn-lw-sm,
            .footer-links a {
                transition: none;
            }
            .cust-btn-logout:active,
            .toolbar-cta:active,
            .cust-card:hover,
            .cust-card:focus-within,
            .cust-card:active,
            .cust-card:hover .cust-card-img,
            .btn-lw-detail:active,
            .btn-lw-pesan:active {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <header class="cust-navbar">
        <div class="cust-navbar-inner">
            <a href="{{ route('dashboard') }}" class="cust-brand">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo Lovelya Wedding" width="38" height="38">
                <span class="brand-wordmark">Lovelya Wedding</span>
            </a>
            <div class="cust-user-area">
                <span class="cust-user-name">{{ $namaDepan }}</span>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="cust-btn-logout">Keluar Sesi</button>
                </form>
            </div>
        </div>
    </header>

    <main>
        <div class="cust-shell">
            @if($hasRiwayat)
                <section id="riwayat" class="cust-riwayat" aria-labelledby="riwayat-heading">
                    <h2 id="riwayat-heading" style="margin:0 0 10px; font-size:1.5rem; color:#2c221e;">Riwayat &amp; Status Pesanan Anda</h2>
                    <p style="margin:0 0 14px; font-size:0.88rem; color:#5a554f;">
                        DP minimal 30% atau Lunas 100% (Transfer Bank, QRIS nominal kecil, atau Tunai di studio). Pelunasan maksimal H-2 acara.
                        Konfirmasi bukti pembayaran ke WhatsApp <a href="https://wa.me/6285178026366" target="_blank" rel="noopener noreferrer" style="color:#135e32; font-weight:600;">+62 851-7802-6366</a>.
                    </p>
                    <div style="width:100%; overflow-x:auto;">
                        <table style="width:100%; min-width:640px; border-collapse:collapse; font-size:0.9rem;">
                            <thead>
                                <tr style="border-bottom:2px solid #ede4da; text-align:left;">
                                    <th style="padding:10px 8px;">ID</th>
                                    <th style="padding:10px 8px;">Paket</th>
                                    <th style="padding:10px 8px;">Tanggal Acara</th>
                                    <th style="padding:10px 8px;">Tagihan / Sisa</th>
                                    <th style="padding:10px 8px;">Status</th>
                                    <th style="padding:10px 8px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $bulanIndoPendek = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
                                @endphp
                                @foreach($riwayatPesanan as $pesanan)
                                    @php
                                        $rencanaNom = $pesanan->nominal_rencana_dp !== null
                                            ? (float) $pesanan->nominal_rencana_dp
                                            : (float) ceil((float) $pesanan->total_tagihan * 0.30);
                                        $rencanaPrs = $pesanan->persen_dp ?? ($pesanan->skema_pembayaran === 'lunas' ? 100 : 30);
                                        $rencanaText = $pesanan->skema_pembayaran === 'lunas'
                                            ? 'Rencana: Lunas 100%'
                                            : 'Rencana DP: ' . \App\Support\WeddingConfig::rupiah($rencanaNom) . ' (' . $rencanaPrs . '%)';
                                        $batasDpIndo = '';
                                        if ($pesanan->status_pesanan === 'Booked' && $pesanan->status_pembayaran === 'Belum Bayar' && $pesanan->batas_dp_efektif) {
                                            $bd = $pesanan->batas_dp_efektif;
                                            $batasDpIndo = $bd->format('d') . ' ' . ($bulanIndoPendek[(int) $bd->format('n')] ?? $bd->format('M')) . ' ' . $bd->format('Y, H:i');
                                        }
                                    @endphp
                                    <tr style="border-bottom:1px solid #f4ede4;">
                                        <td style="padding:10px 8px;">#{{ $pesanan->id_pesanan }}</td>
                                        <td style="padding:10px 8px;">{{ $pesanan->nama_paket_tampil }}</td>
                                        <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::tanggalIndo($pesanan->tanggal_acara) }}<br><small style="color:#5a554f;">{{ $pesanan->slot_waktu }}</small></td>
                                        <td style="padding:10px 8px; font-variant-numeric:tabular-nums;">
                                            {{ \App\Support\WeddingConfig::rupiah($pesanan->total_tagihan) }}
                                            @if($pesanan->total_dibayar > 0)
                                                <br><small style="color:#15803d;">Dibayar: {{ \App\Support\WeddingConfig::rupiah($pesanan->total_dibayar) }}</small>
                                            @endif
                                            @if($pesanan->status_pembayaran !== 'Lunas' && $pesanan->status_pesanan !== 'Dibatalkan')
                                                <br><small style="color:#8b3e20; font-weight:600;">Sisa: {{ \App\Support\WeddingConfig::rupiah($pesanan->sisa_tagihan) }}</small>
                                            @endif
                                        </td>
                                        <td style="padding:10px 8px;">
                                            <span style="display:inline-block; padding:4px 10px; border-radius:9999px; font-size:0.8rem; font-weight:600; {{ $pesanan->status_badge_style }}">
                                                {{ $pesanan->status_pelanggan_label }}
                                            </span>
                                            @if($batasDpIndo !== '')
                                                <br><small style="color:#5a554f;">Batas DP: {{ $batasDpIndo }}</small>
                                            @endif
                                        </td>
                                        <td style="padding:10px 8px;">
                                            @php
                                                $isLunasOrBatal = $pesanan->status_pembayaran === 'Lunas' || $pesanan->status_pesanan === 'Dibatalkan';
                                                $aksiLabel = $isLunasOrBatal
                                                    ? 'Lihat Kuitansi'
                                                    : ($pesanan->total_dibayar <= 0 ? 'Bayar DP' : 'Bayar Sisa');
                                                $aksiUrl = route('booking.bukti', $pesanan->id_pesanan) . ($isLunasOrBatal ? '' : '#panel-bayar');
                                            @endphp
                                            <a href="{{ $aksiUrl }}"
                                               style="display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:0 14px; border-radius:8px; border:1px solid #d8cbb8; background:#ffffff; color:#8b3e20; font-size:0.84rem; font-weight:600; text-decoration:none; white-space:nowrap; cursor:pointer;"
                                               onfocus="this.style.outline='2px solid #8b3e20'; this.style.outlineOffset='2px';"
                                               onblur="this.style.outline='';">
                                                {{ $aksiLabel }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            <section id="katalog" aria-labelledby="katalog-heading">
                <h1 id="katalog-heading" class="cust-section-heading">Katalog Layanan</h1>

                <div class="catalog-toolbar">
                    <div class="filter-group" role="tablist" aria-label="Filter Kategori Layanan">
                        <button type="button" class="cust-filter-btn active" data-filter="all">Semua ({{ $jumlahPaket }})</button>
                        <button type="button" class="cust-filter-btn" data-filter="pelaminan">Pelaminan</button>
                        <button type="button" class="cust-filter-btn" data-filter="rias">Rias &amp; Makeup</button>
                        <button type="button" class="cust-filter-btn" data-filter="dekorasi">Dekorasi Tambahan</button>
                    </div>
                    <a href="{{ route('customer.order') }}" class="toolbar-cta">Form Pemesanan</a>
                </div>

                <div class="cust-grid" id="catalogGrid">
                    @foreach($paketList as $pkg)
                        @php
                            $namaLower = mb_strtolower($pkg['nama_paket'], 'UTF-8');
                            if (str_contains($namaLower, 'pelaminan')) {
                                $kat = 'pelaminan';
                            } elseif (str_contains($namaLower, 'rias') || str_contains($namaLower, 'makeup')) {
                                $kat = 'rias';
                            } else {
                                $kat = 'dekorasi';
                            }
                            $imgSrc = $imgMap[(int) $pkg['id_paket']] ?? asset('assets/img/pelaminan-sedang.png');
                            $ringkasDesc = trim((string) preg_replace('/\r?\n-\s*Termasuk:.*$/is', '', (string) $pkg['deskripsi']));
                        @endphp
                        <article class="cust-card" data-category="{{ $kat }}">
                            <div class="cust-card-media">
                                <img src="{{ $imgSrc }}" alt="{{ $pkg['nama_paket'] }}" width="800" height="600" class="cust-card-img">
                            </div>
                            <div class="cust-card-body">
                                <div>
                                    <h3 class="cust-card-title">{{ $pkg['nama_paket'] }}</h3>
                                    <div class="cust-card-price">
                                        @if(str_contains($namaLower, 'pelaminan tinggi'))
                                            Rp 25.000.000 - Rp 30.000.000
                                        @else
                                            {{ \App\Support\WeddingConfig::rupiah($pkg['harga']) }}
                                        @endif
                                    </div>
                                    <p class="cust-card-desc">{{ $ringkasDesc }}</p>
                                </div>
                                <div class="cust-card-actions">
                                    <a href="{{ route('paket.detail', $pkg['id_paket']) }}" class="btn-lw-sm btn-lw-detail">Detail</a>
                                    <a href="{{ route('customer.order', ['paket' => $pkg['id_paket']]) }}" class="btn-lw-sm btn-lw-pesan">Pesan</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="cust-empty-state" id="catalogEmpty" role="status" aria-live="polite">
                    <p>Belum ada layanan pada kategori ini.</p>
                    <button type="button" class="cust-filter-btn active" id="btnResetFilter">Tampilkan Semua</button>
                </div>
            </section>
        </div>
    </main>

    @include('layouts.whatsapp_float')

    <script>
    (function () {
        var filterButtons = document.querySelectorAll('.filter-group .cust-filter-btn');
        var cards = document.querySelectorAll('#catalogGrid .cust-card');
        var emptyState = document.getElementById('catalogEmpty');
        var resetBtn = document.getElementById('btnResetFilter');

        function applyFilter(filter) {
            var visibleCount = 0;
            filterButtons.forEach(function (b) {
                b.classList.toggle('active', b.getAttribute('data-filter') === filter);
            });
            cards.forEach(function (card) {
                var match = filter === 'all' || card.getAttribute('data-category') === filter;
                card.style.display = match ? 'flex' : 'none';
                if (match) visibleCount++;
            });
            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                applyFilter(btn.getAttribute('data-filter'));
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                applyFilter('all');
            });
        }
    })();
    </script>
</body>
</html>

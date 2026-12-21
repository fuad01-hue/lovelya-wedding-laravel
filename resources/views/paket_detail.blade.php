@extends('layouts.app')

@section('title', $paket['nama_paket'] . ' - Lovelya Wedding')

@push('styles')
<style>
    .lw-detail-wrap {
        width: 100%;
        max-width: 1280px;
        box-sizing: border-box;
        margin: 24px auto 56px;
        padding: 0 28px;
    }
    .lw-detail-back {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        color: #9e472a;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 14px;
    }
    .lw-detail-back:hover {
        text-decoration: underline;
    }
    .lw-detail-grid {
        display: grid;
        grid-template-columns: 1.35fr 0.9fr;
        gap: 24px;
        align-items: start;
    }
    .lw-detail-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(107, 68, 35, 0.08);
    }
    .lw-detail-hero {
        width: 100%;
        height: 400px;
        object-fit: cover;
        object-position: center 20%;
        display: block;
    }
    .lw-detail-body {
        padding: 28px 30px;
    }
    .lw-detail-kicker {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #9e472a;
        background: #FDF6F2;
        border: 1px solid #F0D9CE;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .lw-detail-title {
        margin: 0 0 8px;
        font-size: 2.2rem;
        line-height: 1.15;
        color: #2C221E;
    }
    .lw-detail-price {
        font-family: 'Roboto', system-ui, sans-serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: #2d6a4f;
        font-variant-numeric: tabular-nums;
        margin-bottom: 22px;
    }
    .lw-detail-section {
        margin-bottom: 20px;
    }
    .lw-detail-section-title {
        margin: 0 0 8px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #2C221E;
    }
    .lw-detail-text {
        margin: 0;
        line-height: 1.75;
        font-size: 0.98rem;
        color: #4A3B34;
    }
    .lw-facility-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 8px;
    }
    .lw-facility-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.96rem;
        line-height: 1.6;
        color: #3D302A;
    }
    .lw-facility-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #FDF6F2;
        border: 1px solid #E8C9B9;
        color: #9e472a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .lw-info-box {
        background: #FAF7F2;
        border: 1px solid #EDE4DA;
        border-radius: 12px;
        padding: 18px 20px;
        margin-top: 20px;
    }
    .lw-info-box h2 {
        margin: 0 0 10px;
        font-size: 1.2rem;
        color: #2C221E;
    }
    .lw-info-list {
        margin: 0;
        padding-left: 18px;
        color: #4A3B34;
        font-size: 0.94rem;
        line-height: 1.75;
    }
    .lw-side-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 26px rgba(107, 68, 35, 0.08);
        position: sticky;
        top: 84px;
    }
    .lw-side-meta {
        border-top: 1px solid #F0E7DC;
        margin-top: 18px;
        padding-top: 16px;
        display: grid;
        gap: 12px;
        font-size: 0.92rem;
        color: #5C4B43;
    }
    .lw-side-meta-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }
    .lw-side-meta-row strong {
        color: #2C221E;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }
    .lw-side-note {
        margin-top: 16px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #FAF7F2;
        border: 1px solid #EDE4DA;
        font-size: 0.86rem;
        line-height: 1.55;
        color: #5C4B43;
    }
    @media (max-width: 960px) {
        .lw-detail-wrap {
            padding: 0 16px;
        }
        .lw-detail-grid {
            grid-template-columns: 1fr;
        }
        .lw-detail-hero {
            height: 260px;
        }
        .lw-detail-body {
            padding: 22px 18px;
        }
        .lw-side-card {
            position: static;
        }
    }
</style>
@endpush

@section('content')
@php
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
    $imgSrc = $imgMap[(int) ($paket['id_paket'] ?? 1)] ?? asset('assets/img/pelaminan-sedang.png');
    $waUrl = \App\Support\WeddingConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya tertarik dengan paket: ' . $paket['nama_paket']);
    $namaLower = mb_strtolower($paket['nama_paket'], 'UTF-8');
    $kategoriLabel = str_contains($namaLower, 'pelaminan')
        ? 'Dekorasi Pelaminan'
        : (str_contains($namaLower, 'rias') || str_contains($namaLower, 'makeup') ? 'Rias & Busana' : 'Dekorasi Tambahan');

    // Pisahkan ringkasan utama dan daftar fasilitas dari deskripsi paket
    $rawDesc = trim((string) ($paket['deskripsi'] ?? ''));
    $ringkasanText = $rawDesc;
    $fasilitasItems = [];
    if (preg_match('/^(.*?)(?:\r?\n)?-\s*Termasuk:\s*(.+)$/is', $rawDesc, $m)) {
        $ringkasanText = trim($m[1]);
        $rawItems = preg_split('/\s*,\s*/', trim($m[2], " \t\n\r\0\x0B."));
        foreach ($rawItems as $it) {
            $cleanIt = trim($it);
            if ($cleanIt !== '') {
                $fasilitasItems[] = ucfirst($cleanIt);
            }
        }
    }

    $cocokUntuk = match (true) {
        str_contains($namaLower, 'wisuda') => 'Acara wisuda, kelulusan, dan sesi foto formal.',
        str_contains($namaLower, 'akad') => 'Prosesi akad nikah di rumah, masjid, maupun gedung.',
        str_contains($namaLower, 'unduh mantu') => 'Acara ngunduh mantu atau resepsi keluarga pihak mempelai.',
        str_contains($namaLower, 'photobooth') => 'Area foto tamu undangan pada acara pernikahan maupun pertunangan.',
        default => 'Acara resepsi pernikahan di rumah maupun gedung sesuai skala paket.',
    };
@endphp

<div class="lw-detail-wrap">
    <a href="{{ route('dashboard') }}" class="lw-detail-back">
        &larr; Kembali ke Katalog
    </a>

    <div class="lw-detail-grid">
        <div class="lw-detail-card">
            <img src="{{ $imgSrc }}" alt="{{ $paket['nama_paket'] }}" width="960" height="400" class="lw-detail-hero">
            <div class="lw-detail-body">
                <span class="lw-detail-kicker">{{ $kategoriLabel }}</span>
                <h1 class="lw-detail-title">{{ $paket['nama_paket'] }}</h1>
                <div class="lw-detail-price">
                    @if(stripos($paket['nama_paket'], 'Pelaminan Tinggi') !== false)
                        Rp 25.000.000 - Rp 30.000.000
                    @else
                        {{ \App\Support\WeddingConfig::rupiah($paket['harga']) }}
                    @endif
                </div>

                <div class="lw-detail-section">
                    <h2 class="lw-detail-section-title">Ringkasan Paket</h2>
                    <p class="lw-detail-text">{{ $ringkasanText }}</p>
                </div>

                @if(count($fasilitasItems) > 0)
                    <div class="lw-detail-section">
                        <h2 class="lw-detail-section-title">Fasilitas yang Termasuk</h2>
                        <ul class="lw-facility-list">
                            @foreach($fasilitasItems as $item)
                                <li>
                                    <span class="lw-facility-dot" aria-hidden="true">&#10003;</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="lw-detail-section">
                    <h2 class="lw-detail-section-title">Cocok Untuk Acara</h2>
                    <p class="lw-detail-text">{{ $cocokUntuk }}</p>
                </div>

                <div class="lw-info-box">
                    <h2>Ketentuan Pemesanan &amp; Layanan</h2>
                    <ul class="lw-info-list">
                        <li>Pemesanan dilakukan minimal 7 hari sebelum tanggal acara agar tim dapat menyiapkan perlengkapan.</li>
                        <li>Pembayaran uang muka (DP) dilakukan setelah jadwal dikonfirmasi oleh Admin Lovelya Wedding.</li>
                        <li>Penyesuaian tema warna bunga atau busana adat dapat dikonsultasikan langsung melalui WhatsApp Admin.</li>
                        <li>Layanan mencakup wilayah Padang dan sekitarnya (biaya transportasi luar kota menyesuaikan lokasi).</li>
                    </ul>
                </div>
            </div>
        </div>

        <aside class="lw-side-card">
            <h2 style="margin:0 0 6px; font-size:1.5rem; color:#2C221E;">Pesan Paket Ini</h2>
            <p style="margin:0 0 18px; font-size:0.92rem; color:#5C4B43; line-height:1.55;">
                Amankan tanggal acara Anda sekarang atau konsultasikan kebutuhan khusus bersama tim kami.
            </p>

            <div style="display:grid; gap:10px;">
                <a href="{{ route('customer.order', ['paket' => $paket['id_paket']]) }}"
                   style="background:#9e472a; color:#FFFFFF; text-decoration:none; padding:0 22px; min-height:46px; border-radius:10px; font-weight:600; display:inline-flex; align-items:center; justify-content:center;">
                    Pesan Paket Ini
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   style="background:#15803D; color:#FFFFFF; text-decoration:none; padding:0 22px; min-height:46px; border-radius:10px; font-weight:600; display:inline-flex; align-items:center; justify-content:center;">
                    Konsultasi via WA
                </a>
            </div>

            <div class="lw-side-meta">
                <div class="lw-side-meta-row">
                    <span>Kategori</span>
                    <strong>{{ $kategoriLabel }}</strong>
                </div>
                <div class="lw-side-meta-row">
                    <span>Slot Acara</span>
                    <strong>Pagi / Siang / Malam</strong>
                </div>
                <div class="lw-side-meta-row">
                    <span>WhatsApp Admin</span>
                    <strong>+62 851-7802-6366</strong>
                </div>
                <div class="lw-side-meta-row">
                    <span>Instagram</span>
                    <strong>@lovelya_rias_pengantin</strong>
                </div>
            </div>

            <div class="lw-side-note">
                Jadwal acara bersifat dinamis. Setelah mengirim form pemesanan, Admin akan memverifikasi ketersediaan tim dan slot waktu Anda.
            </div>
        </aside>
    </div>
</div>
@endsection

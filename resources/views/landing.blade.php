@extends('layouts.app')

@section('title', 'Lovelya Wedding - Layanan Dekorasi & Rias Pengantin')

@push('styles')
<style>
    .landing-hero {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px 28px;
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 32px;
        align-items: center;
    }
    .landing-badge {
        display: inline-block;
        background: #F4EDE4;
        color: #6B4423;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 14px;
    }
    .landing-title {
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.15;
        color: #2C221E;
        margin: 0 0 14px;
    }
    .landing-desc {
        font-size: 1rem;
        line-height: 1.65;
        color: #4A3B34;
        margin: 0 0 24px;
    }
    .landing-cta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .btn-primary-lw {
        background: #7A2E3A;
        color: #FFFFFF;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 600;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-primary-lw:hover { background: #5E212B; }
    .btn-outline-lw {
        background: #FFFFFF;
        color: #2C221E;
        border: 1px solid #C8B8A8;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 500;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-outline-lw:hover { background: #F4EDE4; }
    .landing-gallery {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .landing-photo {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(107, 68, 35, 0.16);
    }
    .landing-catalog {
        max-width: 1200px;
        margin: 24px auto 48px;
        padding: 0 20px;
    }
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 18px;
    }
    .catalog-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 8px 20px rgba(107, 68, 35, 0.08);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .catalog-card h3 {
        margin: 0 0 8px;
        font-size: 1.25rem;
        color: #2C221E;
    }
    .catalog-price {
        font-weight: 700;
        color: #7A2E3A;
        font-size: 1rem;
        margin-bottom: 10px;
    }
    @media (max-width: 900px) {
        .landing-hero { grid-template-columns: 1fr; padding-top: 24px; }
        .catalog-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    }
</style>
@endpush

@section('content')
<header class="lw-navbar">
    <div class="lw-navbar-inner">
        <a href="{{ route('landing') }}" class="lw-brand">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo Lovelya Wedding">
            <span class="lw-brand-title">Lovelya Wedding</span>
        </a>
        <div class="lw-user-area" style="border-top:none; width:auto; padding-top:0;">
            <a href="{{ route('login') }}" class="btn-outline-lw">Masuk</a>
            <a href="{{ route('register') }}" class="btn-primary-lw">Daftar</a>
        </div>
    </div>
</header>

<section class="landing-hero">
    <div>
        <span class="landing-badge">Rias Pengantin &amp; Dekorasi Pelaminan</span>
        <h1 class="landing-title">Wujudkan Momen Pernikahan Impian Bersama Lovelya Wedding</h1>
        <p class="landing-desc">
            Melayani dekorasi pelaminan sedang dan tinggi, rias pengantin akad, resepsi, unduh mantu, makeup wisuda, hingga dekorasi photobooth dengan tim berpengalaman.
        </p>
        <div class="landing-cta">
            <a href="{{ route('login') }}" class="btn-primary-lw">Masuk &amp; Pesan Sekarang</a>
            <a href="{{ \App\Support\WeddingConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya ingin tanya paket pernikahan.') }}" target="_blank" rel="noopener noreferrer" class="btn-outline-lw">Chat WA Admin</a>
            <a href="{{ \App\Support\WeddingConfig::INSTAGRAM_URL }}" target="_blank" rel="noopener noreferrer" class="btn-outline-lw">Buka IG</a>
        </div>
    </div>
    <div class="landing-gallery">
        <img src="{{ asset('assets/img/pelaminan-tinggi.png') }}" alt="Pelaminan Tinggi Lovelya Wedding" class="landing-photo">
        <img src="{{ asset('assets/img/pelaminan-sedang.png') }}" alt="Pelaminan Sedang Lovelya Wedding" class="landing-photo">
        <img src="{{ asset('assets/img/pengantin-jawa.jpg') }}" alt="Rias Pengantin Jawa" class="landing-photo">
        <img src="{{ asset('assets/img/pengantin-minang.jpg') }}" alt="Rias Pengantin Minang" class="landing-photo">
    </div>
</section>

<section class="landing-catalog">
    <h2 style="font-size:1.85rem; margin:0 0 6px;">Katalog Layanan Resmi</h2>
    <p style="color:#5C4B43; margin:0;">7 pilihan layanan dekorasi dan tata rias untuk setiap momen spesial Anda.</p>

    <div class="catalog-grid">
        @foreach(\App\Models\PaketLayanan::getCatalog() as $item)
            <article class="catalog-card">
                <div>
                    <h3>{{ $item['nama_paket'] }}</h3>
                    <div class="catalog-price">
                        @if(stripos($item['nama_paket'], 'Pelaminan Tinggi') !== false)
                            Rp 25.000.000 - Rp 30.000.000
                        @else
                            {{ \App\Support\WeddingConfig::rupiah($item['harga']) }}
                        @endif
                    </div>
                    <p style="font-size:0.9rem; color:#4A3B34; line-height:1.5; margin:0 0 14px;">
                        {{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', $item['deskripsi']), 110) }}
                    </p>
                </div>
                <a href="{{ route('login') }}" class="btn-outline-lw" style="width:100%; box-sizing:border-box;">Lihat Detail &amp; Pesan</a>
            </article>
        @endforeach
    </div>
</section>
@endsection

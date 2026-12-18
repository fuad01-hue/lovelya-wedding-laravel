@extends('layouts.app')

@section('title', $paket['nama_paket'] . ' - Lovelya Wedding')

@section('content')
@php
    $imgMap = [
        1 => asset('assets/img/pelaminan-sedang.png'),
        2 => asset('assets/img/pelaminan-tinggi.png'),
        3 => asset('assets/img/pengantin-jawa.jpg'),
        4 => asset('assets/img/unduh-mantu.jpg'),
        5 => asset('assets/img/pengantin-minang.jpg'),
        6 => asset('assets/img/makeup-wisuda-standard.png'),
        7 => asset('assets/img/pelaminan-sedang.png'),
    ];
    $imgSrc = $imgMap[(int) ($paket['id_paket'] ?? 1)] ?? asset('assets/img/pelaminan-sedang.png');
    $waUrl = \App\Support\WeddingConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya tertarik dengan paket: ' . $paket['nama_paket']);
@endphp

<div style="max-width:960px; margin:24px auto 48px; padding:0 20px;">
    <a href="{{ route('dashboard') }}" style="display:inline-flex; align-items:center; min-height:44px; color:#9e472a; text-decoration:none; font-weight:500; margin-bottom:14px;">
        &larr; Kembali ke Katalog
    </a>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:16px; overflow:hidden; box-shadow:0 12px 28px rgba(107, 68, 35, 0.10);">
        <img src="{{ $imgSrc }}" alt="{{ $paket['nama_paket'] }}" width="960" height="380" style="width:100%; max-height:380px; object-fit:cover; display:block;">
        <div style="padding:24px;">
            <h1 style="margin:0 0 8px; font-size:2rem; color:#2C221E;">{{ $paket['nama_paket'] }}</h1>
            <div style="font-size:1.25rem; font-weight:700; color:#2d6a4f; font-variant-numeric: tabular-nums; margin-bottom:16px;">
                @if(stripos($paket['nama_paket'], 'Pelaminan Tinggi') !== false)
                    Rp 25.000.000 - Rp 30.000.000
                @else
                    {{ \App\Support\WeddingConfig::rupiah($paket['harga']) }}
                @endif
            </div>
            <div style="white-space:pre-line; line-height:1.7; color:#4A3B34; margin-bottom:24px;">{{ $paket['deskripsi'] }}</div>

            <div style="display:flex; flex-wrap:wrap; gap:12px;">
                <a href="{{ route('customer.order', ['paket' => $paket['id_paket']]) }}"
                   style="background:#9e472a; color:#FFFFFF; text-decoration:none; padding:0 22px; min-height:44px; border-radius:10px; font-weight:600; display:inline-flex; align-items:center;">
                    Pesan Paket Ini
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   style="background:#15803D; color:#FFFFFF; text-decoration:none; padding:0 22px; min-height:44px; border-radius:10px; font-weight:600; display:inline-flex; align-items:center;">
                    Konsultasi via WA
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

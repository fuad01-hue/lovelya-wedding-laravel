@extends('layouts.app')

@section('title', 'Laporan - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Laporan Keuangan &amp; Operasional</h1>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:24px;">
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px;">
            <div style="color:#5C4B43; font-size:0.85rem;">Total Pendapatan</div>
            <div style="font-size:1.5rem; font-weight:700; color:#15803D;">{{ \App\Support\WeddingConfig::rupiah($totalPendapatan) }}</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px;">
            <div style="color:#5C4B43; font-size:0.85rem;">Total Denda</div>
            <div style="font-size:1.5rem; font-weight:700; color:#B45309;">{{ \App\Support\WeddingConfig::rupiah($totalDenda) }}</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px;">
            <div style="color:#5C4B43; font-size:0.85rem;">Pesanan Booked / Selesai</div>
            <div style="font-size:1.5rem; font-weight:700;">{{ $pesananBooked }} / {{ $pesananSelesai }}</div>
        </div>
    </div>
</div>
@endsection

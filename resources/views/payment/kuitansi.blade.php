@extends('layouts.app')

@section('title', 'Kuitansi ' . $pembayaran->no_kuitansi)

@section('content')
<div style="max-width:680px; margin:24px auto 48px; padding:0 20px;">
    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:28px;">
        <h1 style="margin:0 0 6px; font-size:1.8rem;">Kuitansi Pembayaran</h1>
        <p style="margin:0 0 18px; color:#5C4B43;">No: {{ $pembayaran->no_kuitansi }}</p>
        <p><strong>Klien:</strong> {{ $pembayaran->pesanan->klien->nama_klien ?? '-' }}</p>
        <p><strong>Tanggal Bayar:</strong> {{ $pembayaran->tanggal_bayar }}</p>
        <p><strong>Nominal:</strong> {{ \App\Support\WeddingConfig::rupiah($pembayaran->nominal) }}</p>
        <p><strong>Metode:</strong> {{ $pembayaran->metode_bayar }} ({{ $pembayaran->status_pembayaran }})</p>
        <button type="button" onclick="window.print()" style="margin-top:16px; min-height:44px; padding:0 20px; background:#9e472a; color:#FFF; border:none; border-radius:8px; cursor:pointer;">Cetak Kuitansi</button>
    </div>
</div>
@endsection

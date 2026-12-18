@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan)

@section('content')
<div style="max-width:960px; margin:24px auto 48px; padding:0 20px;">
    <a href="{{ route('pesanan.index') }}" style="display:inline-flex; align-items:center; min-height:44px; color:#7A2E3A; text-decoration:none; font-weight:500;">&larr; Kembali ke Daftar Pesanan</a>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:22px; margin-bottom:20px;">
        <h1 style="margin:0 0 12px; font-size:1.7rem;">Detail Pesanan #{{ $pesanan->id_pesanan }}</h1>
        <p><strong>Klien:</strong> {{ $pesanan->klien->nama_klien ?? '-' }} ({{ $pesanan->klien->no_telepon ?? '-' }})</p>
        <p><strong>Paket:</strong> {{ $pesanan->paket->nama_paket ?? ('Paket #' . $pesanan->id_paket) }}</p>
        <p><strong>Tanggal &amp; Slot:</strong> {{ \App\Support\WeddingConfig::tanggalIndo($pesanan->tanggal_acara) }} - {{ $pesanan->slot_waktu }}</p>
        <p><strong>Lokasi:</strong> {{ $pesanan->lokasi_acara }}</p>
        <p><strong>Status:</strong> {{ $pesanan->status_pesanan }} | <strong>Pembayaran:</strong> {{ $pesanan->status_pembayaran }} ({{ \App\Support\WeddingConfig::rupiah($pesanan->total_tagihan) }})</p>

        @if($pesanan->status_pesanan !== 'Dibatalkan')
        <form action="{{ route('pesanan.batalkan', $pesanan->id_pesanan) }}" method="POST" style="margin-top:12px;">
            @csrf
            <button type="submit" style="min-height:44px; padding:0 16px; background:#991B1B; color:#FFF; border:none; border-radius:8px; cursor:pointer;">Batalkan Pesanan</button>
        </form>
        @endif
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:22px;">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Penugasan Tim Lapangan</h2>
        <form action="{{ route('pesanan.assign_tim', $pesanan->id_pesanan) }}" method="POST" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            @csrf
            <select name="id_user" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                @foreach($timList as $t)
                    <option value="{{ $t->id_user }}">{{ $t->nama_lengkap }} ({{ $t->peran }})</option>
                @endforeach
            </select>
            <input type="text" name="peran_penugasan" placeholder="Peran tugas (mis. MUA Utama)" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <button type="submit" style="min-height:44px; padding:0 18px; background:#7A2E3A; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Tugaskan</button>
        </form>
        <ul>
            @forelse($pesanan->penugasanTim as $pt)
                <li>{{ $pt->pengguna->nama_lengkap ?? '-' }} - {{ $pt->peran_penugasan }}</li>
            @empty
                <li>Belum ada tim yang ditugaskan.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Lovelya Wedding')

@section('content')
<div style="max-width:1200px; margin:24px auto 48px; padding:0 20px;">
    <h1 style="margin:0 0 6px; font-size:2rem;">Dashboard Operasional</h1>
    <p style="margin:0 0 22px; color:#5C4B43;">Ringkasan pesanan, klien, pendapatan, dan inventaris.</p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:28px;">
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px; box-shadow:0 6px 18px rgba(107,68,35,0.06);">
            <div style="font-size:0.85rem; color:#5C4B43;">Pesanan Aktif</div>
            <div style="font-size:1.8rem; font-weight:700; color:#9e472a; margin-top:4px;">{{ $ringkasan['total_pesanan_aktif'] }}</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px; box-shadow:0 6px 18px rgba(107,68,35,0.06);">
            <div style="font-size:0.85rem; color:#5C4B43;">Total Klien</div>
            <div style="font-size:1.8rem; font-weight:700; color:#2C221E; margin-top:4px;">{{ $ringkasan['total_klien'] }}</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px; box-shadow:0 6px 18px rgba(107,68,35,0.06);">
            <div style="font-size:0.85rem; color:#5C4B43;">Total Pendapatan</div>
            <div style="font-size:1.5rem; font-weight:700; color:#15803D; margin-top:6px;">{{ \App\Support\WeddingConfig::rupiah($ringkasan['total_pendapatan']) }}</div>
        </div>
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:18px; box-shadow:0 6px 18px rgba(107,68,35,0.06);">
            <div style="font-size:0.85rem; color:#5C4B43;">Stok Menipis (&le; 5)</div>
            <div style="font-size:1.8rem; font-weight:700; color:#B45309; margin-top:4px;">{{ $ringkasan['stok_menipis'] }}</div>
        </div>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <h2 style="margin:0 0 14px; font-size:1.4rem;">Jadwal Pesanan Terbaru</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.92rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Slot</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Paket</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalSemua as $row)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::tanggalIndo($row->tanggal_acara) }}</td>
                    <td style="padding:10px 8px;">{{ $row->slot_waktu }}</td>
                    <td style="padding:10px 8px;">{{ $row->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $row->paket->nama_paket ?? ('Paket #' . $row->id_paket) }}</td>
                    <td style="padding:10px 8px;">{{ $row->status_pesanan }}</td>
                    <td style="padding:10px 8px;">{{ $row->status_pembayaran }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="padding:14px 8px; text-align:center; color:#5C4B43;">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

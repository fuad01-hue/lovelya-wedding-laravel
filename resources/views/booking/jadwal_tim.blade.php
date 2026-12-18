@extends('layouts.app')

@section('title', 'Jadwal Tim Lapangan - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 16px; font-size:1.8rem;">Jadwal Tugas Saya ({{ $user->nama_lengkap }})</h1>
    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:0.92rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Slot</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Lokasi</th>
                    <th style="padding:10px 8px;">Peran Tugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tugas as $t)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ $t->pesanan ? \App\Support\WeddingConfig::tanggalIndo($t->pesanan->tanggal_acara) : '-' }}</td>
                    <td style="padding:10px 8px;">{{ $t->pesanan->slot_waktu ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $t->pesanan->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $t->pesanan->lokasi_acara ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $t->peran_penugasan }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding:14px 8px; text-align:center;">Belum ada jadwal tugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

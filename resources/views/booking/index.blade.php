@extends('layouts.app')

@section('title', 'Kelola Pesanan - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Kelola Pesanan &amp; Jadwal</h1>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; margin-bottom:24px;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Tambah Pesanan Baru</h2>
        <form action="{{ route('pesanan.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.85rem; margin-bottom:4px;">Klien</label>
                <select name="id_klien" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($klienList as $k)
                        <option value="{{ $k->id_klien }}">{{ $k->nama_klien }} ({{ $k->no_telepon }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; margin-bottom:4px;">Paket Layanan</label>
                <select name="id_paket" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($paketList as $p)
                        <option value="{{ $p['id_paket'] }}">{{ $p['nama_paket'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; margin-bottom:4px;">Tanggal Acara</label>
                <input type="date" name="tanggal_acara" required style="width:100%; box-sizing:border-box; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; margin-bottom:4px;">Slot Waktu</label>
                <select name="slot_waktu" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($slots as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; margin-bottom:4px;">Lokasi Acara</label>
                <input type="text" name="lokasi_acara" required style="width:100%; box-sizing:border-box; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="display:flex; align-items:flex-end;">
                <button type="submit" style="width:100%; min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Simpan Pesanan</button>
            </div>
        </form>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Daftar Pesanan</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">ID</th>
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Paket</th>
                    <th style="padding:10px 8px;">Tagihan</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesananList as $row)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">#{{ $row->id_pesanan }}</td>
                    <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::tanggalIndo($row->tanggal_acara) }}<br><small>{{ $row->slot_waktu }}</small></td>
                    <td style="padding:10px 8px;">{{ $row->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $row->paket->nama_paket ?? ('Paket #' . $row->id_paket) }}</td>
                    <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::rupiah($row->total_tagihan) }}</td>
                    <td style="padding:10px 8px;">{{ $row->status_pesanan }} ({{ $row->status_pembayaran }})</td>
                    <td style="padding:10px 8px;">
                        <a href="{{ route('pesanan.detail', $row->id_pesanan) }}" style="color:#9e472a; font-weight:600; text-decoration:none;">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

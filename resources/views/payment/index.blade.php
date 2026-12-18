@extends('layouts.app')

@section('title', 'Pembayaran - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Transaksi Pembayaran</h1>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; margin-bottom:24px;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Catat Pembayaran Baru</h2>
        <form action="{{ route('pembayaran.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px;">
            @csrf
            <select name="id_pesanan" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                @foreach($pesananList as $p)
                    <option value="{{ $p->id_pesanan }}">#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                @endforeach
            </select>
            <input type="number" name="nominal" placeholder="Nominal (Rp)" min="1" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <select name="metode_bayar" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="Tunai">Tunai</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="QRIS">QRIS</option>
            </select>
            <select name="status_pembayaran" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="DP">DP</option>
                <option value="Pelunasan">Pelunasan</option>
            </select>
            <button type="submit" style="min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Simpan Pembayaran</button>
        </form>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Riwayat Pembayaran</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">No Kuitansi</th>
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Nominal</th>
                    <th style="padding:10px 8px;">Metode</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaranList as $bayar)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ $bayar->no_kuitansi }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->tanggal_bayar }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->pesanan->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::rupiah($bayar->nominal) }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->metode_bayar }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->status_pembayaran }}</td>
                    <td style="padding:10px 8px;">
                        <a href="{{ route('pembayaran.kuitansi', $bayar->id_pembayaran) }}" style="color:#9e472a; font-weight:600; text-decoration:none;">Kuitansi</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

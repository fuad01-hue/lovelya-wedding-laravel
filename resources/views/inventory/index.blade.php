@extends('layouts.app')

@section('title', 'Inventaris - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Manajemen Inventaris &amp; Logistik</h1>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; margin-bottom:24px;">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Tambah Barang Inventaris</h2>
        <form action="{{ route('inventaris.barang.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
            @csrf
            <input type="text" name="kode_barang" placeholder="Kode Barang" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <input type="text" name="nama_barang" placeholder="Nama Barang" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <input type="text" name="kategori" placeholder="Kategori" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <input type="number" name="jumlah_stok" placeholder="Stok" min="0" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <select name="kondisi" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="Baik">Baik</option>
                <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                <option value="Rusak">Rusak</option>
            </select>
            <button type="submit" style="min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Simpan Barang</button>
        </form>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Daftar Stok Barang</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">Kode</th>
                    <th style="padding:10px 8px;">Nama Barang</th>
                    <th style="padding:10px 8px;">Kategori</th>
                    <th style="padding:10px 8px;">Stok</th>
                    <th style="padding:10px 8px;">Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangList as $b)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ $b->kode_barang }}</td>
                    <td style="padding:10px 8px;">{{ $b->nama_barang }}</td>
                    <td style="padding:10px 8px;">{{ $b->kategori }}</td>
                    <td style="padding:10px 8px;">{{ $b->jumlah_stok }}</td>
                    <td style="padding:10px 8px;">{{ $b->kondisi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

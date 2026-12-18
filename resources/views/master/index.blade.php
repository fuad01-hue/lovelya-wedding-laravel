@extends('layouts.app')

@section('title', 'Data Master - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Data Master Klien &amp; Paket</h1>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px;">
            <h2 style="margin:0 0 12px; font-size:1.3rem;">Daftar Klien</h2>
            <form action="{{ route('master.klien.simpan') }}" method="POST" style="display:grid; gap:10px; margin-bottom:16px;">
                @csrf
                <input type="text" name="nama_klien" placeholder="Nama Klien" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
                <input type="text" name="no_telepon" placeholder="No Telepon" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
                <input type="text" name="alamat" placeholder="Alamat" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
                <button type="submit" style="min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Tambah Klien</button>
            </form>
            <ul style="padding-left:18px; margin:0;">
                @foreach($klienList as $k)
                    <li style="margin-bottom:6px;">{{ $k->nama_klien }} ({{ $k->no_telepon }})</li>
                @endforeach
            </ul>
        </div>

        <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px;">
            <h2 style="margin:0 0 12px; font-size:1.3rem;">Katalog Paket Layanan</h2>
            <ul style="padding-left:18px; margin:0;">
                @foreach($paketList as $p)
                    <li style="margin-bottom:8px;">
                        <strong>{{ $p['nama_paket'] }}</strong> - {{ \App\Support\WeddingConfig::rupiah($p['harga']) }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection

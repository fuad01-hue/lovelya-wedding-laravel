@extends('layouts.app')

@section('title', 'Kelola Pengguna - Lovelya Wedding')

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Kelola Pengguna &amp; Peran</h1>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; margin-bottom:24px;">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Tambah Pengguna Baru</h2>
        <form action="{{ route('pengguna.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
            @csrf
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <input type="text" name="username" placeholder="Username" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <input type="password" name="password" placeholder="Password" required style="min-height:44px; padding:8px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            <select name="peran" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="Administrator">Administrator</option>
                <option value="Pemilik">Pemilik</option>
                <option value="Kasir">Kasir</option>
                <option value="Tim Lapangan">Tim Lapangan</option>
                <option value="customer">customer</option>
            </select>
            <button type="submit" style="min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Simpan Pengguna</button>
        </form>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">Nama</th>
                    <th style="padding:10px 8px;">Username</th>
                    <th style="padding:10px 8px;">Peran</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ $u->nama_lengkap }}</td>
                    <td style="padding:10px 8px;">{{ $u->username }}</td>
                    <td style="padding:10px 8px;">{{ $u->peran }}</td>
                    <td style="padding:10px 8px;">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                    <td style="padding:10px 8px;">
                        <form action="{{ route('pengguna.toggle', $u->id_user) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" style="min-height:36px; padding:0 12px; border-radius:6px; border:1px solid #C8B8A8; background:#FFF; cursor:pointer;">
                                {{ $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

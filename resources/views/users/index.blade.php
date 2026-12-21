@extends('layouts.app')

@section('title', 'Kelola Pengguna - Lovelya Wedding')

@push('styles')
<style>
    .usr-shell {
        width: 100%;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 36px;
    }
    .usr-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .usr-input {
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFF;
        box-sizing: border-box;
    }
    .usr-input:focus-visible,
    .usr-btn:focus-visible,
    .usr-toggle-btn:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .usr-btn {
        min-height: 44px;
        background: #9e472a;
        color: #FFF;
        border: none;
        border-radius: 9999px;
        font-weight: 600;
        cursor: pointer;
        padding: 0 18px;
    }
    .usr-toggle-btn {
        min-height: 44px;
        padding: 0 16px;
        border-radius: 9999px;
        border: 1px solid #C8B8A8;
        background: #FFF;
        color: #2C221E;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        white-space: nowrap;
    }
    .usr-toggle-btn:hover {
        background: #FAF6F2;
        border-color: #9e472a;
    }
    .usr-protected {
        display: inline-block;
        color: #5C4B43;
        font-weight: 600;
        font-size: 0.88rem;
    }
    .usr-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .usr-table {
        width: 100%;
        min-width: 580px;
        border-collapse: collapse;
        font-size: 0.9rem;
    }
    .usr-table th {
        padding: 10px 8px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
    }
    .usr-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #F4EDE4;
        vertical-align: middle;
    }
    @media (max-width: 640px) {
        .usr-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .usr-card {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="usr-shell">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Kelola Pengguna &amp; Peran</h1>

    <div class="usr-card">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Tambah Pengguna Baru</h2>
        <form action="{{ route('pengguna.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
            @csrf
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required class="usr-input">
            <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required class="usr-input">
            <input type="password" name="password" placeholder="Password" required class="usr-input">
            <select name="peran" required class="usr-input" aria-label="Peran pengguna">
                <option value="Administrator" {{ old('peran') === 'Administrator' ? 'selected' : '' }}>Administrator</option>
                @if($isOwner)
                    <option value="Pemilik" {{ old('peran') === 'Pemilik' ? 'selected' : '' }}>Pemilik</option>
                @endif
                <option value="Kasir" {{ old('peran') === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                <option value="Tim Lapangan" {{ old('peran') === 'Tim Lapangan' ? 'selected' : '' }}>Tim Lapangan</option>
                <option value="customer" {{ old('peran') === 'customer' ? 'selected' : '' }}>Pelanggan</option>
            </select>
            <button type="submit" class="usr-btn">Simpan Pengguna</button>
        </form>
    </div>

    <div class="usr-card">
        <div class="usr-table-wrap">
            <table class="usr-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    @php
                        $isTargetOwner = in_array($u->peran, ['Pemilik', 'Owner'], true);
                        $labelPeran = $u->peran === 'customer' ? 'Pelanggan' : $u->peran;
                        $aksiLabel = $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan';
                        $confirmMsg = $u->status_aktif
                            ? 'Nonaktifkan akun ' . $u->nama_lengkap . '?'
                            : 'Aktifkan kembali akun ' . $u->nama_lengkap . '?';
                    @endphp
                    <tr>
                        <td>{{ $u->nama_lengkap }}</td>
                        <td>{{ $u->username }}</td>
                        <td>{{ $labelPeran }}</td>
                        <td>{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>
                            @if($isTargetOwner)
                                <span class="usr-protected">Dilindungi</span>
                            @else
                                <form action="{{ route('pengguna.toggle', $u->id_user) }}" method="POST" style="margin:0;" onsubmit="return confirm({{ \Illuminate\Support\Js::from($confirmMsg) }});">
                                    @csrf
                                    <button type="submit" class="usr-toggle-btn">
                                        {{ $aksiLabel }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

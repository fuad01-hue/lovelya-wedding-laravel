@extends('layouts.app')

@section('title', 'Kelola Pengguna - Lovelya Wedding')

@push('styles')
<style>
    .usr-shell {
        width: 100%;
        max-width: 1440px;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 24px;
    }
    .usr-title {
        margin: 0 0 18px;
        font-size: 1.85rem;
        color: #2C221E;
    }
    .usr-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .usr-card-title {
        margin: 0 0 12px;
        font-size: 1.25rem;
        color: #2C221E;
    }
    .usr-notice {
        background: #FAF6F2;
        color: #4A3B34;
        font-size: 0.92rem;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .usr-alert-error {
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }
    .usr-alert-error ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }
    .usr-add-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 12px;
        align-items: end;
    }
    .usr-label {
        display: block;
        font-size: 0.84rem;
        color: #4A3B34;
        margin-bottom: 4px;
    }
    .usr-input {
        width: 100%;
        min-width: 0;
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFFFFF;
        box-sizing: border-box;
        color: #2C221E;
        font-size: 0.92rem;
    }
    select.usr-input {
        padding-right: 34px;
        cursor: pointer;
    }
    .usr-input:hover {
        border-color: #9e472a;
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
        color: #FFFFFF;
        border: 1px solid transparent;
        border-radius: 9999px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        padding: 0 22px;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .usr-btn:hover {
        background: #7c3424;
    }
    .usr-btn:active {
        background: #6a2b1d;
    }
    .usr-toggle-btn {
        min-height: 44px;
        padding: 0 16px;
        border-radius: 9999px;
        border: 1px solid #C8B8A8;
        background: #FFFFFF;
        color: #2C221E;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .usr-toggle-btn:hover {
        background: #FAF6F2;
        border-color: #9e472a;
    }
    .usr-toggle-btn:active {
        background: #F4EDE4;
    }
    .usr-divisi-form {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }
    .usr-divisi-select {
        width: auto;
        min-width: 124px;
    }
    .usr-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
    }
    .usr-badge-dekor {
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
    }
    .usr-badge-mua {
        background: #ece9e2;
        color: #2d2924;
        border: 1px solid #d5cfc4;
    }
    .usr-muted {
        color: #5C4B43;
        font-size: 0.86rem;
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
        min-width: 780px;
        border-collapse: collapse;
        font-size: 0.9rem;
        color: #2C221E;
    }
    .usr-table th {
        padding: 12px 10px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
        white-space: nowrap;
    }
    .usr-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #F4EDE4;
        vertical-align: middle;
    }
    .usr-empty {
        text-align: center;
        padding: 28px 16px;
        color: #5C4B43;
        background: #FAF6F2;
        border: 1px dashed #D8CBB8;
        border-radius: 12px;
    }
    @media (max-width: 640px) {
        .usr-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .usr-card {
            padding: 14px;
        }
        .usr-add-form {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $timLapanganRoles = ['Tim Lapangan', 'MUA', 'Dekorasi'];
    $oldPeran = old('peran', 'Administrator');
    $showDivisiInit = in_array($oldPeran, $timLapanganRoles, true);
@endphp

<div class="usr-shell">
    <h1 class="usr-title">Kelola Pengguna &amp; Peran</h1>

    @if($errors->any())
        <div class="usr-alert-error" role="alert">
            <strong>Data belum tersimpan. Periksa kembali isian berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($isOwner)
        <div class="usr-card">
            <h2 class="usr-card-title">Tambah Pengguna Baru</h2>
            <form action="{{ route('pengguna.simpan') }}" method="POST" class="usr-add-form">
                @csrf
                <div>
                    <label for="add_nama_lengkap" class="usr-label">Nama Lengkap</label>
                    <input id="add_nama_lengkap" type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required class="usr-input">
                </div>
                <div>
                    <label for="add_username" class="usr-label">Username</label>
                    <input id="add_username" type="text" name="username" placeholder="Username" value="{{ old('username') }}" autocomplete="off" required class="usr-input">
                </div>
                <div>
                    <label for="add_password" class="usr-label">Password</label>
                    <input id="add_password" type="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password" required class="usr-input">
                </div>
                <div>
                    <label for="add_peran" class="usr-label">Peran</label>
                    <select id="add_peran" name="peran" required class="usr-input">
                        <option value="Administrator" {{ $oldPeran === 'Administrator' ? 'selected' : '' }}>Administrator</option>
                        <option value="Pemilik" {{ $oldPeran === 'Pemilik' ? 'selected' : '' }}>Pemilik</option>
                        <option value="Kasir" {{ $oldPeran === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="Tim Lapangan" {{ $oldPeran === 'Tim Lapangan' ? 'selected' : '' }}>Tim Lapangan</option>
                        <option value="customer" {{ $oldPeran === 'customer' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                </div>
                <div id="add_divisi_wrap" {{ $showDivisiInit ? '' : 'hidden' }}>
                    <label for="add_divisi" class="usr-label">Divisi Tim Lapangan</label>
                    <select id="add_divisi" name="divisi" class="usr-input" {{ $showDivisiInit ? 'required' : 'disabled' }}>
                        <option value="" disabled {{ old('divisi') ? '' : 'selected' }}>Pilih divisi</option>
                        <option value="Dekor" {{ old('divisi') === 'Dekor' ? 'selected' : '' }}>Dekor</option>
                        <option value="MUA" {{ old('divisi') === 'MUA' ? 'selected' : '' }}>MUA</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="usr-btn" style="width:100%;">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    @else
        <div class="usr-notice">
            Penambahan pengguna baru, pengaturan divisi, serta penonaktifan atau pengaktifan akun hanya dapat dilakukan oleh Owner.
        </div>
    @endif

    <div class="usr-card">
        <h2 class="usr-card-title">Daftar Akun Pengguna</h2>
        @if($users->isEmpty())
            <div class="usr-empty">Belum ada data pengguna.</div>
        @else
            <div class="usr-table-wrap">
                <table class="usr-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Peran</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            @php
                                $isTargetOwner = in_array($u->peran, ['Pemilik', 'Owner'], true);
                                $isTargetTim = in_array($u->peran, $timLapanganRoles, true);
                                $isSelf = (int) $u->id_user === (int) Auth::id();
                                $labelPeran = $u->peran === 'customer' ? 'Pelanggan' : $u->peran;
                                $divisiVal = in_array($u->divisi, ['Dekor', 'MUA'], true) ? $u->divisi : null;
                                $aksiLabel = $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan';
                                $confirmMsg = $u->status_aktif
                                    ? 'Nonaktifkan akun ' . $u->nama_lengkap . '?'
                                    : 'Aktifkan kembali akun ' . $u->nama_lengkap . '?';
                            @endphp
                            <tr>
                                <td>{{ $u->nama_lengkap }}</td>
                                <td>{{ $u->username }}</td>
                                <td>{{ $labelPeran }}</td>
                                <td>
                                    @if($isTargetTim)
                                        @if($isOwner)
                                            <form action="{{ route('pengguna.divisi', $u->id_user) }}" method="POST" class="usr-divisi-form">
                                                @csrf
                                                <select name="divisi" required class="usr-input usr-divisi-select" aria-label="Divisi untuk {{ $u->nama_lengkap }}">
                                                    <option value="" disabled {{ $divisiVal ? '' : 'selected' }}>Pilih divisi</option>
                                                    <option value="Dekor" {{ $divisiVal === 'Dekor' ? 'selected' : '' }}>Dekor</option>
                                                    <option value="MUA" {{ $divisiVal === 'MUA' ? 'selected' : '' }}>MUA</option>
                                                </select>
                                                <button type="submit" class="usr-toggle-btn" aria-label="Simpan divisi {{ $u->nama_lengkap }}">Simpan</button>
                                            </form>
                                        @elseif($divisiVal)
                                            <span class="usr-badge {{ $divisiVal === 'MUA' ? 'usr-badge-mua' : 'usr-badge-dekor' }}">
                                                {{ $divisiVal }}
                                            </span>
                                        @else
                                            <span class="usr-muted">Belum diatur</span>
                                        @endif
                                    @else
                                        <span class="usr-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                <td>
                                    @if(!$isOwner)
                                        <span class="usr-protected">Hanya Owner</span>
                                    @elseif($isTargetOwner)
                                        <span class="usr-protected">Dilindungi</span>
                                    @elseif($isSelf)
                                        <span class="usr-protected">Akun Anda</span>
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
        @endif
    </div>
</div>
@endsection

@if($isOwner)
@push('scripts')
<script>
    (function () {
        var peranSelect = document.getElementById('add_peran');
        var divisiWrap = document.getElementById('add_divisi_wrap');
        var divisiSelect = document.getElementById('add_divisi');
        if (!peranSelect || !divisiWrap || !divisiSelect) return;

        var timRoles = ['Tim Lapangan', 'MUA', 'Dekorasi'];

        function syncDivisiField() {
            var isTim = timRoles.indexOf(peranSelect.value) !== -1;
            divisiWrap.hidden = !isTim;
            divisiSelect.disabled = !isTim;
            divisiSelect.required = isTim;
            if (!isTim) {
                divisiSelect.value = '';
            }
        }

        peranSelect.addEventListener('change', syncDivisiField);
        syncDivisiField();
    })();
</script>
@endpush
@endif
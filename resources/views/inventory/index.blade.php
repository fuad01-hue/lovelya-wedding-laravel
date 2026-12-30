@extends('layouts.app')

@section('title', 'Inventaris - Lovelya Wedding')

@push('styles')
<style>
    .inv-shell {
        width: 100%;
        max-width: 1440px;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 24px;
    }
    .inv-title {
        margin: 0 0 18px;
        font-size: 1.85rem;
        color: #2C221E;
    }
    .inv-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .inv-card-title {
        margin: 0 0 12px;
        font-size: 1.25rem;
        color: #2C221E;
    }
    .inv-notice {
        background: #FAF6F2;
        color: #4A3B34;
        font-size: 0.92rem;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .inv-alert-error {
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }
    .inv-alert-error ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }
    .inv-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .inv-summary-box {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 16px 18px;
    }
    .inv-summary-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #4A3B34;
        margin-bottom: 6px;
    }
    .inv-summary-num {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2C221E;
        font-variant-numeric: tabular-nums;
    }
    .inv-summary-meta {
        margin-top: 4px;
        font-size: 0.84rem;
        color: #5C4B43;
    }
    .inv-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }
    .inv-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 16px;
        border-radius: 9999px;
        border: 1px solid #D8CBB8;
        background: #FFFFFF;
        color: #2C221E;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        box-sizing: border-box;
    }
    .inv-tab:hover {
        border-color: #9e472a;
        background: #FAF6F2;
    }
    .inv-tab.active {
        background: #9e472a;
        border-color: #9e472a;
        color: #FFFFFF;
        font-weight: 600;
    }
    .inv-tab-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 9999px;
        font-size: 0.78rem;
        font-weight: 600;
        background: #F4EDE4;
        color: #2C221E;
        font-variant-numeric: tabular-nums;
    }
    .inv-tab.active .inv-tab-count {
        background: #FFFFFF;
        color: #9e472a;
    }
    .inv-label {
        display: block;
        font-size: 0.84rem;
        color: #4A3B34;
        margin-bottom: 4px;
    }
    .inv-input {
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
    select.inv-input {
        padding-right: 34px;
        cursor: pointer;
    }
    .inv-input:hover {
        border-color: #9e472a;
    }
    .inv-input:focus-visible,
    .inv-btn:focus-visible,
    .inv-tab:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .inv-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
        align-items: flex-end;
    }
    .inv-filter-field {
        flex: 1 1 220px;
        min-width: 0;
    }
    .inv-filter-actions {
        display: flex;
        flex: 0 0 auto;
        gap: 8px;
        align-items: center;
    }
    .inv-btn {
        min-height: 44px;
        background: #9e472a;
        color: #FFFFFF;
        border: 1px solid transparent;
        border-radius: 9999px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        padding: 0 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-sizing: border-box;
        white-space: nowrap;
    }
    .inv-btn:hover {
        background: #7c3424;
    }
    .inv-btn:active {
        background: #6a2b1d;
    }
    .inv-btn-secondary {
        background: #FFFFFF;
        color: #2C221E;
        border-color: #C8B8A8;
        padding: 0 18px;
    }
    .inv-btn-secondary:hover {
        background: #FAF6F2;
        border-color: #9e472a;
    }
    .inv-btn-secondary:active {
        background: #F4EDE4;
    }
    .inv-btn-success {
        background: #135E32;
    }
    .inv-btn-success:hover {
        background: #0e4a27;
    }
    .inv-btn-success:active {
        background: #0b3a1e;
    }
    .inv-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
    }
    .inv-badge-dekor {
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
    }
    .inv-badge-mua {
        background: #ece9e2;
        color: #2d2924;
        border: 1px solid #d5cfc4;
    }
    .inv-kondisi-warn {
        font-weight: 600;
        color: #7c3424;
    }
    .inv-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .inv-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
        font-size: 0.9rem;
        color: #2C221E;
    }
    .inv-table th {
        padding: 12px 10px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
        white-space: nowrap;
    }
    .inv-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #F4EDE4;
        vertical-align: middle;
    }
    .inv-empty {
        text-align: center;
        padding: 32px 16px;
        color: #5C4B43;
        background: #FAF6F2;
        border: 1px dashed #D8CBB8;
        border-radius: 12px;
    }
    @media (max-width: 640px) {
        .inv-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .inv-card {
            padding: 14px;
        }
        .inv-filter-field {
            flex: 1 1 100%;
        }
        .inv-filter-actions {
            width: 100%;
        }
        .inv-filter-actions .inv-btn {
            flex: 1 1 auto;
        }
    }
</style>
@endpush

@section('content')
@php
    $isResetShown = $isTimLapangan
        ? ($activeKategori !== '' || $search !== '')
        : ($activeDivisi !== 'Semua' || $activeKategori !== '' || $search !== '');
    $searchPlaceholder = $activeDivisi === 'Dekor'
        ? 'Contoh: Sofa Pelaminan atau INV-042'
        : 'Contoh: Hair Dryer atau INV-028';
@endphp

<div class="inv-shell">
    <h1 class="inv-title">Manajemen Inventaris &amp; Logistik</h1>

    @if($errors->any())
        <div class="inv-alert-error" role="alert">
            <strong>Data belum tersimpan. Periksa kembali isian berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($isTimLapangan && $divisiBelumDitetapkan)
        <div class="inv-empty" role="status">
            <p style="margin:0; font-weight:600; color:#2C221E;">Divisi akun Anda belum ditetapkan. Hubungi Owner.</p>
            <p style="margin:6px 0 0; font-size:0.88rem;">Daftar perlengkapan dan checklist tugas akan muncul setelah Owner mengatur divisi akun Anda (Dekor atau MUA).</p>
        </div>
    @else
        <section class="inv-summary-grid" aria-label="Ringkasan stok per divisi">
            @if($isTimLapangan && isset($ringkasan[$userDivisi]))
                <div class="inv-summary-box">
                    <div class="inv-summary-title">Divisi {{ $userDivisi }}</div>
                    <div class="inv-summary-num">{{ $ringkasan[$userDivisi]['jenis'] }} jenis barang</div>
                    <div class="inv-summary-meta">
                        Total stok: {{ $ringkasan[$userDivisi]['stok'] }} unit
                        @if($ringkasan[$userDivisi]['perlu_cek'] > 0)
                            | Perlu perbaikan/rusak: {{ $ringkasan[$userDivisi]['perlu_cek'] }} jenis
                        @endif
                    </div>
                </div>
            @else
                <div class="inv-summary-box">
                    <div class="inv-summary-title">Divisi Dekor</div>
                    <div class="inv-summary-num">{{ $ringkasan['Dekor']['jenis'] }} jenis barang</div>
                    <div class="inv-summary-meta">
                        Total stok: {{ $ringkasan['Dekor']['stok'] }} unit
                        @if($ringkasan['Dekor']['perlu_cek'] > 0)
                            | Perlu perbaikan/rusak: {{ $ringkasan['Dekor']['perlu_cek'] }} jenis
                        @endif
                    </div>
                </div>
                <div class="inv-summary-box">
                    <div class="inv-summary-title">Divisi MUA</div>
                    <div class="inv-summary-num">{{ $ringkasan['MUA']['jenis'] }} jenis barang</div>
                    <div class="inv-summary-meta">
                        Total stok: {{ $ringkasan['MUA']['stok'] }} unit
                        @if($ringkasan['MUA']['perlu_cek'] > 0)
                            | Perlu perbaikan/rusak: {{ $ringkasan['MUA']['perlu_cek'] }} jenis
                        @endif
                    </div>
                </div>
            @endif
        </section>

        @if($bisaKelola)
            <div class="inv-card">
                <h2 class="inv-card-title">Tambah Barang Inventaris</h2>
                <form action="{{ route('inventaris.barang.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
                    @csrf
                    <div>
                        <label for="add_kode_barang" class="inv-label">Kode Barang</label>
                        <input id="add_kode_barang" type="text" name="kode_barang" placeholder="Contoh: INV-078" value="{{ old('kode_barang') }}" autocomplete="off" required class="inv-input">
                    </div>
                    <div>
                        <label for="add_nama_barang" class="inv-label">Nama Barang</label>
                        <input id="add_nama_barang" type="text" name="nama_barang" placeholder="Nama Barang" value="{{ old('nama_barang') }}" autocomplete="off" required class="inv-input">
                    </div>
                    <div>
                        <label for="add_divisi" class="inv-label">Divisi</label>
                        <select id="add_divisi" name="divisi" required class="inv-input">
                            <option value="Dekor" {{ old('divisi', 'Dekor') === 'Dekor' ? 'selected' : '' }}>Dekor</option>
                            <option value="MUA" {{ old('divisi') === 'MUA' ? 'selected' : '' }}>MUA</option>
                        </select>
                    </div>
                    <div>
                        <label for="add_kategori" class="inv-label">Kategori</label>
                        <input id="add_kategori" type="text" name="kategori" placeholder="Kategori" value="{{ old('kategori') }}" required class="inv-input">
                    </div>
                    <div>
                        <label for="add_jumlah_stok" class="inv-label">Stok</label>
                        <input id="add_jumlah_stok" type="number" name="jumlah_stok" placeholder="Stok" min="0" value="{{ old('jumlah_stok') }}" required class="inv-input">
                    </div>
                    <div>
                        <label for="add_kondisi" class="inv-label">Kondisi</label>
                        <select id="add_kondisi" name="kondisi" required class="inv-input">
                            <option value="Baik" {{ old('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Perlu Perbaikan" {{ old('kondisi') === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                            <option value="Rusak" {{ old('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="inv-btn" style="width:100%;">Simpan Barang</button>
                    </div>
                </form>
            </div>
        @elseif($isTimLapangan)
            <div class="inv-notice">
                Mode lihat saja. Menampilkan perlengkapan Divisi {{ $userDivisi }}.
            </div>
        @else
            <div class="inv-notice">
                Mode lihat saja. Penambahan dan perubahan data barang inventaris hanya dapat dilakukan oleh Owner atau Admin.
            </div>
        @endif

        @if($isTimLapangan)
            <section class="inv-card" aria-label="Checklist perlengkapan tugas Anda">
                <h2 class="inv-card-title">Checklist Perlengkapan Tugas Anda</h2>
                @if($tugasPerlengkapan->isEmpty())
                    <div class="inv-empty">
                        <p style="margin:0; font-weight:500;">Belum ada jadwal tugas aktif dengan perlengkapan.</p>
                        <p style="margin:6px 0 0; font-size:0.86rem;">Daftar ini akan terisi otomatis saat Owner atau Admin mencatat barang keluar untuk acara tugas Anda.</p>
                    </div>
                @else
                    <div class="inv-table-wrap">
                        <table class="inv-table">
                            <thead>
                                <tr>
                                    <th>Pesanan</th>
                                    <th>Klien</th>
                                    <th>Tanggal Acara</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal Keluar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tugasPerlengkapan as $t)
                                    <tr>
                                        <td style="white-space:nowrap;">#{{ $t->id_pesanan }}</td>
                                        <td>{{ $t->pesanan?->klien?->nama_klien ?? '-' }}</td>
                                        <td style="white-space:nowrap; font-variant-numeric:tabular-nums;">
                                            {{ $t->pesanan?->tanggal_acara ? \Carbon\Carbon::parse($t->pesanan->tanggal_acara)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td style="white-space:nowrap;">{{ $t->barang?->kode_barang ?? '-' }}</td>
                                        <td>{{ $t->barang?->nama_barang ?? '-' }}</td>
                                        <td style="font-variant-numeric:tabular-nums;">{{ $t->jumlah ?? '-' }}</td>
                                        <td style="white-space:nowrap; font-variant-numeric:tabular-nums;">{{ $t->tanggal ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif

        <div class="inv-card">
            <h2 class="inv-card-title">Daftar Stok Barang{{ $isTimLapangan ? ' Divisi ' . $userDivisi : '' }}</h2>

            @if(!$isTimLapangan)
                <nav class="inv-tabs" aria-label="Filter divisi inventaris">
                    @foreach(['Semua', 'Dekor', 'MUA'] as $divTab)
                        <a href="{{ route('inventaris.index', ['divisi' => $divTab, 'q' => $search]) }}"
                           class="inv-tab {{ $activeDivisi === $divTab ? 'active' : '' }}"
                           @if($activeDivisi === $divTab) aria-current="page" @endif>
                            <span>{{ $divTab }}</span>
                            <span class="inv-tab-count">{{ $counts[$divTab] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif

            <form method="GET" action="{{ route('inventaris.index') }}" class="inv-filter-form">
                @if(!$isTimLapangan)
                    <input type="hidden" name="divisi" value="{{ $activeDivisi }}">
                @endif
                <div class="inv-filter-field">
                    <label for="filter_kategori" class="inv-label">Sub-Kategori</label>
                    <select id="filter_kategori" name="kategori" class="inv-input">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriOptions as $kat)
                            <option value="{{ $kat }}" {{ $activeKategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="inv-filter-field">
                    <label for="filter_q" class="inv-label">Cari Nama / Kode Barang</label>
                    <input id="filter_q" type="search" name="q" value="{{ $search }}" placeholder="{{ $searchPlaceholder }}" class="inv-input">
                </div>
                <div class="inv-filter-actions">
                    <button type="submit" class="inv-btn">Terapkan</button>
                    @if($isResetShown)
                        <a href="{{ route('inventaris.index') }}" class="inv-btn inv-btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            @if($barangList->isEmpty())
                <div class="inv-empty">
                    <p style="margin:0; font-weight:500;">Tidak ada barang inventaris pada filter ini.</p>
                    <p style="margin:6px 0 0; font-size:0.86rem;">Ubah pilihan sub-kategori atau kata kunci pencarian.</p>
                </div>
            @else
                <div class="inv-table-wrap">
                    <table class="inv-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Divisi</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangList as $b)
                                @php $divLabel = ($b->divisi ?? 'Dekor') === 'MUA' ? 'MUA' : 'Dekor'; @endphp
                                <tr>
                                    <td style="white-space:nowrap;">{{ $b->kode_barang }}</td>
                                    <td>{{ $b->nama_barang }}</td>
                                    <td>
                                        <span class="inv-badge {{ $divLabel === 'MUA' ? 'inv-badge-mua' : 'inv-badge-dekor' }}">
                                            {{ $divLabel }}
                                        </span>
                                    </td>
                                    <td>{{ $b->kategori }}</td>
                                    <td style="font-variant-numeric:tabular-nums;">{{ $b->jumlah_stok }}</td>
                                    <td>
                                        @if(in_array($b->kondisi, ['Perlu Perbaikan', 'Rusak'], true))
                                            <span class="inv-kondisi-warn">{{ $b->kondisi }}</span>
                                        @else
                                            {{ $b->kondisi }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if($bisaKelola && $pesananList->isNotEmpty() && $allBarangList->isNotEmpty())
            <div class="inv-card">
                <h2 class="inv-card-title">Log Barang Keluar &amp; Pengembalian</h2>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:18px;">
                    <form action="{{ route('inventaris.keluar') }}" method="POST" style="display:grid; gap:10px; background:#FAF6F2; padding:14px; border-radius:10px; border:1px solid #EDE4DA;">
                        @csrf
                        <h3 style="margin:0; font-size:1.05rem;">Catat Barang Keluar</h3>
                        <div>
                            <label for="out_pesanan" class="inv-label">Pesanan</label>
                            <select id="out_pesanan" name="id_pesanan" required class="inv-input">
                                @foreach($pesananList as $p)
                                    <option value="{{ $p->id_pesanan }}">#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="out_barang" class="inv-label">Barang</label>
                            <select id="out_barang" name="id_barang" required class="inv-input">
                                @foreach($allBarangList as $b)
                                    <option value="{{ $b->id_barang }}">[{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->jumlah_stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="out_jumlah" class="inv-label">Jumlah</label>
                            <input id="out_jumlah" type="number" name="jumlah" min="1" required class="inv-input">
                        </div>
                        <button type="submit" class="inv-btn">Catat Keluar</button>
                    </form>

                    <form action="{{ route('inventaris.kembali') }}" method="POST" style="display:grid; gap:10px; background:#FAF6F2; padding:14px; border-radius:10px; border:1px solid #EDE4DA;">
                        @csrf
                        <h3 style="margin:0; font-size:1.05rem;">Catat Pengembalian</h3>
                        <div>
                            <label for="in_pesanan" class="inv-label">Pesanan</label>
                            <select id="in_pesanan" name="id_pesanan" required class="inv-input">
                                @foreach($pesananList as $p)
                                    <option value="{{ $p->id_pesanan }}">#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="in_barang" class="inv-label">Barang</label>
                            <select id="in_barang" name="id_barang" required class="inv-input">
                                @foreach($allBarangList as $b)
                                    <option value="{{ $b->id_barang }}">[{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                            <div>
                                <label for="in_jumlah" class="inv-label">Jumlah</label>
                                <input id="in_jumlah" type="number" name="jumlah" min="1" required class="inv-input">
                            </div>
                            <div>
                                <label for="in_kondisi" class="inv-label">Kondisi Kembali</label>
                                <select id="in_kondisi" name="kondisi_kembali" required class="inv-input">
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak">Rusak</option>
                                    <option value="Hilang">Hilang</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="inv-btn inv-btn-success">Catat Kembali</button>
                    </form>
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
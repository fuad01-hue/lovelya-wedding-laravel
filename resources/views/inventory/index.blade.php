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
    .inv-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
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
        font-size: 0.82rem;
        color: #5C4B43;
    }
    .inv-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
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
    }
    .inv-tab.active .inv-tab-count {
        background: #FFFFFF;
        color: #9e472a;
    }
    .inv-input {
        width: 100%;
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFF;
        box-sizing: border-box;
        color: #2C221E;
    }
    .inv-input:focus-visible,
    .inv-btn:focus-visible,
    .inv-tab:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .inv-btn {
        min-height: 44px;
        background: #9e472a;
        color: #FFF;
        border: none;
        border-radius: 9999px;
        font-weight: 600;
        cursor: pointer;
        padding: 0 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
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
    }
</style>
@endpush

@section('content')
<div class="inv-shell">
    <h1 style="margin:0 0 18px; font-size:1.85rem; color:#2C221E;">Manajemen Inventaris &amp; Logistik</h1>

    <section class="inv-summary-grid" aria-label="Ringkasan stok per divisi">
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
    </section>

    @if($isOwner)
        <div class="inv-card">
            <h2 style="margin:0 0 12px; font-size:1.25rem; color:#2C221E;">Tambah Barang Inventaris</h2>
            <form action="{{ route('inventaris.barang.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
                @csrf
                <div>
                    <label for="add_kode_barang" style="display:block; font-size:0.82rem; margin-bottom:4px;">Kode Barang</label>
                    <input id="add_kode_barang" type="text" name="kode_barang" placeholder="Contoh: INV-042" value="{{ old('kode_barang') }}" required class="inv-input">
                </div>
                <div>
                    <label for="add_nama_barang" style="display:block; font-size:0.82rem; margin-bottom:4px;">Nama Barang</label>
                    <input id="add_nama_barang" type="text" name="nama_barang" placeholder="Nama Barang" value="{{ old('nama_barang') }}" required class="inv-input">
                </div>
                <div>
                    <label for="add_divisi" style="display:block; font-size:0.82rem; margin-bottom:4px;">Divisi</label>
                    <select id="add_divisi" name="divisi" required class="inv-input" style="cursor:pointer;">
                        <option value="Dekor" {{ old('divisi', 'Dekor') === 'Dekor' ? 'selected' : '' }}>Dekor</option>
                        <option value="MUA" {{ old('divisi') === 'MUA' ? 'selected' : '' }}>MUA</option>
                    </select>
                </div>
                <div>
                    <label for="add_kategori" style="display:block; font-size:0.82rem; margin-bottom:4px;">Kategori</label>
                    <input id="add_kategori" type="text" name="kategori" placeholder="Kategori" value="{{ old('kategori') }}" required class="inv-input">
                </div>
                <div>
                    <label for="add_jumlah_stok" style="display:block; font-size:0.82rem; margin-bottom:4px;">Stok</label>
                    <input id="add_jumlah_stok" type="number" name="jumlah_stok" placeholder="Stok" min="0" value="{{ old('jumlah_stok') }}" required class="inv-input">
                </div>
                <div>
                    <label for="add_kondisi" style="display:block; font-size:0.82rem; margin-bottom:4px;">Kondisi</label>
                    <select id="add_kondisi" name="kondisi" required class="inv-input" style="cursor:pointer;">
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
    @else
        <div class="inv-card" style="background:#FAF6F2; color:#4A3B34; font-size:0.9rem;">
            Mode lihat saja. Penambahan dan perubahan data barang inventaris hanya dapat dilakukan oleh Owner.
        </div>
    @endif

    <div class="inv-card">
        <h2 style="margin:0 0 12px; font-size:1.25rem; color:#2C221E;">Daftar Stok Barang</h2>

        <nav class="inv-tabs" aria-label="Filter divisi inventaris">
            @foreach(['Semua', 'Dekor', 'MUA'] as $divTab)
                <a href="{{ route('inventaris.index', ['divisi' => $divTab, 'q' => $search]) }}"
                   class="inv-tab {{ $activeDivisi === $divTab ? 'active' : '' }}"
                   aria-current="{{ $activeDivisi === $divTab ? 'page' : 'false' }}">
                    <span>{{ $divTab }}</span>
                    <span class="inv-tab-count">{{ $counts[$divTab] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('inventaris.index') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; margin-bottom:16px; align-items:end;">
            <input type="hidden" name="divisi" value="{{ $activeDivisi }}">
            <div>
                <label for="filter_kategori" style="display:block; font-size:0.82rem; margin-bottom:4px;">Sub-Kategori</label>
                <select id="filter_kategori" name="kategori" class="inv-input" style="cursor:pointer;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriOptions as $kat)
                        <option value="{{ $kat }}" {{ $activeKategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_q" style="display:block; font-size:0.82rem; margin-bottom:4px;">Cari Nama / Kode Barang</label>
                <input id="filter_q" type="search" name="q" value="{{ $search }}" placeholder="Contoh: Hair Dryer atau INV-028" class="inv-input">
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="inv-btn" style="flex:1;">Terapkan</button>
                @if($activeKategori !== '' || $search !== '')
                    <a href="{{ route('inventaris.index', ['divisi' => $activeDivisi]) }}" class="inv-btn" style="background:#FFFFFF; color:#2C221E; border:1px solid #C8B8A8;">Reset</a>
                @endif
            </div>
        </form>

        @if($barangList->isEmpty())
            <div class="inv-empty">
                <p style="margin:0; font-weight:500;">Tidak ada barang inventaris pada filter ini.</p>
                <p style="margin:6px 0 0; font-size:0.86rem;">Ubah pilihan divisi, sub-kategori, atau kata kunci pencarian.</p>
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
                                <td>{{ $b->kondisi }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if($isOwner && $pesananList->isNotEmpty() && $allBarangList->isNotEmpty())
        <div class="inv-card">
            <h2 style="margin:0 0 12px; font-size:1.25rem; color:#2C221E;">Log Barang Keluar &amp; Pengembalian (Owner)</h2>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:18px;">
                <form action="{{ route('inventaris.keluar') }}" method="POST" style="display:grid; gap:10px; background:#FAF6F2; padding:14px; border-radius:10px; border:1px solid #EDE4DA;">
                    @csrf
                    <h3 style="margin:0; font-size:1.05rem;">Catat Barang Keluar</h3>
                    <div>
                        <label for="out_pesanan" style="display:block; font-size:0.82rem; margin-bottom:4px;">Pesanan</label>
                        <select id="out_pesanan" name="id_pesanan" required class="inv-input" style="cursor:pointer;">
                            @foreach($pesananList as $p)
                                <option value="{{ $p->id_pesanan }}">#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="out_barang" style="display:block; font-size:0.82rem; margin-bottom:4px;">Barang</label>
                        <select id="out_barang" name="id_barang" required class="inv-input" style="cursor:pointer;">
                            @foreach($allBarangList as $b)
                                <option value="{{ $b->id_barang }}">[{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->jumlah_stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="out_jumlah" style="display:block; font-size:0.82rem; margin-bottom:4px;">Jumlah</label>
                        <input id="out_jumlah" type="number" name="jumlah" min="1" required class="inv-input">
                    </div>
                    <button type="submit" class="inv-btn">Catat Keluar</button>
                </form>

                <form action="{{ route('inventaris.kembali') }}" method="POST" style="display:grid; gap:10px; background:#FAF6F2; padding:14px; border-radius:10px; border:1px solid #EDE4DA;">
                    @csrf
                    <h3 style="margin:0; font-size:1.05rem;">Catat Pengembalian</h3>
                    <div>
                        <label for="in_pesanan" style="display:block; font-size:0.82rem; margin-bottom:4px;">Pesanan</label>
                        <select id="in_pesanan" name="id_pesanan" required class="inv-input" style="cursor:pointer;">
                            @foreach($pesananList as $p)
                                <option value="{{ $p->id_pesanan }}">#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="in_barang" style="display:block; font-size:0.82rem; margin-bottom:4px;">Barang</label>
                        <select id="in_barang" name="id_barang" required class="inv-input" style="cursor:pointer;">
                            @foreach($allBarangList as $b)
                                <option value="{{ $b->id_barang }}">[{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                        <div>
                            <label for="in_jumlah" style="display:block; font-size:0.82rem; margin-bottom:4px;">Jumlah</label>
                            <input id="in_jumlah" type="number" name="jumlah" min="1" required class="inv-input">
                        </div>
                        <div>
                            <label for="in_kondisi" style="display:block; font-size:0.82rem; margin-bottom:4px;">Kondisi Kembali</label>
                            <select id="in_kondisi" name="kondisi_kembali" required class="inv-input" style="cursor:pointer;">
                                <option value="Baik">Baik</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Hilang">Hilang</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="inv-btn" style="background:#135E32;">Catat Kembali</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

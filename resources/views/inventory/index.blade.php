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
    .inv-form-box {
        display: grid;
        gap: 10px;
        background: #f8f4ef;
        padding: 16px;
        border-radius: 10px;
        border: 1px solid #e4d9cc;
        align-content: start;
    }
    .inv-field-hint {
        display: block;
        margin-top: 4px;
        font-size: 0.8rem;
        color: #5c4b43;
        line-height: 1.35;
    }
    .inv-field-error {
        display: block;
        margin-top: 4px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #8f251b;
        line-height: 1.35;
    }
    .inv-input.is-invalid {
        border-color: #b5382c;
        background: #fdf6f5;
    }
    .inv-log-divider {
        border: 0;
        border-top: 1px solid #e4d9cc;
        margin: 22px 0 18px;
    }
    .inv-log-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .inv-log-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 44px;
        padding: 0 14px;
        border-radius: 6px;
        border: 1px solid #e4d9cc;
        background: #f8f4ef;
        color: #1f1b18;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        box-sizing: border-box;
        white-space: nowrap;
    }
    .inv-log-tab:hover {
        border-color: #8b3e20;
        background: #f3ece3;
    }
    .inv-log-tab.active {
        background: #8b3e20;
        border-color: #8b3e20;
        color: #ffffff;
        font-weight: 600;
    }
    .inv-log-tab:focus-visible {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .inv-log-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 600;
        background: #ffffff;
        color: #1f1b18;
        border: 1px solid #e4d9cc;
        font-variant-numeric: tabular-nums;
    }
    .inv-log-tab.active .inv-log-count {
        background: #ffffff;
        color: #8b3e20;
        border-color: #ffffff;
    }
    .inv-status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
    }
    .inv-status-keluar {
        background: #f3ece3;
        color: #5f4633;
        border: 1px solid #e4d9cc;
    }
    .inv-status-baik {
        background: #eaf4ee;
        color: #1f5a38;
        border: 1px solid #c9dfd1;
    }
    .inv-status-rusak {
        background: #fbeceb;
        color: #8f251b;
        border: 1px solid #ebd0cd;
    }
    .inv-status-hilang {
        background: #f6efe2;
        color: #6b4408;
        border: 1px solid #e6d5b8;
    }
    .inv-status-legacy {
        background: #f3ece3;
        color: #4a3b34;
        border: 1px solid #e4d9cc;
    }
    .inv-log-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
        font-size: 0.89rem;
        color: #1f1b18;
    }
    .inv-log-table th {
        padding: 12px 10px;
        border-bottom: 2px solid #e4d9cc;
        text-align: left;
        white-space: nowrap;
        color: #1f1b18;
        background: #f8f4ef;
    }
    .inv-log-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #e4d9cc;
        vertical-align: top;
        color: #1f1b18;
    }
    .inv-log-table tr.inv-row-rusak td {
        background: #fdf6f5;
    }
    .inv-log-table tr.inv-row-rusak td:first-child {
        border-left: 3px solid #b5382c;
    }
    .inv-note-text {
        margin: 0;
        color: #1f1b18;
        line-height: 1.4;
        word-break: break-word;
    }
    .inv-note-empty {
        color: #5c4b43;
    }
    .inv-denda-tag {
        display: inline-block;
        margin-top: 6px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #fbeceb;
        color: #8f251b;
        border: 1px solid #ebd0cd;
        font-size: 0.8rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .inv-kondisi-cell {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 8px;
    }
    .btn-inv-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 0 14px;
        border-radius: 6px;
        border: 1px solid #e4d9cc;
        background: #f8f4ef;
        color: #1f1b18;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        box-sizing: border-box;
    }
    .btn-inv-detail:hover {
        border-color: #8b3e20;
        background: #f3ece3;
        color: #8b3e20;
    }
    .btn-inv-detail:focus-visible {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .inv-detail-flag {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #8f251b;
        line-height: 1.25;
    }
    .inv-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: rgba(31, 27, 24, 0.52);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }
    .inv-modal-backdrop[hidden] {
        display: none;
    }
    .inv-modal {
        width: 100%;
        max-width: 640px;
        max-height: 90vh;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e4d9cc;
        border-radius: 12px;
        color: #1f1b18;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }
    .inv-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid #e4d9cc;
    }
    .inv-modal-title {
        margin: 0;
        font-size: 1.35rem;
        line-height: 1.25;
        color: #1f1b18;
    }
    .inv-modal-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        font-size: 0.84rem;
        color: #5c4b43;
    }
    .inv-modal-close-icon {
        flex: 0 0 auto;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: 1px solid #e4d9cc;
        background: #ffffff;
        color: #1f1b18;
        font-size: 1.35rem;
        line-height: 1;
        cursor: pointer;
    }
    .inv-modal-close-icon:hover {
        border-color: #8b3e20;
        background: #f8f4ef;
        color: #8b3e20;
    }
    .inv-modal-close-icon:focus-visible,
    .inv-modal-close-btn:focus-visible {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .inv-modal-body {
        padding: 18px 20px;
        display: grid;
        gap: 16px;
    }
    .inv-modal-summary {
        background: #f8f4ef;
        border: 1px solid #e4d9cc;
        border-radius: 8px;
        padding: 14px 16px;
        display: grid;
        gap: 8px;
    }
    .inv-modal-section-title {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 700;
        color: #1f1b18;
        font-family: 'Roboto', system-ui, -apple-system, sans-serif;
    }
    .inv-modal-desc {
        margin: 0;
        font-size: 0.9rem;
        line-height: 1.45;
        color: #1f1b18;
    }
    .inv-modal-desc.is-empty {
        color: #5c4b43;
    }
    .inv-modal-history {
        display: grid;
        gap: 10px;
    }
    .inv-modal-history-item {
        border: 1px solid #e4d9cc;
        border-radius: 8px;
        padding: 12px 14px;
        background: #ffffff;
        display: grid;
        gap: 6px;
    }
    .inv-modal-history-item.is-rusak {
        background: #fdf6f5;
        border-left: 3px solid #b5382c;
    }
    .inv-modal-history-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px 10px;
        font-size: 0.84rem;
        color: #5c4b43;
    }
    .inv-modal-history-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .inv-modal-state {
        text-align: center;
        padding: 20px 14px;
        background: #f8f4ef;
        border: 1px dashed #e4d9cc;
        border-radius: 8px;
        font-size: 0.9rem;
        color: #1f1b18;
    }
    .inv-modal-footer {
        display: flex;
        justify-content: flex-end;
        padding: 12px 20px 18px;
        border-top: 1px solid #e4d9cc;
    }
    .inv-modal-close-btn {
        min-height: 40px;
        padding: 0 20px;
        border-radius: 6px;
        border: 1px solid #8b3e20;
        background: #8b3e20;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }
    .inv-modal-close-btn:hover {
        background: #733219;
    }
    @media (prefers-reduced-motion: reduce) {
        .inv-tab,
        .inv-log-tab,
        .inv-btn,
        .inv-input,
        .btn-inv-detail,
        .inv-modal-backdrop,
        .inv-modal,
        .inv-modal-close-icon,
        .inv-modal-close-btn {
            transition: none !important;
            animation: none !important;
        }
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
        .inv-log-tab {
            padding: 0 12px;
            font-size: 0.84rem;
        }
        .btn-inv-detail,
        .inv-modal-close-btn,
        .inv-modal-close-icon {
            min-height: 44px;
        }
        .inv-modal-close-icon {
            width: 44px;
            height: 44px;
        }
        .inv-modal-backdrop {
            padding: 10px;
        }
        .inv-modal-header,
        .inv-modal-body,
        .inv-modal-footer {
            padding-left: 14px;
            padding-right: 14px;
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
                                @php
                                    $divLabel = ($b->divisi ?? 'Dekor') === 'MUA' ? 'MUA' : 'Dekor';
                                    $hasRusakLog = $bisaKelola && in_array((int) $b->id_barang, $barangRusakIds ?? [], true);
                                    $isNonNormal = !in_array($b->kondisi, ['Baik', 'Normal'], true);
                                    $flagText = null;
                                    if ($hasRusakLog) {
                                        $flagText = 'Ada catatan rusak';
                                    } elseif ($isNonNormal) {
                                        $flagText = $b->kondisi;
                                    }
                                @endphp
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
                                        <div class="inv-kondisi-cell">
                                            <button type="button"
                                                    class="btn-inv-detail"
                                                    aria-haspopup="dialog"
                                                    aria-controls="modalDetailKondisi"
                                                    data-id="{{ $b->id_barang }}"
                                                    @if($bisaKelola) data-url="{{ route('inventaris.detail', $b->id_barang) }}" @endif
                                                    data-kode="{{ $b->kode_barang }}"
                                                    data-nama="{{ $b->nama_barang }}"
                                                    data-divisi="{{ $divLabel }}"
                                                    data-kategori="{{ $b->kategori }}"
                                                    data-stok="{{ $b->jumlah_stok }}"
                                                    data-kondisi="{{ $b->kondisi }}"
                                                    data-keterangan="{{ $b->keterangan_kondisi ?? '' }}">
                                                Detail
                                            </button>
                                            @if($flagText !== null)
                                                <span class="inv-detail-flag">{{ $flagText }}</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if($bisaKelola)
            @php
                $oldKondisi = old('kondisi_kembali', 'Baik');
                $showPartialInit = $oldKondisi === 'Rusak';
                $showDendaInit = in_array($oldKondisi, ['Rusak', 'Hilang'], true);
                $logFilterTabs = [
                    'semua'  => 'Semua',
                    'keluar' => 'Keluar',
                    'baik'   => 'Kembali (Baik)',
                    'rusak'  => 'Kembali (Rusak)',
                    'hilang' => 'Hilang',
                ];
                $emptyLogMessages = [
                    'semua'  => 'Belum ada catatan barang keluar maupun pengembalian.',
                    'keluar' => 'Belum ada catatan barang keluar.',
                    'baik'   => 'Belum ada catatan pengembalian barang dalam kondisi baik.',
                    'rusak'  => 'Belum ada catatan pengembalian barang rusak.',
                    'hilang' => 'Belum ada catatan barang hilang.',
                ];
            @endphp
            <section class="inv-card" id="log-pergerakan" aria-label="Log Barang Keluar dan Pengembalian">
                <h2 class="inv-card-title">Log Barang Keluar &amp; Pengembalian</h2>

                @if($pesananList->isNotEmpty() && $allBarangList->isNotEmpty())
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:18px;">
                        <form action="{{ route('inventaris.keluar') }}" method="POST" class="inv-form-box">
                            @csrf
                            <h3 style="margin:0; font-size:1.05rem; color:#1f1b18;">Catat Barang Keluar</h3>
                            <div>
                                <label for="out_pesanan" class="inv-label">Pesanan</label>
                                <select id="out_pesanan" name="id_pesanan" required class="inv-input">
                                    @foreach($pesananList as $p)
                                        <option value="{{ $p->id_pesanan }}" {{ (string) old('id_pesanan') === (string) $p->id_pesanan ? 'selected' : '' }}>
                                            #{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="out_barang" class="inv-label">Barang</label>
                                <select id="out_barang" name="id_barang" required class="inv-input">
                                    @foreach($allBarangList as $b)
                                        <option value="{{ $b->id_barang }}" {{ (string) old('id_barang') === (string) $b->id_barang ? 'selected' : '' }}>
                                            [{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->jumlah_stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="out_jumlah" class="inv-label">Jumlah</label>
                                <input id="out_jumlah" type="number" name="jumlah" min="1" required class="inv-input">
                            </div>
                            <div>
                                <label for="out_catatan" class="inv-label">Catatan (opsional)</label>
                                <input id="out_catatan" type="text" name="catatan" maxlength="255" placeholder="Contoh: Dibawa tim dekor pagi" class="inv-input">
                            </div>
                            <button type="submit" class="inv-btn">Catat Keluar</button>
                        </form>

                        <form action="{{ route('inventaris.kembali') }}" method="POST" class="inv-form-box">
                            @csrf
                            <h3 style="margin:0; font-size:1.05rem; color:#1f1b18;">Catat Pengembalian</h3>
                            <div>
                                <label for="in_pesanan" class="inv-label">Pesanan</label>
                                <select id="in_pesanan" name="id_pesanan" required class="inv-input @error('id_pesanan') is-invalid @enderror">
                                    @foreach($pesananList as $p)
                                        <option value="{{ $p->id_pesanan }}" {{ (string) old('id_pesanan') === (string) $p->id_pesanan ? 'selected' : '' }}>
                                            #{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_pesanan')
                                    <span class="inv-field-error" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="in_barang" class="inv-label">Barang</label>
                                <select id="in_barang" name="id_barang" required class="inv-input @error('id_barang') is-invalid @enderror">
                                    @foreach($allBarangList as $b)
                                        <option value="{{ $b->id_barang }}" {{ (string) old('id_barang') === (string) $b->id_barang ? 'selected' : '' }}>
                                            [{{ $b->divisi ?? 'Dekor' }}] {{ $b->kode_barang }} - {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_barang')
                                    <span class="inv-field-error" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                                <div>
                                    <label for="in_jumlah" class="inv-label">Jumlah Total</label>
                                    <input id="in_jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah') }}" required class="inv-input @error('jumlah') is-invalid @enderror">
                                    @error('jumlah')
                                        <span class="inv-field-error" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="in_kondisi" class="inv-label">Kondisi Kembali</label>
                                    <select id="in_kondisi" name="kondisi_kembali" required class="inv-input @error('kondisi_kembali') is-invalid @enderror">
                                        <option value="Baik" {{ $oldKondisi === 'Baik' ? 'selected' : '' }}>Baik / Normal</option>
                                        <option value="Rusak" {{ $oldKondisi === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                        <option value="Hilang" {{ $oldKondisi === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                                    </select>
                                    @error('kondisi_kembali')
                                        <span class="inv-field-error" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div id="in_partial_wrap" {{ $showPartialInit ? '' : 'hidden' }}>
                                <label for="in_jumlah_rusak" class="inv-label">Jumlah Rusak (opsional untuk parsial)</label>
                                <input id="in_jumlah_rusak" type="number" name="jumlah_rusak" min="1" value="{{ old('jumlah_rusak') }}" placeholder="Kosongkan jika seluruh jumlah rusak" class="inv-input @error('jumlah_rusak') is-invalid @enderror" {{ $showPartialInit ? '' : 'disabled' }}>
                                <span class="inv-field-hint">Isi lebih kecil dari Jumlah Total bila sebagian baik dan sebagian rusak.</span>
                                @error('jumlah_rusak')
                                    <span class="inv-field-error" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <div id="in_denda_wrap" {{ $showDendaInit ? '' : 'hidden' }}>
                                <label for="in_nominal_denda" class="inv-label">Nominal Denda (Rp, opsional)</label>
                                <input id="in_nominal_denda" type="text" inputmode="numeric" data-rupiah name="nominal_denda" value="{{ old('nominal_denda') }}" placeholder="Contoh: 150.000" class="inv-input @error('nominal_denda') is-invalid @enderror" {{ $showDendaInit ? '' : 'disabled' }}>
                                @error('nominal_denda')
                                    <span class="inv-field-error" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="in_catatan" class="inv-label">
                                    Catatan Kondisi / Kerusakan <span id="in_catatan_req" {{ $oldKondisi === 'Rusak' ? '' : 'hidden' }} style="color:#8f251b; font-weight:600;">(wajib)</span>
                                </label>
                                <textarea id="in_catatan" name="catatan" rows="2" maxlength="255" placeholder="Jelaskan kondisi barang atau detail kerusakan" class="inv-input @error('catatan') is-invalid @enderror" {{ $oldKondisi === 'Rusak' ? 'required' : '' }}>{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <span class="inv-field-error" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="inv-btn inv-btn-success">Catat Kembali</button>
                        </form>
                    </div>
                @else
                    <div class="inv-notice" style="margin-bottom:0;">
                        Belum ada pesanan aktif (Booked) atau barang inventaris untuk mencatat pergerakan baru.
                    </div>
                @endif

                <hr class="inv-log-divider">

                <h3 style="margin:0 0 12px; font-size:1.1rem; color:#1f1b18;">Riwayat Pergerakan Barang</h3>

                <nav class="inv-log-tabs" aria-label="Filter status log barang">
                    @foreach($logFilterTabs as $tabKey => $tabLabel)
                        @php
                            $tabParams = array_filter([
                                'divisi'     => $activeDivisi !== 'Semua' ? $activeDivisi : null,
                                'kategori'   => $activeKategori !== '' ? $activeKategori : null,
                                'q'          => $search !== '' ? $search : null,
                                'log_status' => $tabKey !== 'semua' ? $tabKey : null,
                            ], fn ($v) => $v !== null);
                        @endphp
                        <a href="{{ route('inventaris.index', $tabParams) }}#log-pergerakan"
                           class="inv-log-tab {{ $activeLogStatus === $tabKey ? 'active' : '' }}"
                           @if($activeLogStatus === $tabKey) aria-current="page" @endif>
                            <span>{{ $tabLabel }}</span>
                            <span class="inv-log-count">{{ $logCounts[$tabKey] ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>

                @if($pergerakanList->isEmpty())
                    <div class="inv-empty" role="status">
                        <p style="margin:0; font-weight:500; color:#1f1b18;">{{ $emptyLogMessages[$activeLogStatus] ?? $emptyLogMessages['semua'] }}</p>
                    </div>
                @else
                    <div class="inv-table-wrap">
                        <table class="inv-log-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Pesanan / Klien</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Petugas</th>
                                    <th>Kondisi &amp; Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pergerakanList as $log)
                                    @php
                                        $isKeluar = $log->jenis_pergerakan === 'Keluar';
                                        $kondisiRaw = $log->kondisi_kembali;
                                        $isRusak = !$isKeluar && $kondisiRaw === 'Rusak';
                                        $isHilang = !$isKeluar && $kondisiRaw === 'Hilang';
                                        $isBaik = !$isKeluar && $kondisiRaw === 'Baik';

                                        if ($isKeluar) {
                                            $badgeClass = 'inv-status-keluar';
                                            $badgeLabel = 'Keluar';
                                        } elseif ($isBaik) {
                                            $badgeClass = 'inv-status-baik';
                                            $badgeLabel = 'Kembali (Baik)';
                                        } elseif ($isRusak) {
                                            $badgeClass = 'inv-status-rusak';
                                            $badgeLabel = 'Kembali (Rusak)';
                                        } elseif ($isHilang) {
                                            $badgeClass = 'inv-status-hilang';
                                            $badgeLabel = 'Hilang';
                                        } else {
                                            $badgeClass = 'inv-status-legacy';
                                            $badgeLabel = 'Kembali';
                                        }

                                        $linkedDenda = $log->denda;
                                        if (!$linkedDenda && ($isRusak || $isHilang)) {
                                            $legacyKey = $log->id_pesanan . '|' . $log->id_barang . '|' . $kondisiRaw;
                                            $linkedDenda = $legacyDendaMap->get($legacyKey)?->first();
                                        }

                                        $catatanText = trim((string) ($log->catatan ?? ''));
                                        $hasDenda = $linkedDenda && (float) $linkedDenda->nominal > 0;
                                    @endphp
                                    <tr class="{{ $isRusak ? 'inv-row-rusak' : '' }}">
                                        <td style="white-space:nowrap; font-variant-numeric:tabular-nums;">
                                            {{ $log->tanggal ? \Carbon\Carbon::parse($log->tanggal)->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td>
                                            <span class="inv-status-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            #{{ $log->id_pesanan }}
                                            @if($log->pesanan?->klien?->nama_klien)
                                                <div style="font-size:0.82rem; color:#5c4b43;">{{ $log->pesanan->klien->nama_klien }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="font-weight:500;">{{ $log->barang?->nama_barang ?? '-' }}</div>
                                            <div style="font-size:0.8rem; color:#5c4b43;">{{ $log->barang?->kode_barang ?? '-' }} &middot; {{ $log->barang?->divisi ?? 'Dekor' }}</div>
                                        </td>
                                        <td style="white-space:nowrap; font-variant-numeric:tabular-nums;">{{ $log->jumlah }}</td>
                                        <td style="white-space:nowrap;">{{ $log->penanggungJawab?->nama_lengkap ?? '-' }}</td>
                                        <td style="min-width:220px;">
                                            @if($catatanText !== '')
                                                <p class="inv-note-text">{{ $catatanText }}</p>
                                            @elseif(!$hasDenda)
                                                <span class="inv-note-empty">-</span>
                                            @endif
                                            @if($hasDenda)
                                                <span class="inv-denda-tag">Denda: {{ \App\Support\WeddingConfig::rupiah($linkedDenda->nominal) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
    @endif
</div>

<div id="modalDetailKondisi" class="inv-modal-backdrop" hidden>
    <div class="inv-modal" role="dialog" aria-modal="true" aria-labelledby="judulDetailKondisi">
        <div class="inv-modal-header">
            <div style="min-width:0;">
                <h2 id="judulDetailKondisi" class="inv-modal-title">Detail Kondisi Barang</h2>
                <div id="modalKondisiMeta" class="inv-modal-meta"></div>
            </div>
            <button type="button" class="inv-modal-close-icon" id="btnCloseKondisiIcon" aria-label="Tutup detail kondisi">&times;</button>
        </div>
        <div class="inv-modal-body" id="modalKondisiBody">
            <div class="inv-modal-state">Memuat detail kondisi...</div>
        </div>
        <div class="inv-modal-footer">
            <button type="button" class="inv-modal-close-btn" id="btnCloseKondisiFooter">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var modalBackdrop = document.getElementById('modalDetailKondisi');
        var modalTitle = document.getElementById('judulDetailKondisi');
        var modalMeta = document.getElementById('modalKondisiMeta');
        var modalBody = document.getElementById('modalKondisiBody');
        var btnCloseIcon = document.getElementById('btnCloseKondisiIcon');
        var btnCloseFooter = document.getElementById('btnCloseKondisiFooter');
        if (!modalBackdrop || !modalBody) return;

        var lastTrigger = null;
        var activeUrl = null;
        var activeFallback = null;
        var fetchController = null;

        function statusClassFor(labelOrKey) {
            var k = String(labelOrKey || '').toLowerCase();
            if (k.indexOf('rusak') !== -1 || k.indexOf('perbaikan') !== -1) return 'inv-status-rusak';
            if (k.indexOf('hilang') !== -1) return 'inv-status-hilang';
            if (k.indexOf('baik') !== -1) return 'inv-status-baik';
            if (k.indexOf('normal') !== -1 || k.indexOf('keluar') !== -1) return 'inv-status-keluar';
            return 'inv-status-legacy';
        }

        function el(tag, className, text) {
            var node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined && text !== null) node.textContent = text;
            return node;
        }

        function clearNode(node) {
            while (node.firstChild) node.removeChild(node.firstChild);
        }

        function renderHeader(barang) {
            modalTitle.textContent = (barang.kode_barang || '-') + ' — ' + (barang.nama_barang || '-');
            clearNode(modalMeta);

            var divisiBadge = el(
                'span',
                'inv-badge ' + (barang.divisi === 'MUA' ? 'inv-badge-mua' : 'inv-badge-dekor'),
                barang.divisi || 'Dekor'
            );
            modalMeta.appendChild(divisiBadge);

            modalMeta.appendChild(el('span', '', 'Kategori: ' + (barang.kategori || '-')));
            modalMeta.appendChild(el('span', '', 'Stok saat ini: ' + (barang.jumlah_stok ?? 0) + ' unit'));
        }

        function renderContent(barang, riwayat, isManagerMode) {
            renderHeader(barang);
            clearNode(modalBody);

            var summary = el('div', 'inv-modal-summary');
            summary.appendChild(el('h3', 'inv-modal-section-title', 'Kondisi Saat Ini'));

            var badgeRow = el('div', '');
            badgeRow.appendChild(el('span', 'inv-status-badge ' + statusClassFor(barang.kondisi), barang.kondisi || '-'));
            summary.appendChild(badgeRow);

            var ketText = barang.keterangan_kondisi && String(barang.keterangan_kondisi).trim() !== ''
                ? String(barang.keterangan_kondisi).trim()
                : null;
            if (ketText) {
                summary.appendChild(el('p', 'inv-modal-desc', ketText));
            } else {
                summary.appendChild(el('p', 'inv-modal-desc is-empty', 'Belum ada keterangan kondisi tambahan yang dicatat.'));
            }
            modalBody.appendChild(summary);

            if (!isManagerMode) {
                return;
            }

            var histSection = el('div', 'inv-modal-history');
            histSection.appendChild(el('h3', 'inv-modal-section-title', 'Riwayat & Catatan Kerusakan / Pengembalian'));

            if (!riwayat || riwayat.length === 0) {
                histSection.appendChild(
                    el('div', 'inv-modal-state', 'Belum ada riwayat perubahan kondisi atau catatan kerusakan untuk barang ini.')
                );
            } else {
                riwayat.forEach(function (item) {
                    var isRusak = item.status_key === 'rusak';
                    var card = el('div', 'inv-modal-history-item' + (isRusak ? ' is-rusak' : ''));

                    var top = el('div', 'inv-modal-history-top');
                    var topLeft = el('div', 'inv-modal-history-meta');
                    topLeft.appendChild(el('span', 'inv-status-badge ' + statusClassFor(item.status_key || item.status_label), item.status_label || '-'));
                    topLeft.appendChild(el('span', '', 'Jumlah: ' + (item.jumlah ?? 0) + ' unit'));
                    top.appendChild(topLeft);
                    top.appendChild(el('span', '', item.tanggal || '-'));
                    card.appendChild(top);

                    if (item.id_pesanan) {
                        var refText = 'Pesanan #' + item.id_pesanan + (item.nama_klien ? ' — ' + item.nama_klien : '');
                        if (item.petugas) refText += ' · Petugas: ' + item.petugas;
                        card.appendChild(el('div', '', refText)).style.fontSize = '0.82rem';
                        card.lastChild.style.color = '#5c4b43';
                    }

                    if (item.catatan && String(item.catatan).trim() !== '') {
                        card.appendChild(el('p', 'inv-note-text', String(item.catatan).trim()));
                    } else if (!item.denda_formatted) {
                        card.appendChild(el('span', 'inv-note-empty', 'Tidak ada catatan tambahan.'));
                    }

                    if (item.denda_formatted) {
                        var dendaWrap = el('div', '');
                        dendaWrap.appendChild(el('span', 'inv-denda-tag', 'Denda: ' + item.denda_formatted));
                        card.appendChild(dendaWrap);
                    }

                    histSection.appendChild(card);
                });
            }

            modalBody.appendChild(histSection);
        }

        function renderLoading(barang) {
            renderHeader(barang);
            clearNode(modalBody);
            modalBody.appendChild(el('div', 'inv-modal-state', 'Memuat detail kondisi...'));
        }

        function renderError() {
            clearNode(modalBody);
            var box = el('div', 'inv-modal-state');
            box.appendChild(el('p', 'inv-modal-desc', 'Gagal memuat detail kondisi barang. Periksa koneksi lalu coba lagi.'));
            var retryBtn = el('button', 'btn-inv-detail', 'Muat Ulang');
            retryBtn.type = 'button';
            retryBtn.style.marginTop = '10px';
            retryBtn.addEventListener('click', function () {
                if (activeUrl && activeFallback) {
                    loadDetail(activeUrl, activeFallback);
                }
            });
            box.appendChild(retryBtn);
            modalBody.appendChild(box);
        }

        function loadDetail(url, fallbackBarang) {
            if (fetchController) {
                fetchController.abort();
            }
            fetchController = new AbortController();
            renderLoading(fallbackBarang);

            fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: fetchController.signal
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(function (data) {
                    renderContent(data.barang || fallbackBarang, data.riwayat || [], true);
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    renderError();
                });
        }

        function openModal(trigger) {
            lastTrigger = trigger;
            var fallbackBarang = {
                id_barang: trigger.getAttribute('data-id'),
                kode_barang: trigger.getAttribute('data-kode'),
                nama_barang: trigger.getAttribute('data-nama'),
                divisi: trigger.getAttribute('data-divisi'),
                kategori: trigger.getAttribute('data-kategori'),
                jumlah_stok: trigger.getAttribute('data-stok'),
                kondisi: trigger.getAttribute('data-kondisi'),
                keterangan_kondisi: trigger.getAttribute('data-keterangan') || null
            };
            activeFallback = fallbackBarang;
            activeUrl = trigger.getAttribute('data-url');

            modalBackdrop.hidden = false;
            document.body.style.overflow = 'hidden';

            if (activeUrl) {
                loadDetail(activeUrl, fallbackBarang);
            } else {
                renderContent(fallbackBarang, [], false);
            }

            if (btnCloseIcon) {
                btnCloseIcon.focus();
            }
        }

        function closeModal() {
            if (modalBackdrop.hidden) return;
            if (fetchController) {
                fetchController.abort();
                fetchController = null;
            }
            modalBackdrop.hidden = true;
            document.body.style.overflow = '';
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
            lastTrigger = null;
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.btn-inv-detail[data-id]') : null;
            if (btn) {
                openModal(btn);
            }
        });

        if (btnCloseIcon) btnCloseIcon.addEventListener('click', closeModal);
        if (btnCloseFooter) btnCloseFooter.addEventListener('click', closeModal);

        modalBackdrop.addEventListener('click', function (e) {
            if (e.target === modalBackdrop) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modalBackdrop.hidden) {
                closeModal();
            }
        });
    })();
</script>
@endpush

@if($bisaKelola && $pesananList->isNotEmpty() && $allBarangList->isNotEmpty())
@push('scripts')
<script>
    (function () {
        var kondisiSelect = document.getElementById('in_kondisi');
        var partialWrap = document.getElementById('in_partial_wrap');
        var partialInput = document.getElementById('in_jumlah_rusak');
        var dendaWrap = document.getElementById('in_denda_wrap');
        var dendaInput = document.getElementById('in_nominal_denda');
        var catatanInput = document.getElementById('in_catatan');
        var catatanReq = document.getElementById('in_catatan_req');
        if (!kondisiSelect) return;

        function syncReturnFields() {
            var val = kondisiSelect.value;
            var isRusak = val === 'Rusak';
            var isDenda = val === 'Rusak' || val === 'Hilang';

            if (partialWrap && partialInput) {
                partialWrap.hidden = !isRusak;
                partialInput.disabled = !isRusak;
                if (!isRusak) partialInput.value = '';
            }
            if (dendaWrap && dendaInput) {
                dendaWrap.hidden = !isDenda;
                dendaInput.disabled = !isDenda;
                if (!isDenda) dendaInput.value = '';
            }
            if (catatanInput) {
                catatanInput.required = isRusak;
            }
            if (catatanReq) {
                catatanReq.hidden = !isRusak;
            }
        }

        kondisiSelect.addEventListener('change', syncReturnFields);
        syncReturnFields();
    })();
</script>
@endpush
@endif
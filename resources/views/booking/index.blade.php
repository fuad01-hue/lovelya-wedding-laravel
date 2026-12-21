@extends('layouts.app')

@section('title', 'Kelola Pesanan - Lovelya Wedding')

@push('styles')
<style>
    .ord-shell {
        width: 100%;
        max-width: 1440px;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 24px;
    }
    .ord-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .ord-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .ord-summary-item {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 16px 18px;
    }
    .ord-summary-label {
        font-size: 0.84rem;
        color: #5C4B43;
        margin-bottom: 6px;
    }
    .ord-summary-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: #2C221E;
        font-variant-numeric: tabular-nums;
    }
    .ord-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .ord-filter-pill {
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
    .ord-filter-pill:hover {
        border-color: #9e472a;
        background: #FAF6F2;
    }
    .ord-filter-pill.active {
        background: #9e472a;
        border-color: #9e472a;
        color: #FFFFFF;
        font-weight: 600;
    }
    .ord-filter-pill:focus-visible,
    .ord-btn:focus-visible,
    .ord-link-btn:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .ord-count {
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
    .ord-filter-pill.active .ord-count {
        background: #FFFFFF;
        color: #9e472a;
    }
    .ord-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
    }
    .ord-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .ord-table {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
        font-size: 0.9rem;
    }
    .ord-table th {
        padding: 12px 10px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
        color: #3D312B;
        font-weight: 600;
    }
    .ord-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #F4EDE4;
        vertical-align: top;
    }
    .ord-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .ord-link-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 14px;
        border-radius: 9999px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .ord-empty {
        text-align: center;
        padding: 36px 16px;
        color: #5C4B43;
        background: #FAF6F2;
        border: 1px dashed #D8CBB8;
        border-radius: 12px;
    }
    @media (max-width: 640px) {
        .ord-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .ord-card {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="ord-shell">
    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px;">
        <h1 style="margin:0; font-size:1.85rem; color:#2C221E;">Kelola Pesanan &amp; Jadwal</h1>
        @if($isOwner)
            <a href="{{ route('laporan.index') }}" class="ord-link-btn" style="background:#FFFFFF; color:#2C221E; border:1px solid #C8B8A8;">
                Rekap &amp; Cetak Laporan
            </a>
        @endif
    </div>

    @if($isOwner && $rekapOwner)
        <section class="ord-summary-grid" aria-label="Ringkasan Keuangan Owner">
            <div class="ord-summary-item">
                <div class="ord-summary-label">Total Dana Masuk (Aktif)</div>
                <div class="ord-summary-value" style="color:#135E32;">{{ \App\Support\WeddingConfig::rupiah($rekapOwner['total_terkumpul']) }}</div>
            </div>
            <div class="ord-summary-item">
                <div class="ord-summary-label">Total Sisa Belum Lunas</div>
                <div class="ord-summary-value" style="color:#8A340F;">{{ \App\Support\WeddingConfig::rupiah($rekapOwner['total_belum_lunas']) }}</div>
            </div>
            <div class="ord-summary-item">
                <div class="ord-summary-label">Rekap Piutang (Acara Selesai)</div>
                <div class="ord-summary-value" style="color:#5B21B6;">{{ \App\Support\WeddingConfig::rupiah($rekapOwner['total_piutang']) }}</div>
            </div>
        </section>
    @endif

    @if($errors->any())
        <div class="lw-alert lw-alert-danger" style="margin-bottom:16px;" role="alert">
            <strong>Gagal memproses permintaan:</strong>
            <ul style="margin:6px 0 0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ord-card">
        <h2 style="margin:0 0 14px; font-size:1.25rem; color:#2C221E;">Tambah Pesanan Baru</h2>
        <form action="{{ route('pesanan.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:12px;">
            @csrf
            <div>
                <label for="id_klien" style="display:block; font-size:0.85rem; margin-bottom:4px;">Klien</label>
                <select id="id_klien" name="id_klien" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($klienList as $k)
                        <option value="{{ $k->id_klien }}" {{ (string) old('id_klien') === (string) $k->id_klien ? 'selected' : '' }}>
                            {{ $k->nama_klien }} ({{ $k->no_telepon }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="id_paket" style="display:block; font-size:0.85rem; margin-bottom:4px;">Paket Layanan</label>
                <select id="id_paket" name="id_paket" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($paketList as $p)
                        <option value="{{ $p['id_paket'] }}" {{ (string) old('id_paket') === (string) $p['id_paket'] ? 'selected' : '' }}>
                            {{ $p['nama_paket'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal_acara" style="display:block; font-size:0.85rem; margin-bottom:4px;">Tanggal Acara</label>
                <input id="tanggal_acara" type="date" name="tanggal_acara" value="{{ old('tanggal_acara') }}" required style="width:100%; box-sizing:border-box; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div>
                <label for="slot_waktu" style="display:block; font-size:0.85rem; margin-bottom:4px;">Slot Waktu</label>
                <select id="slot_waktu" name="slot_waktu" required style="width:100%; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                    @foreach($slots as $s)
                        <option value="{{ $s }}" {{ old('slot_waktu') === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="lokasi_acara" style="display:block; font-size:0.85rem; margin-bottom:4px;">Lokasi Acara</label>
                <input id="lokasi_acara" type="text" name="lokasi_acara" value="{{ old('lokasi_acara') }}" required style="width:100%; box-sizing:border-box; min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="display:flex; align-items:flex-end;">
                <button type="submit" class="ord-btn" style="width:100%; min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:9999px; font-weight:600; cursor:pointer;">
                    Simpan Pesanan
                </button>
            </div>
        </form>
    </div>

    <div class="ord-card">
        <h2 style="margin:0 0 14px; font-size:1.25rem; color:#2C221E;">Daftar Pesanan</h2>

        <nav class="ord-filter-bar" aria-label="Filter status pesanan">
            @foreach($filterLabels as $key => $label)
                <a href="{{ route('pesanan.index', ['filter' => $key]) }}"
                   class="ord-filter-pill {{ $activeFilter === $key ? 'active' : '' }}"
                   aria-current="{{ $activeFilter === $key ? 'page' : 'false' }}">
                    <span>{{ $label }}</span>
                    <span class="ord-count">{{ $filterCounts[$key] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        @if($pesananList->isEmpty())
            <div class="ord-empty">
                <p style="margin:0; font-size:0.98rem; font-weight:500;">Tidak ada pesanan pada filter ini.</p>
                <p style="margin:6px 0 0; font-size:0.86rem;">Silakan pilih tab filter lain atau tampilkan semua pesanan.</p>
            </div>
        @else
            <div class="ord-table-wrap">
                <table class="ord-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal Acara</th>
                            <th>Klien</th>
                            <th>Paket</th>
                            <th>Tagihan / Sisa</th>
                            <th>Status Tindak Lanjut</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesananList as $row)
                            @php
                                $waLink = $row->follow_up_wa_url;
                                $batasDp = $row->batas_dp_efektif;
                            @endphp
                            <tr>
                                <td><strong>#{{ $row->id_pesanan }}</strong></td>
                                <td>
                                    {{ \App\Support\WeddingConfig::tanggalIndo($row->tanggal_acara) }}
                                    <br><small style="color:#5C4B43;">{{ $row->slot_waktu }}</small>
                                </td>
                                <td>
                                    {{ $row->klien->nama_klien ?? '-' }}
                                    @if(!empty($row->klien->no_telepon))
                                        <br><small style="color:#5C4B43;">{{ $row->klien->no_telepon }}</small>
                                    @endif
                                </td>
                                <td>{{ $row->paket->nama_paket ?? ('Paket #' . $row->id_paket) }}</td>
                                <td style="font-variant-numeric:tabular-nums;">
                                    <strong>{{ \App\Support\WeddingConfig::rupiah($row->total_tagihan) }}</strong>
                                    @if($row->status_pembayaran !== 'Lunas' && $row->status_pesanan !== 'Dibatalkan')
                                        <br><small style="color:#8A340F;">Sisa: {{ \App\Support\WeddingConfig::rupiah($row->sisa_tagihan) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="ord-badge" style="{{ $row->status_badge_style }}">
                                        {{ $row->status_tindak_lanjut_label }}
                                    </span>
                                    <div style="margin-top:4px; font-size:0.78rem; color:#5C4B43;">
                                        Pesanan: {{ $row->status_pesanan }} | Bayar: {{ $row->status_pembayaran }}
                                    </div>
                                    @if($row->status_pesanan === 'Booked' && $row->status_pembayaran === 'Belum Bayar')
                                        <div style="margin-top:2px; font-size:0.78rem; color:#5C4B43;">
                                            @if($batasDp)
                                                Batas DP: {{ $batasDp->format('d M Y, H:i') }}
                                            @else
                                                Batas DP: mengikuti tanggal acara
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="ord-actions">
                                        <a href="{{ route('pesanan.detail', $row->id_pesanan) }}"
                                           class="ord-link-btn"
                                           style="background:#9e472a; color:#FFFFFF;">
                                            Detail
                                        </a>
                                        @if(in_array($row->status_tindak_lanjut_key, ['belum_bayar', 'lewat_batas_dp', 'perlu_pelunasan', 'piutang'], true))
                                            @if($waLink)
                                                <a href="{{ $waLink }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="ord-link-btn"
                                                   style="background:#135E32; color:#FFFFFF;">
                                                    Follow-Up WA
                                                </a>
                                            @else
                                                <span style="font-size:0.78rem; color:#5C4B43;">No. WA kosong</span>
                                            @endif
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
</div>
@endsection

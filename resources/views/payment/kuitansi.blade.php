@extends('layouts.app')

@section('title', 'Kuitansi ' . $pembayaran->no_kuitansi)

@section('content')
@php
    $klien = $pembayaran->pesanan->klien ?? null;
    $nominalFormatted = \App\Support\WeddingConfig::rupiah($pembayaran->nominal);
    $tanggalFormatted = $pembayaran->tanggal_bayar
        ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d M Y')
        : '-';
@endphp

<style>
    .kuitansi-page {
        padding: 40px 20px 64px;
        min-height: calc(100vh - 76px);
    }

    .kuitansi-sheet {
        max-width: 760px;
        margin: 0 auto;
        background: #F4F1EC;
        color: #2C221E;
        padding: 56px 56px 52px;
        box-shadow: 0 18px 48px rgba(44, 34, 30, 0.08);
        border: 1px solid #E6DFD5;
    }

    .kuitansi-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 44px;
    }

    .kuitansi-logo {
        width: 76px;
        height: 76px;
        object-fit: contain;
        display: block;
    }

    .kuitansi-title {
        margin: 0;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 3rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        line-height: 1;
        color: #1F1916;
        text-transform: uppercase;
    }

    .kuitansi-meta {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 48px;
        font-size: 0.9rem;
        line-height: 1.55;
    }

    .kuitansi-meta-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #1F1916;
        margin: 0 0 6px;
    }

    .kuitansi-meta-left p,
    .kuitansi-meta-right p {
        margin: 0;
        color: #4A3B34;
    }

    .kuitansi-meta-right {
        text-align: right;
        white-space: nowrap;
    }

    .kuitansi-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        font-size: 0.9rem;
    }

    .kuitansi-table thead th {
        text-align: left;
        font-weight: 700;
        font-size: 0.8rem;
        color: #1F1916;
        padding: 12px 0;
        border-top: 1px solid #3E3631;
        border-bottom: 1px solid #3E3631;
    }

    .kuitansi-table tbody td {
        padding: 16px 0;
        color: #3E3631;
        border-bottom: 1px solid #594F48;
        vertical-align: top;
    }

    .kuitansi-table .col-num {
        text-align: right;
        white-space: nowrap;
        width: 18%;
    }

    .kuitansi-table .col-qty {
        text-align: center;
        width: 12%;
    }

    .kuitansi-summary {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 56px;
    }

    .kuitansi-summary-box {
        width: 260px;
        max-width: 100%;
        font-size: 0.9rem;
    }

    .kuitansi-summary-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        color: #4A3B34;
    }

    .kuitansi-summary-row.total {
        margin-top: 8px;
        padding-top: 12px;
        border-top: 1px solid #3E3631;
        font-size: 1.15rem;
        font-weight: 700;
        color: #1F1916;
    }

    .kuitansi-thanks {
        margin: 0 0 56px;
        font-size: 1.15rem;
        color: #2C221E;
        letter-spacing: 0.01em;
    }

    .kuitansi-footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        font-size: 0.85rem;
        line-height: 1.55;
    }

    .kuitansi-footer-left p {
        margin: 0;
        color: #4A3B34;
    }

    .kuitansi-footer-right {
        text-align: right;
        max-width: 300px;
    }

    .kuitansi-brand-name {
        margin: 0 0 4px;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.45rem;
        font-weight: 600;
        color: #1F1916;
    }

    .kuitansi-brand-address {
        margin: 0;
        color: #4A3B34;
    }

    .kuitansi-actions {
        max-width: 760px;
        margin: 24px auto 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .kuitansi-btn-back {
        min-height: 44px;
        padding: 0 22px;
        background: transparent;
        color: #4A3B34;
        border: 1px solid #CBBFB3;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .kuitansi-btn-back:hover {
        background: #EFE9E1;
        color: #2C221E;
    }

    .kuitansi-btn-print {
        min-height: 44px;
        padding: 0 24px;
        background: #9e472a;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
    }

    .kuitansi-btn-print:hover {
        background: #843920;
    }

    @media (max-width: 640px) {
        .kuitansi-sheet {
            padding: 32px 22px 28px;
        }

        .kuitansi-header {
            margin-bottom: 32px;
        }

        .kuitansi-title {
            font-size: 2.2rem;
        }

        .kuitansi-meta,
        .kuitansi-footer {
            flex-direction: column;
            align-items: flex-start;
        }

        .kuitansi-meta-right,
        .kuitansi-footer-right {
            text-align: left;
            max-width: none;
        }

        .kuitansi-table .col-qty {
            width: auto;
            padding-left: 8px;
            padding-right: 8px;
        }

        .kuitansi-table .col-num {
            width: auto;
            padding-left: 8px;
        }

        .kuitansi-actions {
            flex-direction: column-reverse;
            justify-content: stretch;
        }

        .kuitansi-btn-back,
        .kuitansi-btn-print {
            width: 100%;
        }
    }

    @media print {
        body {
            background: #FFFFFF !important;
        }

        .lw-navbar,
        .kuitansi-actions,
        .lw-wa-float,
        .whatsapp-float {
            display: none !important;
        }

        .kuitansi-page {
            padding: 0 !important;
            min-height: auto !important;
        }

        .kuitansi-sheet {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 36px 40px !important;
            box-shadow: none !important;
            border: none !important;
            background: #F4F1EC !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="kuitansi-page">
    <div class="kuitansi-sheet">
        <div class="kuitansi-header">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo Lovelya Wedding" class="kuitansi-logo">
            <h1 class="kuitansi-title">Kuitansi</h1>
        </div>

        <div class="kuitansi-meta">
            <div class="kuitansi-meta-left">
                <p class="kuitansi-meta-label">Ditagih Kepada:</p>
                <p><strong>{{ $klien->nama_klien ?? '-' }}</strong></p>
                @if(!empty($klien->no_hp))
                    <p>{{ $klien->no_hp }}</p>
                @endif
                @if(!empty($klien->alamat))
                    <p>{{ $klien->alamat }}</p>
                @endif
            </div>
            <div class="kuitansi-meta-right">
                <p>No. Kuitansi: {{ $pembayaran->no_kuitansi }}</p>
                <p>{{ $tanggalFormatted }}</p>
            </div>
        </div>

        <table class="kuitansi-table">
            <thead>
                <tr>
                    <th>Rincian</th>
                    <th class="col-qty">Jumlah</th>
                    <th class="col-num">Harga Satuan</th>
                    <th class="col-num">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Pembayaran Layanan Wedding Organizer
                        @if(!empty($pembayaran->keterangan))
                            <br><small style="color:#6E5F56;">{{ $pembayaran->keterangan }}</small>
                        @endif
                    </td>
                    <td class="col-qty">1</td>
                    <td class="col-num">{{ $nominalFormatted }}</td>
                    <td class="col-num">{{ $nominalFormatted }}</td>
                </tr>
            </tbody>
        </table>

        <div class="kuitansi-summary">
            <div class="kuitansi-summary-box">
                <div class="kuitansi-summary-row">
                    <span>Subtotal</span>
                    <span>{{ $nominalFormatted }}</span>
                </div>
                <div class="kuitansi-summary-row total">
                    <span>Total</span>
                    <span>{{ $nominalFormatted }}</span>
                </div>
            </div>
        </div>

        <p class="kuitansi-thanks">Terima kasih!</p>

        <div class="kuitansi-footer">
            <div class="kuitansi-footer-left">
                <p class="kuitansi-meta-label">Info Pembayaran</p>
                <p>Metode: {{ $pembayaran->metode_bayar ?? '-' }}</p>
                <p>Status: {{ $pembayaran->status_pembayaran ?? '-' }}</p>
                <p>Tanggal Bayar: {{ $tanggalFormatted }}</p>
            </div>
            <div class="kuitansi-footer-right">
                <p class="kuitansi-brand-name">Lovelya Wedding</p>
                <p class="kuitansi-brand-address">Jl. Medan - Banda Aceh, Blang Crum, Kec. Muara Dua, Kota Lhokseumawe, Aceh 24355</p>
            </div>
        </div>
    </div>

    <div class="kuitansi-actions">
        <a href="{{ url()->previous() }}" class="kuitansi-btn-back" onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }">Kembali</a>
        <button type="button" class="kuitansi-btn-print" onclick="window.print()">Cetak Kuitansi</button>
    </div>
</div>
@endsection

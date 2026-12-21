@extends('layouts.app')

@section('title', 'Jadwal Tim Lapangan - Lovelya Wedding')

@push('styles')
<style>
    .jt-shell {
        width: 100%;
        max-width: 1440px;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 24px;
    }
    .jt-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .jt-title {
        margin: 0;
        font-size: 1.85rem;
        color: #2C221E;
    }
    .jt-pill-count {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 9999px;
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
        font-size: 0.88rem;
        font-weight: 600;
    }
    .jt-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .jt-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .jt-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        font-size: 0.9rem;
        color: #2C221E;
    }
    .jt-table th {
        padding: 12px 10px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
        white-space: nowrap;
    }
    .jt-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #F4EDE4;
        vertical-align: middle;
    }
    .jt-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .jt-badge-wait {
        background: #f4ebe7;
        color: #7c3424;
        border: 1px solid #e4d0c7;
    }
    .jt-badge-done {
        background: #e8f3ec;
        color: #135E32;
        border: 1px solid #c6e0cf;
    }
    .jt-btn {
        min-height: 44px;
        padding: 0 18px;
        border-radius: 9999px;
        border: none;
        background: #9e472a;
        color: #FFFFFF;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .jt-btn:hover {
        background: #7c3424;
    }
    .jt-btn:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .jt-empty {
        text-align: center;
        padding: 32px 16px;
        color: #5C4B43;
        background: #FAF6F2;
        border: 1px dashed #D8CBB8;
        border-radius: 12px;
    }
    .jt-meta {
        font-size: 0.82rem;
        color: #5C4B43;
        margin-top: 4px;
    }
    @media (max-width: 640px) {
        .jt-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .jt-card {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="jt-shell">
    <div class="jt-header">
        <h1 class="jt-title">Jadwal Tugas Saya ({{ $user->nama_lengkap }})</h1>
        @if(($belumDiterimaCount ?? 0) > 0)
            <span class="jt-pill-count">{{ $belumDiterimaCount }} tugas menunggu konfirmasi</span>
        @endif
    </div>

    <div class="jt-card">
        @if($tugas->isEmpty())
            <div class="jt-empty">
                <p style="margin:0; font-weight:500;">Belum ada jadwal tugas yang ditugaskan kepada Anda.</p>
                <p style="margin:6px 0 0; font-size:0.86rem;">Jadwal baru akan muncul otomatis saat Owner atau Admin menugaskan Anda pada sebuah acara.</p>
            </div>
        @else
            <div class="jt-table-wrap">
                <table class="jt-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Slot</th>
                            <th>Klien &amp; Paket</th>
                            <th>Lokasi</th>
                            <th>Peran Tugas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tugas as $t)
                            @php
                                $sudahDiterima = !empty($t->diterima_pada);
                            @endphp
                            <tr>
                                <td style="white-space:nowrap;">{{ $t->pesanan ? \App\Support\WeddingConfig::tanggalIndo($t->pesanan->tanggal_acara) : '-' }}</td>
                                <td style="white-space:nowrap;">{{ $t->pesanan->slot_waktu ?? '-' }}</td>
                                <td>
                                    <div>{{ $t->pesanan->klien->nama_klien ?? '-' }}</div>
                                    <div class="jt-meta">{{ $t->pesanan?->nama_paket_tampil ?? '-' }}</div>
                                </td>
                                <td>{{ $t->pesanan->lokasi_acara ?? '-' }}</td>
                                <td>{{ $t->peran_penugasan }}</td>
                                <td>
                                    @if($sudahDiterima)
                                        <span class="jt-badge jt-badge-done">Sudah Diterima</span>
                                        <div class="jt-meta">{{ \Carbon\Carbon::parse($t->diterima_pada)->format('d/m/Y H:i') }}</div>
                                    @else
                                        <span class="jt-badge jt-badge-wait">Menunggu Konfirmasi</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$sudahDiterima && ($t->pesanan?->status_pesanan === 'Booked'))
                                        <form action="{{ route('jadwal.tim.terima', $t->id_penugasan) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <button type="submit" class="jt-btn">Terima Tugas</button>
                                        </form>
                                    @else
                                        <span class="jt-meta">-</span>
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
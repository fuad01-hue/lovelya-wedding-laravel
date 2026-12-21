@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Lovelya Wedding')

@push('styles')
<style>
    .lw-dash-wrap {
        width: 100%;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 36px;
    }
    .lw-dash-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        margin-bottom: 24px;
    }
    .lw-dash-title {
        margin: 0 0 4px;
        font-size: 2rem;
        color: #2C221E;
    }
    .lw-dash-sub {
        margin: 0;
        color: #5C4B43;
        font-size: 0.95rem;
    }
    .lw-section-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #9e472a;
        margin: 0 0 10px;
    }
    .lw-rev-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .lw-ops-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .lw-charts-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    .lw-chart-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(107, 68, 35, 0.06);
    }
    .lw-chart-box {
        position: relative;
        height: 300px;
        width: 100%;
    }
    .lw-stat-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 6px 18px rgba(107, 68, 35, 0.06);
    }
    .lw-stat-card.highlight {
        background: linear-gradient(135deg, #FBF8F3 0%, #F4ECE1 100%);
        border-color: #DFC9AC;
    }
    .lw-stat-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: #5C4B43;
    }
    .lw-stat-val {
        font-size: 1.55rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        margin-top: 6px;
        line-height: 1.2;
    }
    .lw-stat-val.green { color: #15803D; }
    .lw-stat-val.terracotta { color: #9e472a; }
    .lw-stat-val.dark { color: #2C221E; }
    .lw-stat-val.amber { color: #B45309; }
    .lw-table-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(107, 68, 35, 0.06);
        overflow-x: auto;
    }
    .lw-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .lw-badge-ok { background: #ECFDF5; color: #15803D; }
    .lw-badge-warn { background: #FEF3C7; color: #B45309; }
    .lw-badge-muted { background: #F3EFEA; color: #5C4B43; }
    @media (max-width: 992px) {
        .lw-rev-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .lw-charts-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 640px) {
        .lw-dash-wrap {
            padding: 0 12px;
            margin-top: 16px;
        }
        .lw-rev-grid,
        .lw-ops-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $bisaLihatKeuangan = Auth::check() && Auth::user()->hasRole(['Pemilik', 'Owner', 'Administrator', 'Admin']);
@endphp

<div class="lw-dash-wrap">
    <div class="lw-dash-header">
        <div>
            <h1 class="lw-dash-title">Dashboard Operasional</h1>
            <p class="lw-dash-sub">
                @if($bisaLihatKeuangan)
                    Ringkasan pendapatan, pesanan, klien, dan inventaris Lovelya Wedding.
                @else
                    Ringkasan jadwal acara, klien, dan inventaris operasional Lovelya Wedding.
                @endif
            </p>
        </div>
        <div style="font-size: 0.85rem; color: #5C4B43; background: #FFFFFF; border: 1px solid #EDE4DA; padding: 8px 14px; border-radius: 999px;">
            {{ $user->nama_lengkap }} &middot; <strong>{{ $user->role }}</strong>
        </div>
    </div>

    @if($bisaLihatKeuangan)
        <div class="lw-section-label">Ringkasan Pendapatan</div>
        <div class="lw-rev-grid">
            <div class="lw-stat-card">
                <div class="lw-stat-label">Pendapatan Hari Ini</div>
                <div class="lw-stat-val green">{{ \App\Support\WeddingConfig::rupiah($ringkasan['pendapatan_hari_ini'] ?? 0) }}</div>
            </div>
            <div class="lw-stat-card">
                <div class="lw-stat-label">Pendapatan Minggu Ini</div>
                <div class="lw-stat-val green">{{ \App\Support\WeddingConfig::rupiah($ringkasan['pendapatan_minggu_ini'] ?? 0) }}</div>
            </div>
            <div class="lw-stat-card">
                <div class="lw-stat-label">Pendapatan Bulan Ini</div>
                <div class="lw-stat-val green">{{ \App\Support\WeddingConfig::rupiah($ringkasan['pendapatan_bulan_ini'] ?? 0) }}</div>
            </div>
            <div class="lw-stat-card highlight">
                <div class="lw-stat-label">Total Pendapatan Keseluruhan</div>
                <div class="lw-stat-val green">{{ \App\Support\WeddingConfig::rupiah($ringkasan['total_pendapatan'] ?? 0) }}</div>
            </div>
        </div>
    @endif

    <div class="lw-section-label">Ringkasan Operasional</div>
    <div class="lw-ops-grid">
        <div class="lw-stat-card">
            <div class="lw-stat-label">Pesanan Aktif (Booked)</div>
            <div class="lw-stat-val terracotta">{{ $ringkasan['total_pesanan_aktif'] ?? 0 }}</div>
        </div>
        <div class="lw-stat-card">
            <div class="lw-stat-label">Total Klien Terdaftar</div>
            <div class="lw-stat-val dark">{{ $ringkasan['total_klien'] ?? 0 }}</div>
        </div>
        <div class="lw-stat-card">
            <div class="lw-stat-label">Stok Menipis (&le; 5)</div>
            <div class="lw-stat-val amber">{{ $ringkasan['stok_menipis'] ?? 0 }}</div>
        </div>
    </div>

    @if($bisaLihatKeuangan)
        <div class="lw-section-label">Grafik Tren Pendapatan</div>
        <div class="lw-charts-grid">
            <div class="lw-chart-card">
                <h2 style="margin:0 0 12px; font-size:1.15rem; color:#2C221E;">Pendapatan 7 Hari Terakhir</h2>
                <div class="lw-chart-box">
                    <canvas id="lwChartHarian"></canvas>
                </div>
            </div>
            <div class="lw-chart-card">
                <h2 style="margin:0 0 12px; font-size:1.15rem; color:#2C221E;">Pendapatan 6 Bulan Terakhir</h2>
                <div class="lw-chart-box">
                    <canvas id="lwChartBulanan"></canvas>
                </div>
            </div>
        </div>
    @endif

    <div class="lw-table-card">
        <h2 style="margin:0 0 14px; font-size:1.4rem; color:#2C221E;">Jadwal Pesanan Terbaru</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.92rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left; color:#5C4B43;">
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Slot</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Paket</th>
                    <th style="padding:10px 8px;">Status</th>
                    @if($bisaLihatKeuangan)
                        <th style="padding:10px 8px;">Pembayaran</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalSemua as $row)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px; white-space:nowrap;">{{ \App\Support\WeddingConfig::tanggalIndo($row->tanggal_acara) }}</td>
                    <td style="padding:10px 8px;">{{ $row->slot_waktu }}</td>
                    <td style="padding:10px 8px; font-weight:500;">{{ $row->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ $row->paket->nama_paket ?? ('Paket #' . $row->id_paket) }}</td>
                    <td style="padding:10px 8px;">
                        <span class="lw-badge {{ $row->status_pesanan === 'Dibatalkan' ? 'lw-badge-muted' : 'lw-badge-ok' }}">
                            {{ $row->status_pesanan }}
                        </span>
                    </td>
                    @if($bisaLihatKeuangan)
                        <td style="padding:10px 8px;">
                            <span class="lw-badge {{ $row->status_pembayaran === 'Lunas' ? 'lw-badge-ok' : 'lw-badge-warn' }}">
                                {{ $row->status_pembayaran }}
                            </span>
                        </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="{{ $bisaLihatKeuangan ? 6 : 5 }}" style="padding:14px 8px; text-align:center; color:#5C4B43;">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@if($bisaLihatKeuangan)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    var formatRupiah = function (val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    };

    var commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function (ctx) { return formatRupiah(ctx.parsed.y); }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function (val) {
                        if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1).replace(/\.0$/, '') + ' jt';
                        if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' rb';
                        return 'Rp ' + val;
                    }
                },
                grid: { color: '#F3ECE4' }
            },
            x: {
                grid: { display: false }
            }
        }
    };

    var ctxHarian = document.getElementById('lwChartHarian');
    if (ctxHarian) {
        new Chart(ctxHarian, {
            type: 'bar',
            data: {
                labels: @json($chartHarianLabels ?? []),
                datasets: [{
                    data: @json($chartHarianData ?? []),
                    backgroundColor: '#9e472a',
                    borderRadius: 8,
                    maxBarThickness: 38
                }]
            },
            options: commonOptions
        });
    }

    var ctxBulanan = document.getElementById('lwChartBulanan');
    if (ctxBulanan) {
        new Chart(ctxBulanan, {
            type: 'line',
            data: {
                labels: @json($chartBulananLabels ?? []),
                datasets: [{
                    data: @json($chartBulananData ?? []),
                    borderColor: '#9e472a',
                    backgroundColor: 'rgba(214, 174, 102, 0.22)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#9e472a',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: commonOptions
        });
    }
})();
</script>
@endpush
@endif
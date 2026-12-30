@extends('layouts.app')

@section('title', 'Bukti Pemesanan #' . $pesanan->id_pesanan . ' - Lovelya Wedding')

@section('content')
@php
    $klien = $pesanan->klien;
    $totalTagihan = (float) $pesanan->total_tagihan;
    $totalDibayar = (float) $pesanan->total_dibayar;
    $sisaTagihan = max(0.0, $totalTagihan - $totalDibayar);

    $minimalDp = (int) ceil($totalTagihan * 0.30);
    $rencanaNominal = $pesanan->nominal_rencana_dp !== null
        ? (float) $pesanan->nominal_rencana_dp
        : (float) $minimalDp;
    $rencanaPersen = $pesanan->persen_dp ?? ($pesanan->skema_pembayaran === 'lunas' ? 100 : 30);
    $rencanaLabel = $pesanan->skema_pembayaran === 'lunas'
        ? 'Lunas 100%'
        : 'DP ' . $rencanaPersen . '%';

    if ($totalDibayar <= 0) {
        $judulDokumen = 'BUKTI PEMESANAN & TAGIHAN';
        $statusLabel = 'Belum Bayar';
        $statusStyle = 'background:#fef9c3; color:#854d0e; border:1px solid #fde047;';
    } elseif ($sisaTagihan <= 0) {
        $judulDokumen = 'KUITANSI PEMBAYARAN (LUNAS)';
        $statusLabel = 'Lunas';
        $statusStyle = 'background:#E6F4EA; color:#15803d; border:1px solid #B7DEC5;';
    } else {
        $judulDokumen = 'KUITANSI PEMBAYARAN (DP)';
        $statusLabel = 'DP';
        $statusStyle = 'background:#E8F1FB; color:#1E4273; border:1px solid #BDD4F2;';
    }

    $formatTglWaktuIndo = function ($dt) {
        if (!$dt) return '-';
        $c = $dt instanceof \Carbon\Carbon ? $dt->copy() : \Carbon\Carbon::parse($dt);
        $bulan = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        return $c->format('d') . ' ' . ($bulan[(int) $c->format('n')] ?? $c->format('M')) . ' ' . $c->format('Y, H:i');
    };

    $tglPesan = $pesanan->created_at ? $formatTglWaktuIndo($pesanan->created_at) : $formatTglWaktuIndo(now());
    $batasDp = $pesanan->batas_dp_efektif ? $formatTglWaktuIndo($pesanan->batas_dp_efektif) : '-';
    $tglAcara = \App\Support\WeddingConfig::tanggalIndo((string) $pesanan->tanggal_acara);

    $waText = "Halo Lovelya Wedding, saya ingin konfirmasi pembayaran untuk:\n"
        . "- ID Pesanan: #" . $pesanan->id_pesanan . "\n"
        . "- Nama Pemesan: " . ($klien->nama_klien ?? '-') . "\n"
        . "- Paket: " . $pesanan->nama_paket_tampil . "\n"
        . "- Tanggal Acara: " . $tglAcara . "\n"
        . "- Slot Waktu: " . $pesanan->slot_waktu . "\n"
        . "- Rencana Bayar (" . $rencanaLabel . "): " . \App\Support\WeddingConfig::rupiah($rencanaNominal);
    $waConfirmUrl = 'https://wa.me/6285178026366?text=' . rawurlencode($waText);
@endphp

<style>
    .bukti-page {
        padding: 36px 20px calc(64px + env(safe-area-inset-bottom));
        min-height: calc(100vh - 76px);
        box-sizing: border-box;
    }
    .bukti-sheet {
        max-width: 780px;
        margin: 0 auto;
        background: #F4F1EC;
        color: #1F1B18;
        padding: 48px 52px;
        box-shadow: 0 18px 48px rgba(44, 34, 30, 0.08);
        border: 1px solid #E6DFD5;
        box-sizing: border-box;
    }
    .bukti-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 24px;
        border-bottom: 1px solid #3E3631;
        margin-bottom: 24px;
    }
    .bukti-brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .bukti-monogram {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        border: 1.5px solid #8b3e20;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #8b3e20;
        flex-shrink: 0;
    }
    .bukti-brand-name {
        margin: 0;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.65rem;
        font-weight: 700;
        color: #1F1B18;
        line-height: 1.1;
    }
    .bukti-brand-sub {
        margin: 2px 0 0;
        font-size: 0.82rem;
        color: #4A3B34;
    }
    .bukti-brand-contact {
        margin: 4px 0 0;
        font-size: 0.78rem;
        color: #4A3B34;
        line-height: 1.45;
    }
    .bukti-doc-head {
        text-align: right;
    }
    .bukti-title {
        margin: 0 0 8px;
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 1.55rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        color: #1F1B18;
        line-height: 1.2;
    }
    .bukti-status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .bukti-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        padding: 14px 16px;
        background: #FFFFFF;
        border: 1px solid #E4D9CC;
        border-radius: 8px;
        margin-bottom: 24px;
        font-size: 0.86rem;
    }
    .bukti-meta-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #5C4B43;
        margin-bottom: 2px;
    }
    .bukti-cols,
    .bukti-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
        font-size: 0.88rem;
        line-height: 1.55;
    }
    .bukti-col-title {
        margin: 0 0 8px;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #1F1B18;
        border-bottom: 1px solid #D8CBB8;
        padding-bottom: 4px;
    }
    .bukti-col p {
        margin: 0 0 4px;
        color: #3E3631;
    }
    .bukti-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
        margin-bottom: 20px;
    }
    .bukti-table th,
    .bukti-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #D8CBB8;
    }
    .bukti-table thead th {
        text-align: left;
        font-weight: 700;
        border-top: 1px solid #3E3631;
        border-bottom: 1px solid #3E3631;
        color: #1F1B18;
    }
    .bukti-num {
        text-align: right;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .bukti-table tr.row-sisa td {
        border-top: 1.5px solid #3E3631;
        border-bottom: none;
        font-size: 1.02rem;
        font-weight: 700;
        color: #8b3e20;
    }
    .bukti-history {
        margin-top: 8px;
        padding: 12px 14px;
        background: #FFFFFF;
        border: 1px solid #E4D9CC;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    .bukti-actions {
        max-width: 780px;
        margin: 20px auto 0;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
    }
    .bukti-btn {
        min-height: 44px;
        padding: 0 20px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: none;
        box-sizing: border-box;
    }
    .bukti-btn:focus-visible {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .bukti-btn-back {
        background: transparent;
        color: #4A3B34;
        border: 1px solid #CBBFB3;
    }
    .bukti-btn-wa {
        background: #135E32;
        color: #FFFFFF;
    }
    .bukti-btn-print {
        background: #8b3e20;
        color: #FFFFFF;
    }
    .bukti-sumber-badge {
        display: inline-block;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        background: #fef9c3;
        color: #854d0e;
        margin-left: 4px;
    }
    @media (prefers-reduced-motion: reduce) {
        .bukti-page *,
        .bukti-page *::before,
        .bukti-page *::after {
            transition: none !important;
            animation: none !important;
        }
    }
    @media (max-width: 640px) {
        .bukti-page { padding: 20px 12px calc(48px + env(safe-area-inset-bottom)); overflow-x: hidden; }
        .bukti-sheet { padding: 24px 18px; }
        .bukti-header { flex-direction: column; }
        .bukti-doc-head { text-align: left; }
        .bukti-cols,
        .bukti-grid { grid-template-columns: 1fr; gap: 16px; }
        .bukti-actions { flex-direction: column-reverse; align-items: stretch; }
        .bukti-btn { width: 100%; }
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 9mm;
        }
        html,
        body,
        .bukti-sheet,
        .bukti-status-badge,
        .bukti-sumber-badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        html,
        body {
            background: #FFFFFF !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .lw-navbar,
        footer,
        .lw-float-stack,
        .floating-contact,
        .no-print {
            display: none !important;
        }
        .bukti-page {
            padding: 0 !important;
            min-height: auto !important;
        }
        .bukti-sheet {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 14px 18px !important;
            box-shadow: none !important;
            border: none !important;
            background: #FFFFFF !important;
            font-size: 9pt !important;
            line-height: 1.3 !important;
        }
        .bukti-sheet a,
        .bukti-sheet a:visited {
            color: inherit !important;
            text-decoration: none !important;
        }
        .bukti-header,
        .bukti-meta,
        .bukti-grid,
        .bukti-cols,
        .rincian-box,
        .riwayat-box,
        .bukti-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .bukti-header {
            padding-bottom: 12px !important;
            margin-bottom: 12px !important;
        }
        .bukti-meta {
            padding: 10px 12px !important;
            margin-bottom: 12px !important;
            font-size: 9pt !important;
        }
        .bukti-grid,
        .bukti-cols {
            display: table !important;
            width: 100% !important;
            table-layout: fixed !important;
            margin-bottom: 12px !important;
            font-size: 9pt !important;
            line-height: 1.3 !important;
        }
        .bukti-grid > *,
        .bukti-cols > * {
            display: table-cell !important;
            width: 50% !important;
            vertical-align: top !important;
        }
        .bukti-grid > *:first-child,
        .bukti-cols > *:first-child {
            padding-right: 12px !important;
        }
        .bukti-grid > *:last-child,
        .bukti-cols > *:last-child {
            padding-left: 12px !important;
        }
        .bukti-table {
            font-size: 9pt !important;
            margin-bottom: 12px !important;
        }
        .bukti-table th,
        .bukti-table td {
            padding: 6px 6px !important;
        }
        .bukti-history {
            padding: 10px 12px !important;
            font-size: 8.5pt !important;
        }
    }
</style>

<div class="bukti-page">
    <div class="bukti-sheet">
        <div class="bukti-header">
            <div class="bukti-brand">
                <div class="bukti-monogram" aria-hidden="true">LW</div>
                <div>
                    <h1 class="bukti-brand-name">Lovelya Wedding</h1>
                    <p class="bukti-brand-sub">Wedding Organizer, Rias Pengantin &amp; Dekorasi Pelaminan</p>
                    <p class="bukti-brand-contact">
                        Jl. Medan - Banda Aceh, Blang Crum, Kec. Muara Dua, Kota Lhokseumawe, Aceh 24355<br>
                        WhatsApp: +62 851-7802-6366 | Instagram: @lovelya_rias_pengantin
                    </p>
                </div>
            </div>
            <div class="bukti-doc-head">
                <h2 class="bukti-title">{{ $judulDokumen }}</h2>
                <span class="bukti-status-badge" style="{{ $statusStyle }}">{{ $statusLabel }}</span>
            </div>
        </div>

        <div class="bukti-meta">
            <div>
                <span class="bukti-meta-label">Nomor Pesanan</span>
                <strong>#{{ $pesanan->id_pesanan }}</strong>
            </div>
            <div>
                <span class="bukti-meta-label">Tanggal Pesan</span>
                <span>{{ $tglPesan }}</span>
            </div>
            <div>
                <span class="bukti-meta-label">Status Pembayaran</span>
                <span>{{ $statusLabel }}</span>
            </div>
            @if($sisaTagihan > 0)
                <div>
                    @if($totalDibayar <= 0)
                        <span class="bukti-meta-label">Batas Pembayaran DP</span>
                        <span>{{ $batasDp }}</span>
                    @else
                        <span class="bukti-meta-label">Batas Pelunasan</span>
                        <span>H-2 Acara</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="bukti-cols bukti-grid">
            <div class="bukti-col">
                <h3 class="bukti-col-title">Data Pemesan</h3>
                <p><strong>{{ $klien->nama_klien ?? '-' }}</strong></p>
                <p>WhatsApp: {{ $klien->no_telepon ?? '-' }}</p>
                <p>Alamat: {{ $klien->alamat ?? '-' }}</p>
            </div>
            <div class="bukti-col">
                <h3 class="bukti-col-title">Detail Acara</h3>
                <p><strong>{{ $pesanan->nama_paket_tampil }}</strong></p>
                <p>Tanggal: {{ $tglAcara }}</p>
                <p>Slot Waktu: {{ $pesanan->slot_waktu }}</p>
                <p>Lokasi: {{ $pesanan->lokasi_acara }}</p>
                <p>Catatan: {{ trim((string) $pesanan->catatan_dekorasi) !== '' ? $pesanan->catatan_dekorasi : '-' }}</p>
            </div>
        </div>

        <div class="rincian-box">
        <table class="bukti-table">
            <thead>
                <tr>
                    <th>Rincian Biaya</th>
                    <th class="bukti-num">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Paket ({{ $pesanan->nama_paket_tampil }})</td>
                    <td class="bukti-num">{{ \App\Support\WeddingConfig::rupiah($totalTagihan) }}</td>
                </tr>
                <tr>
                    <td>Total Sudah Dibayar</td>
                    <td class="bukti-num">{{ \App\Support\WeddingConfig::rupiah($totalDibayar) }}</td>
                </tr>
                <tr class="row-sisa">
                    <td>Sisa Tagihan</td>
                    <td class="bukti-num">{{ \App\Support\WeddingConfig::rupiah($sisaTagihan) }}</td>
                </tr>
            </tbody>
        </table>
        </div>

        <div class="bukti-history riwayat-box">
            <strong style="display:block; margin-bottom:6px; font-size:0.82rem; text-transform:uppercase; letter-spacing:0.05em;">Riwayat Pembayaran Masuk</strong>
            @php
                $riwayatTerverifikasi = $pesanan->pembayaran->where('status_verifikasi', 'Terverifikasi');
            @endphp
            @if($riwayatTerverifikasi->isEmpty())
                <p style="margin:0; color:#5C4B43;">Belum ada pembayaran tercatat.</p>
            @else
                <ul style="margin:0; padding-left:18px; color:#3E3631;">
                    @foreach($riwayatTerverifikasi as $bayar)
                        @php
                            $sumberBadge = match ($bayar->sumber_input ?? 'admin') {
                                'dummy_customer' => 'Simulasi',
                                'midtrans' => 'Midtrans',
                                default => 'Manual Admin',
                            };
                        @endphp
                        <li style="margin-bottom:4px;">
                            {{ $formatTglWaktuIndo($bayar->tanggal_bayar) }} &mdash; {{ $bayar->status_pembayaran }} ({{ $bayar->metode_bayar }}):
                            <strong style="font-variant-numeric:tabular-nums;">{{ \App\Support\WeddingConfig::rupiah($bayar->nominal) }}</strong>
                            <span class="bukti-sumber-badge">{{ $sumberBadge }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @php
        $dummyEnabled = (bool) config('payment.dummy_enabled', true);
        $isOwnerCustomer = Auth::check() && Auth::user()->isCustomer()
            && strcasecmp(trim((string) ($klien->nama_klien ?? '')), trim((string) Auth::user()->nama_lengkap)) === 0;
        $defaultPayNominal = $totalDibayar <= 0 ? (int) $minimalDp : (int) round($sisaTagihan);
        $panelTitle = $totalDibayar <= 0 ? 'Bayar Tagihan' : 'Bayar Sisa Tagihan';
    @endphp

    @if($isOwnerCustomer && $dummyEnabled && $sisaTagihan > 0)
        <div id="panel-bayar" class="no-print" style="max-width:780px; margin:20px auto 0; background:#f8f4ef; border:1px solid #e4d9cc; border-radius:12px; padding:18px 20px; box-sizing:border-box;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px;">
                <h3 style="margin:0; font-size:1.15rem; color:#1f1b18;">{{ $panelTitle }}</h3>
                <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:0.76rem; font-weight:600; background:#fef9c3; color:#854d0e;">Mode Simulasi</span>
            </div>
            <form id="formBayarDummy" action="{{ route('booking.bayar-dummy', $pesanan->id_pesanan) }}" method="POST">
                @csrf
                <label for="dummy_nominal" style="display:block; font-size:0.86rem; font-weight:600; margin-bottom:6px; color:#1f1b18;">Nominal Pembayaran (Rp)</label>
                <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                    <div style="display:inline-flex; align-items:center; min-height:44px; padding:0 12px; background:#ffffff; border:1px solid @error('nominal') #991b1b @else #c8b8a8 @enderror; border-radius:8px; flex:1 1 200px; box-sizing:border-box;">
                        <span style="font-weight:600; color:#5c4b43; margin-right:6px;">Rp</span>
                        <input id="dummy_nominal"
                               name="nominal"
                               type="text"
                               inputmode="numeric"
                               autocomplete="off"
                               data-rupiah
                               value="{{ old('nominal', number_format($defaultPayNominal, 0, ',', '.')) }}"
                               aria-describedby="dummy_nominal_helper dummy_nominal_error"
                               @error('nominal') aria-invalid="true" @enderror
                               style="width:100%; border:none; outline:none; background:transparent; font-size:0.95rem; color:#1f1b18; padding:8px 0;">
                    </div>
                    <button type="submit" id="btnBayarDummy" class="bukti-btn bukti-btn-print" style="flex:0 0 auto;">Bayar Sekarang</button>
                </div>
                <div id="dummy_nominal_helper" style="margin-top:6px; font-size:0.8rem; color:#4a3b34;">
                    @if($totalDibayar <= 0)
                        Minimal DP 30%: {{ \App\Support\WeddingConfig::rupiah($minimalDp) }} (maksimal {{ \App\Support\WeddingConfig::rupiah($sisaTagihan) }})
                    @else
                        Sisa tagihan saat ini: {{ \App\Support\WeddingConfig::rupiah($sisaTagihan) }}
                    @endif
                </div>
                <div id="dummy_nominal_error" role="alert" style="display:@error('nominal') block @else none @enderror; margin-top:6px; font-size:0.82rem; font-weight:600; color:#991b1b;">
                    @error('nominal') {{ $message }} @enderror
                </div>
            </form>
        </div>
    @endif

    <div class="bukti-actions no-print">
        <a href="{{ route('dashboard') }}" class="bukti-btn bukti-btn-back">Kembali ke Dashboard</a>
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <a href="{{ $waConfirmUrl }}" target="_blank" rel="noopener noreferrer" class="bukti-btn bukti-btn-wa">Konfirmasi via WhatsApp</a>
            <button type="button" onclick="window.print()" class="bukti-btn bukti-btn-print">Cetak / Simpan PDF</button>
        </div>
    </div>
</div>
@endsection

@if($isOwnerCustomer && $dummyEnabled && $sisaTagihan > 0)
    @push('scripts')
    <script>
    (function () {
        var form = document.getElementById('formBayarDummy');
        var btn = document.getElementById('btnBayarDummy');
        var input = document.getElementById('dummy_nominal');
        var err = document.getElementById('dummy_nominal_error');
        if (!form || !btn || !input) return;

        var totalDibayar = {{ (int) round($totalDibayar) }};
        var minimalDp = {{ (int) $minimalDp }};
        var sisaTagihan = {{ (int) round($sisaTagihan) }};

        function formatRp(n) {
            return 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        form.addEventListener('submit', function (e) {
            var digits = String(input.value || '').replace(/\D/g, '');
            var val = digits ? parseInt(digits, 10) : 0;
            var msg = '';
            if (val <= 0) {
                msg = 'Nominal pembayaran wajib diisi.';
            } else if (totalDibayar <= 0 && val < sisaTagihan && val < minimalDp) {
                msg = 'Nominal DP minimal 30% dari total tagihan (minimal ' + formatRp(minimalDp) + ').';
            } else if (val > sisaTagihan) {
                msg = 'Nominal pembayaran tidak boleh melebihi sisa tagihan (maksimal ' + formatRp(sisaTagihan) + ').';
            }
            if (msg) {
                e.preventDefault();
                if (err) { err.textContent = msg; err.style.display = 'block'; }
                input.setAttribute('aria-invalid', 'true');
                input.focus();
                return;
            }
            btn.disabled = true;
            btn.textContent = 'Memproses...';
        });
    })();
    </script>
    @endpush
@endif

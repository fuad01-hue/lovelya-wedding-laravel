@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id_pesanan)

@push('styles')
<style>
    .det-shell {
        max-width: 980px;
        margin: 24px auto 48px;
        padding: 0 20px;
        box-sizing: border-box;
    }
    .det-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }
    .det-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .det-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 18px;
        border-radius: 9999px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        border: none;
    }
    .det-btn:focus-visible,
    .det-input:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .det-input {
        width: 100%;
        box-sizing: border-box;
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFFFFF;
    }
    .det-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
    }
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(28, 25, 23, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 1000;
    }
    .modal-backdrop.open {
        display: flex;
    }
    .modal-box {
        width: 100%;
        max-width: 480px;
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
    }
    @media (max-width: 640px) {
        .det-shell { padding: 0 12px; }
        .det-card { padding: 16px; }
    }
</style>
@endpush

@section('content')
@php
    $waLink = $pesanan->follow_up_wa_url;
    $batasDp = $pesanan->batas_dp_efektif;
    $dpDefault = (int) ceil((float) $pesanan->total_tagihan * 0.30);
    $sisaDefault = max(0, (int) round((float) $pesanan->sisa_tagihan));
    $rencanaNominal = $pesanan->nominal_rencana_dp !== null ? (int) round((float) $pesanan->nominal_rencana_dp) : $dpDefault;
    $rencanaPersen = $pesanan->persen_dp ?? ($pesanan->skema_pembayaran === 'lunas' ? 100 : 30);
    $rencanaLabel = $pesanan->skema_pembayaran === 'lunas' ? 'Lunas 100%' : ('DP ' . $rencanaPersen . '%');
@endphp

<div class="det-shell">
    <a href="{{ route('pesanan.index') }}" style="display:inline-flex; align-items:center; min-height:44px; color:#9e472a; text-decoration:none; font-weight:600; margin-bottom:8px;">
        &larr; Kembali ke Daftar Pesanan
    </a>

    @if($errors->any())
        <div class="lw-alert lw-alert-danger" style="margin-bottom:16px;" role="alert">
            <strong>Validasi gagal:</strong>
            <ul style="margin:6px 0 0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="det-card">
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; margin-bottom:14px;">
            <h1 style="margin:0; font-size:1.65rem; color:#2C221E;">Detail Pesanan #{{ $pesanan->id_pesanan }}</h1>
            <span class="det-badge" style="{{ $pesanan->status_badge_style }}">
                {{ $pesanan->status_tindak_lanjut_label }}
            </span>
        </div>

        <div class="det-grid" style="margin-bottom:14px; font-size:0.93rem; color:#2C221E;">
            <div><strong>Klien:</strong><br>{{ $pesanan->klien->nama_klien ?? '-' }} ({{ $pesanan->klien->no_telepon ?? 'No. WA kosong' }})</div>
            <div><strong>Paket:</strong><br>{{ $pesanan->nama_paket_tampil }}</div>
            <div><strong>Tanggal &amp; Slot:</strong><br>{{ \App\Support\WeddingConfig::tanggalIndo($pesanan->tanggal_acara) }}, {{ $pesanan->slot_waktu }}</div>
            <div><strong>Lokasi:</strong><br>{{ $pesanan->lokasi_acara }}</div>
            <div><strong>Total Tagihan:</strong><br>{{ \App\Support\WeddingConfig::rupiah($pesanan->total_tagihan) }}</div>
            <div><strong>Sudah Dibayar / Sisa:</strong><br>{{ \App\Support\WeddingConfig::rupiah($pesanan->total_dibayar) }} / <strong>{{ \App\Support\WeddingConfig::rupiah($pesanan->sisa_tagihan) }}</strong></div>
            <div><strong>Status DB:</strong><br>Pesanan: {{ $pesanan->status_pesanan }} | Bayar: {{ $pesanan->status_pembayaran }}</div>
            <div>
                <strong>Batas Waktu DP:</strong><br>
                @if($batasDp)
                    {{ $batasDp->format('d M Y, H:i') }}
                @else
                    Mengikuti tanggal acara (data lama)
                @endif
            </div>
        </div>

        @if($waLink && $pesanan->status_pesanan !== 'Dibatalkan' && $pesanan->status_pembayaran !== 'Lunas')
            <div style="margin-bottom:14px;">
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="det-btn" style="background:#135E32; color:#FFFFFF;">
                    Follow-Up WA Pelanggan
                </a>
            </div>
        @endif

        @if($pesanan->status_pesanan === 'Dibatalkan')
            <div style="background:#F3F4F6; border:1px solid #D1D5DB; border-radius:10px; padding:12px 14px; color:#374151; font-size:0.9rem;">
                <strong>Pesanan telah dibatalkan.</strong>
                @if($pesanan->alasan_batal)
                    <div>Alasan: {{ $pesanan->alasan_batal }}</div>
                @endif
                @if($pesanan->dibatalkan_oleh || $pesanan->dibatalkan_pada)
                    <div>Oleh: {{ $pesanan->dibatalkan_oleh ?? '-' }} | Waktu: {{ $pesanan->dibatalkan_pada ? $pesanan->dibatalkan_pada->format('d M Y, H:i') : '-' }}</div>
                @endif
            </div>
        @endif
    </div>

    @if($pesanan->status_pesanan !== 'Dibatalkan')
        <div class="det-card">
            <h2 style="margin:0 0 12px; font-size:1.25rem;">Ubah Status Pesanan</h2>
            <p style="margin:0 0 12px; font-size:0.86rem; color:#5C4B43;">
                Status pesanan dapat diubah ke Selesai walaupun status pembayaran masih DP atau Belum Bayar (akan tampil di filter Piutang).
            </p>
            <form action="{{ route('pesanan.update', $pesanan->id_pesanan) }}" method="POST" style="display:flex; flex-wrap:wrap; gap:10px; align-items:flex-end;">
                @csrf
                <div style="min-width:200px; flex:1;">
                    <label for="status_pesanan" style="display:block; font-size:0.84rem; margin-bottom:4px;">Status Pesanan</label>
                    <select id="status_pesanan" name="status_pesanan" class="det-input">
                        <option value="Booked" {{ $pesanan->status_pesanan === 'Booked' ? 'selected' : '' }}>Booked</option>
                        <option value="Selesai" {{ $pesanan->status_pesanan === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <button type="submit" class="det-btn" style="background:#9e472a; color:#FFFFFF;">Simpan Status</button>
            </form>
        </div>

        <div class="det-card">
            <h2 style="margin:0 0 12px; font-size:1.25rem;">Catat Pembayaran Baru</h2>
            <form action="{{ route('pembayaran.simpan') }}" method="POST" class="det-grid">
                @csrf
                <input type="hidden" name="id_pesanan" value="{{ $pesanan->id_pesanan }}">
                <input type="hidden" name="redirect_to_detail" value="1">
                <div>
                    <label for="status_pembayaran" style="display:block; font-size:0.84rem; margin-bottom:4px;">Jenis Pembayaran</label>
                    <select id="status_pembayaran" name="status_pembayaran" required class="det-input">
                        <option value="DP" {{ $pesanan->total_dibayar <= 0 ? 'selected' : '' }}>DP</option>
                        <option value="Pelunasan" {{ $pesanan->total_dibayar > 0 ? 'selected' : '' }}>Pelunasan</option>
                    </select>
                </div>
                <div>
                    <label for="metode_bayar" style="display:block; font-size:0.84rem; margin-bottom:4px;">Metode</label>
                    <select id="metode_bayar" name="metode_bayar" required class="det-input">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>
                <div>
                    <label for="nominal" style="display:block; font-size:0.84rem; margin-bottom:4px;">Nominal (Rp)</label>
                    <input id="nominal"
                           type="text"
                           inputmode="numeric"
                           autocomplete="off"
                           data-rupiah
                           name="nominal"
                           value="{{ old('nominal', $pesanan->total_dibayar > 0 ? $sisaDefault : $dpDefault) }}"
                           data-dp="{{ $dpDefault }}"
                           data-rencana="{{ $rencanaNominal }}"
                           data-sisa="{{ $sisaDefault }}"
                           data-sudah-bayar="{{ (int) round((float) $pesanan->total_dibayar) }}"
                           aria-describedby="nominal_helper nominal_error"
                           @error('nominal') aria-invalid="true" style="border-color:#991b1b;" @enderror
                           placeholder="Contoh: {{ $dpDefault }}"
                           required
                           class="det-input">
                    <div id="nominal_helper" style="margin-top:4px; font-size:0.8rem; color:#5C4B43;">
                        Minimal DP 30%: {{ \App\Support\WeddingConfig::rupiah($dpDefault) }}
                    </div>
                    <div id="nominal_error" role="alert" style="display:@error('nominal') block @else none @enderror; margin-top:4px; font-size:0.8rem; font-weight:600; color:#991b1b;">
                        @error('nominal') {{ $message }} @enderror
                    </div>
                </div>
                <div>
                    <label for="keterangan" style="display:block; font-size:0.84rem; margin-bottom:4px;">Keterangan (Nama Pengirim / Referensi)</label>
                    <input id="keterangan" type="text" name="keterangan" maxlength="255" placeholder="BCA a.n. Nadia Putri" class="det-input">
                </div>
                <div style="display:flex; align-items:flex-end;">
                    <button type="submit" class="det-btn" style="width:100%; background:#135E32; color:#FFFFFF;">Simpan Pembayaran</button>
                </div>
            </form>
        </div>

        {{-- Pembatasan Pembatalan Admin vs Owner --}}
        @if($pesanan->status_pembayaran === 'Belum Bayar')
            <div class="det-card" style="border-color:#F2BDBD;">
                <h2 style="margin:0 0 8px; font-size:1.2rem; color:#8B1E1E;">Batalkan Pesanan (Belum Bayar)</h2>
                <p style="margin:0 0 12px; font-size:0.88rem; color:#5C4B43;">
                    Pesanan yang masih Belum Bayar dapat dibatalkan oleh Admin atau Owner dengan wajib mengisi alasan singkat.
                </p>
                <form action="{{ route('pesanan.batalkan', $pesanan->id_pesanan) }}" method="POST">
                    @csrf
                    <div style="margin-bottom:10px;">
                        <label for="alasan_batal" style="display:block; font-size:0.84rem; margin-bottom:4px;">Alasan Pembatalan</label>
                        <input id="alasan_batal" type="text" name="alasan_batal" required minlength="5" maxlength="500"
                               placeholder="Contoh: Lewat batas waktu DP 24 jam tanpa konfirmasi"
                               class="det-input">
                    </div>
                    <button type="submit" class="det-btn" style="background:#8B1E1E; color:#FFFFFF;">Batalkan Pesanan</button>
                </form>
            </div>
        @elseif($pesanan->status_pembayaran === 'DP' && $isOwner)
            <div class="det-card" style="border-color:#F2BDBD;">
                <h2 style="margin:0 0 8px; font-size:1.2rem; color:#8B1E1E;">Pembatalan Khusus (Khusus Owner)</h2>
                <p style="margin:0 0 12px; font-size:0.88rem; color:#5C4B43;">
                    Pesanan ini sudah memiliki DP. Hanya Owner yang dapat memproses pembatalan khusus dengan mencatat alasan keputusan.
                </p>
                <button type="button" id="btnOpenOwnerCancel" class="det-btn" style="background:#8B1E1E; color:#FFFFFF;">
                    Pembatalan Khusus
                </button>
            </div>
        @endif
    @endif

    <div class="det-card">
        <h2 style="margin:0 0 12px; font-size:1.25rem;">Riwayat Pembayaran</h2>
        @if($pesanan->pembayaran->isEmpty())
            <p style="margin:0; color:#5C4B43; font-size:0.9rem;">Belum ada transaksi pembayaran tercatat.</p>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; min-width:560px; border-collapse:collapse; font-size:0.88rem;">
                    <thead>
                        <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                            <th style="padding:8px;">Tanggal</th>
                            <th style="padding:8px;">Jenis</th>
                            <th style="padding:8px;">Metode</th>
                            <th style="padding:8px;">Nominal</th>
                            <th style="padding:8px;">Keterangan</th>
                            <th style="padding:8px;">Kuitansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->pembayaran as $bayar)
                            <tr style="border-bottom:1px solid #F4EDE4;">
                                <td style="padding:8px;">{{ $bayar->tanggal_bayar }}</td>
                                <td style="padding:8px;">{{ $bayar->status_pembayaran }}</td>
                                <td style="padding:8px;">{{ $bayar->metode_bayar }}</td>
                                <td style="padding:8px; font-variant-numeric:tabular-nums;">{{ \App\Support\WeddingConfig::rupiah($bayar->nominal) }}</td>
                                <td style="padding:8px;">{{ $bayar->keterangan ?: '-' }}</td>
                                <td style="padding:8px;">
                                    <a href="{{ route('pembayaran.kuitansi', $bayar->id_pembayaran) }}" target="_blank" style="color:#9e472a; font-weight:600; text-decoration:none;">
                                        {{ $bayar->no_kuitansi }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="det-card">
        <h2 style="margin:0 0 12px; font-size:1.25rem;">Penugasan Tim Lapangan</h2>

        @if($pesanan->status_pembayaran === 'Belum Bayar' && $pesanan->status_pesanan !== 'Dibatalkan')
            <div style="margin-bottom:14px; padding:10px 14px; border-radius:10px; background:#f4ebe7; border:1px solid #e4d0c7; color:#7c3424; font-size:0.88rem; font-weight:500;">
                Perhatian: Pesanan belum DP. Pastikan jadwal tetap aman sebelum menugaskan tim ke lapangan.
            </div>
        @endif

        <form action="{{ route('pesanan.assign_tim', $pesanan->id_pesanan) }}" method="POST" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:18px; align-items:flex-end;">
            @csrf
            <div style="flex:1 1 220px; min-width:0;">
                <label for="assign_user" style="display:block; font-size:0.82rem; color:#4A3B34; margin-bottom:4px;">Pilih Staf</label>
                <select id="assign_user" name="id_user" required class="det-input" style="cursor:pointer;">
                    @foreach($timList as $t)
                        <option value="{{ $t->id_user }}">
                            {{ $t->nama_lengkap }} ({{ $t->divisi ? $t->divisi : $t->peran }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1 1 220px; min-width:0;">
                <label for="assign_peran" style="display:block; font-size:0.82rem; color:#4A3B34; margin-bottom:4px;">Peran Tugas</label>
                <input id="assign_peran" type="text" name="peran_penugasan" placeholder="Contoh: MUA Utama atau Tim Dekor" required class="det-input">
            </div>
            <button type="submit" class="det-btn" style="background:#9e472a; color:#FFFFFF;">Tugaskan</button>
        </form>

        @if($pesanan->penugasanTim->isEmpty())
            <p style="margin:0; color:#5C4B43; font-size:0.9rem;">Belum ada tim yang ditugaskan.</p>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; min-width:600px; border-collapse:collapse; font-size:0.88rem; color:#2C221E;">
                    <thead>
                        <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                            <th style="padding:10px 8px;">Staf &amp; Divisi</th>
                            <th style="padding:10px 8px;">Peran Tugas</th>
                            <th style="padding:10px 8px;">Status Konfirmasi</th>
                            <th style="padding:10px 8px;">Kirim Info WA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->penugasanTim as $pt)
                            @php
                                $staf = $pt->pengguna;
                                $sudahDiterima = !empty($pt->diterima_pada);

                                // Normalisasi nomor WA Indonesia (08xx -> 628xx)
                                $rawWa = preg_replace('/[^0-9]/', '', (string) ($staf->no_wa ?? ''));
                                if (str_starts_with($rawWa, '0')) {
                                    $rawWa = '62' . substr($rawWa, 1);
                                } elseif (str_starts_with($rawWa, '8')) {
                                    $rawWa = '62' . $rawWa;
                                }

                                $waStafUrl = null;
                                if (strlen($rawWa) >= 10) {
                                    $pesanWa = "Halo " . ($staf->nama_lengkap ?? 'Tim') . ", Anda mendapat penugasan acara Lovelya Wedding:\n"
                                        . "- Pesanan: #" . $pesanan->id_pesanan . "\n"
                                        . "- Klien: " . ($pesanan->klien->nama_klien ?? '-') . "\n"
                                        . "- Paket: " . ($pesanan->paket->nama_paket ?? ('Paket #' . $pesanan->id_paket)) . "\n"
                                        . "- Tanggal: " . \App\Support\WeddingConfig::tanggalIndo($pesanan->tanggal_acara) . "\n"
                                        . "- Slot: " . $pesanan->slot_waktu . "\n"
                                        . "- Lokasi: " . $pesanan->lokasi_acara . "\n"
                                        . "- Tugas: " . $pt->peran_penugasan . "\n\n"
                                        . "Mohon buka web Lovelya Wedding dan klik Terima Tugas untuk konfirmasi.";
                                    $waStafUrl = 'https://wa.me/' . $rawWa . '?text=' . rawurlencode($pesanWa);
                                }
                            @endphp
                            <tr style="border-bottom:1px solid #F4EDE4;">
                                <td style="padding:10px 8px;">
                                    <div style="font-weight:600;">{{ $staf->nama_lengkap ?? '-' }}</div>
                                    @if(!empty($staf?->divisi))
                                        <div style="font-size:0.8rem; color:#5C4B43;">Divisi {{ $staf->divisi }}</div>
                                    @endif
                                </td>
                                <td style="padding:10px 8px;">{{ $pt->peran_penugasan }}</td>
                                <td style="padding:10px 8px;">
                                    @if($sudahDiterima)
                                        <span class="det-badge" style="background:#e8f3ec; color:#135E32; border:1px solid #c6e0cf;">Sudah Diterima</span>
                                        <div style="font-size:0.78rem; color:#5C4B43; margin-top:4px;">{{ \Carbon\Carbon::parse($pt->diterima_pada)->format('d/m/Y H:i') }}</div>
                                    @else
                                        <span class="det-badge" style="background:#f4ebe7; color:#7c3424; border:1px solid #e4d0c7;">Menunggu Konfirmasi</span>
                                    @endif
                                </td>
                                <td style="padding:10px 8px;">
                                    @if($waStafUrl)
                                        <a href="{{ $waStafUrl }}" target="_blank" rel="noopener noreferrer" class="det-btn" style="background:#135E32; color:#FFFFFF; font-size:0.84rem; padding:0 14px;">
                                            Kirim Tugas ke WA
                                        </a>
                                    @else
                                        <span style="font-size:0.82rem; color:#5C4B43;">No. WA belum diisi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@if($pesanan->status_pesanan !== 'Dibatalkan' && $pesanan->status_pembayaran === 'DP' && $isOwner)
<div class="modal-backdrop" id="ownerCancelModal" role="dialog" aria-modal="true" aria-labelledby="ownerCancelTitle">
    <div class="modal-box">
        <h3 id="ownerCancelTitle" style="margin:0 0 8px; font-size:1.25rem; color:#8B1E1E;">Konfirmasi Pembatalan Khusus</h3>
        <p style="margin:0 0 12px; font-size:0.88rem; color:#5C4B43;">
            Pesanan #{{ $pesanan->id_pesanan }} sudah menerima DP. Catat keputusan Owner (misalnya DP hangus, refund sebagian, atau reschedule).
        </p>
        <form action="{{ route('pesanan.batalkan', $pesanan->id_pesanan) }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label for="owner_alasan_batal" style="display:block; font-size:0.84rem; font-weight:600; margin-bottom:4px;">Alasan Keputusan Owner</label>
                <textarea id="owner_alasan_batal" name="alasan_batal" rows="3" required minlength="5" maxlength="500"
                          placeholder="Contoh: Klien membatalkan sepihak, DP hangus sesuai kesepakatan."
                          class="det-input"></textarea>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:flex-end;">
                <button type="button" id="btnCloseOwnerCancel" class="det-btn" style="background:#F3F4F6; color:#2C221E; border:1px solid #D1D5DB;">
                    Batal
                </button>
                <button type="submit" class="det-btn" style="background:#8B1E1E; color:#FFFFFF;">
                    Konfirmasi Batalkan
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
(function () {
    var statusBayar = document.getElementById('status_pembayaran');
    var nominalInput = document.getElementById('nominal');
    var nominalError = document.getElementById('nominal_error');
    if (statusBayar && nominalInput) {
        function formatRp(n) {
            return 'Rp ' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        function validateNominal() {
            var minDp = parseInt(nominalInput.getAttribute('data-dp') || '0', 10);
            var sisa = parseInt(nominalInput.getAttribute('data-sisa') || '0', 10);
            var sudah = parseInt(nominalInput.getAttribute('data-sudah-bayar') || '0', 10);
            var val = parseInt(String(nominalInput.value || '').replace(/\D/g, '') || '0', 10);
            var requireMin = (statusBayar.value === 'DP' || sudah < minDp) && minDp > 0;
            var msg = '';
            if (requireMin && val < minDp) {
                msg = 'Nominal DP minimal 30% dari total tagihan (minimal ' + formatRp(minDp) + ').';
            } else if (requireMin && sisa >= minDp && val > sisa) {
                msg = 'Nominal pembayaran tidak boleh melebihi sisa tagihan (maksimal ' + formatRp(sisa) + ').';
            }
            if (nominalError) {
                nominalError.textContent = msg;
                nominalError.style.display = msg ? 'block' : 'none';
            }
            if (msg) {
                nominalInput.setAttribute('aria-invalid', 'true');
                nominalInput.style.borderColor = '#991b1b';
                return false;
            }
            nominalInput.removeAttribute('aria-invalid');
            nominalInput.style.borderColor = '';
            return true;
        }
        statusBayar.addEventListener('change', function () {
            var val = statusBayar.value === 'DP'
                ? nominalInput.getAttribute('data-dp')
                : nominalInput.getAttribute('data-sisa');
            var minDp = nominalInput.getAttribute('data-dp') || '1';
            var sudah = parseInt(nominalInput.getAttribute('data-sudah-bayar') || '0', 10);
            nominalInput.setAttribute('min', (statusBayar.value === 'DP' || sudah < parseInt(minDp, 10)) ? minDp : '1');
            if (val && parseInt(val, 10) > 0) {
                nominalInput.value = val;
            }
            validateNominal();
        });
        nominalInput.addEventListener('input', validateNominal);
        var payForm = nominalInput.closest('form');
        if (payForm) {
            payForm.addEventListener('submit', function (e) {
                if (!validateNominal()) {
                    e.preventDefault();
                    nominalInput.focus();
                }
            });
        }
    }

    var modal = document.getElementById('ownerCancelModal');
    var openBtn = document.getElementById('btnOpenOwnerCancel');
    var closeBtn = document.getElementById('btnCloseOwnerCancel');
    if (!modal || !openBtn) return;

    function openModal() {
        modal.classList.add('open');
        var ta = document.getElementById('owner_alasan_batal');
        if (ta) ta.focus();
    }
    function closeModal() {
        modal.classList.remove('open');
    }

    openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) {
            closeModal();
        }
    });
})();
</script>
@endpush

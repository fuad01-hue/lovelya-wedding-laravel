@extends('layouts.app')

@section('title', 'Pembayaran - Lovelya Wedding')

@push('styles')
<style>
    .rupiah-input-wrap {
        display: flex;
        align-items: center;
        min-height: 44px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFF;
        padding: 0 12px;
        box-sizing: border-box;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .rupiah-input-wrap:focus-within {
        border-color: #9e472a;
        box-shadow: 0 0 0 2px rgba(158, 71, 42, 0.18);
    }
    .rupiah-prefix {
        font-size: 0.92rem;
        font-weight: 600;
        color: #5C4B43;
        margin-right: 6px;
        user-select: none;
        flex-shrink: 0;
    }
    .rupiah-display-input {
        width: 100%;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        font-size: 0.95rem;
        color: #2C221E;
        padding: 8px 0;
        font-variant-numeric: tabular-nums;
    }
    @media (max-width: 480px) {
        .payment-page-shell {
            padding: 0 14px !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $oldNominalRaw = (string) old('nominal', '');
    $oldNominalTrim = trim($oldNominalRaw);
    if (preg_match('/^\d+\.\d{1,2}$/', $oldNominalTrim)) {
        $oldNominalTrim = explode('.', $oldNominalTrim)[0];
    }
    $oldNominalDigits = ltrim((string) preg_replace('/\D+/', '', $oldNominalTrim), '0');
    $oldNominalFormatted = $oldNominalDigits !== '' ? number_format((float) $oldNominalDigits, 0, ',', '.') : '';
@endphp
<div class="payment-page-shell" style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Transaksi Pembayaran</h1>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; margin-bottom:24px;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Catat Pembayaran Baru</h2>
        <form id="formPembayaranBaru" action="{{ route('pembayaran.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px;">
            @csrf
            <select name="id_pesanan" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                @foreach($pesananList as $p)
                    <option value="{{ $p->id_pesanan }}" {{ (string) old('id_pesanan') === (string) $p->id_pesanan ? 'selected' : '' }}>#{{ $p->id_pesanan }} - {{ $p->klien->nama_klien ?? '-' }}</option>
                @endforeach
            </select>
            <div class="rupiah-input-wrap">
                <span class="rupiah-prefix" aria-hidden="true">Rp</span>
                <input
                    id="nominal_display"
                    type="text"
                    inputmode="numeric"
                    autocomplete="off"
                    placeholder="0"
                    aria-label="Nominal pembayaran dalam Rupiah"
                    value="{{ $oldNominalFormatted }}"
                    required
                    class="rupiah-display-input">
                <input id="nominal_hidden" type="hidden" name="nominal" value="{{ $oldNominalDigits }}">
            </div>
            <select name="metode_bayar" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="Tunai" {{ old('metode_bayar') === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="Transfer Bank" {{ old('metode_bayar') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="QRIS" {{ old('metode_bayar') === 'QRIS' ? 'selected' : '' }}>QRIS</option>
            </select>
            <select name="status_pembayaran" required style="min-height:44px; padding:8px; border:1px solid #C8B8A8; border-radius:8px; background:#FFF;">
                <option value="DP" {{ old('status_pembayaran') === 'DP' ? 'selected' : '' }}>DP</option>
                <option value="Pelunasan" {{ old('status_pembayaran') === 'Pelunasan' ? 'selected' : '' }}>Pelunasan</option>
            </select>
            <button type="submit" style="min-height:44px; background:#9e472a; color:#FFF; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Simpan Pembayaran</button>
        </form>
    </div>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:14px; padding:20px; overflow-x:auto;">
        <h2 style="margin:0 0 14px; font-size:1.3rem;">Riwayat Pembayaran</h2>
        <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
            <thead>
                <tr style="border-bottom:2px solid #EDE4DA; text-align:left;">
                    <th style="padding:10px 8px;">No Kuitansi</th>
                    <th style="padding:10px 8px;">Tanggal</th>
                    <th style="padding:10px 8px;">Klien</th>
                    <th style="padding:10px 8px;">Nominal</th>
                    <th style="padding:10px 8px;">Metode</th>
                    <th style="padding:10px 8px;">Status</th>
                    <th style="padding:10px 8px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaranList as $bayar)
                <tr style="border-bottom:1px solid #F4EDE4;">
                    <td style="padding:10px 8px;">{{ $bayar->no_kuitansi }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->tanggal_bayar }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->pesanan->klien->nama_klien ?? '-' }}</td>
                    <td style="padding:10px 8px;">{{ \App\Support\WeddingConfig::rupiah($bayar->nominal) }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->metode_bayar }}</td>
                    <td style="padding:10px 8px;">{{ $bayar->status_pembayaran }}</td>
                    <td style="padding:10px 8px;">
                        <a href="{{ route('pembayaran.kuitansi', $bayar->id_pembayaran) }}" style="color:#9e472a; font-weight:600; text-decoration:none;">Kuitansi</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var displayInput = document.getElementById('nominal_display');
    var hiddenInput = document.getElementById('nominal_hidden');
    var form = document.getElementById('formPembayaranBaru');
    if (!displayInput || !hiddenInput || !form) return;

    function onlyDigits(str) {
        return String(str || '').replace(/\D+/g, '').replace(/^0+/, '');
    }

    function formatRibuan(digits) {
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function countDigitsBefore(str, pos) {
        return str.slice(0, pos).replace(/\D+/g, '').length;
    }

    function findPosForDigitIndex(formatted, digitIndex) {
        if (digitIndex <= 0) return 0;
        var seen = 0;
        for (var i = 0; i < formatted.length; i++) {
            if (/\d/.test(formatted.charAt(i))) {
                seen++;
                if (seen >= digitIndex) {
                    return i + 1;
                }
            }
        }
        return formatted.length;
    }

    function syncValue(digits, targetDigitIndex) {
        var formatted = formatRibuan(digits);
        displayInput.value = formatted;
        hiddenInput.value = digits;
        if (typeof targetDigitIndex === 'number' && typeof displayInput.setSelectionRange === 'function') {
            var newPos = findPosForDigitIndex(formatted, targetDigitIndex);
            displayInput.setSelectionRange(newPos, newPos);
        }
    }

    displayInput.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace') {
            var start = displayInput.selectionStart;
            var end = displayInput.selectionEnd;
            if (start === end && start > 0 && displayInput.value.charAt(start - 1) === '.') {
                e.preventDefault();
                var digitsBefore = countDigitsBefore(displayInput.value, start - 1);
                var allDigits = onlyDigits(displayInput.value);
                if (digitsBefore > 0) {
                    var updated = allDigits.slice(0, digitsBefore - 1) + allDigits.slice(digitsBefore);
                    syncValue(updated, digitsBefore - 1);
                }
            }
        }
    });

    displayInput.addEventListener('input', function () {
        var raw = displayInput.value;
        var caret = displayInput.selectionStart || raw.length;
        var digitsBeforeCaret = countDigitsBefore(raw, caret);
        var leadingZeros = (raw.slice(0, caret).replace(/\D+/g, '').match(/^0+/) || [''])[0].length;
        var digits = onlyDigits(raw);
        var adjustedIndex = Math.max(0, digitsBeforeCaret - leadingZeros);
        syncValue(digits, adjustedIndex);
    });

    displayInput.addEventListener('paste', function (e) {
        e.preventDefault();
        var pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
        var trimmed = pasted.trim();
        if (/^\d+\.\d{1,2}$/.test(trimmed)) {
            trimmed = trimmed.split('.')[0];
        }
        var digits = onlyDigits(trimmed);
        syncValue(digits, digits.length);
    });

    form.addEventListener('submit', function () {
        var digits = onlyDigits(displayInput.value);
        hiddenInput.value = digits;
        displayInput.value = formatRibuan(digits);
    });

    // Initial sync for old() values
    var initialDigits = onlyDigits(displayInput.value || hiddenInput.value);
    displayInput.value = formatRibuan(initialDigits);
    hiddenInput.value = initialDigits;
})();
</script>
@endpush

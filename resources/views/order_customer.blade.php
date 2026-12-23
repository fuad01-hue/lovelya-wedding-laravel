@extends('layouts.app')

@section('title', 'Form Pemesanan - Lovelya Wedding')

@push('styles')
<style>
    .skema-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 0 0 12px;
    }
    .skema-option {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        padding: 8px 12px;
        background: #ffffff;
        border: 1px solid #d8cbb8;
        border-radius: 10px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        color: #1f1b18;
        box-sizing: border-box;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .skema-option input[type="radio"] {
        accent-color: #8b3e20;
        width: 16px;
        height: 16px;
        margin: 0;
        flex-shrink: 0;
        cursor: pointer;
    }
    .skema-option:has(input:checked) {
        border-color: #8b3e20;
        background: #fdf9f5;
    }
    .skema-option:focus-within {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .persen-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .dp-rupiah-wrap {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding: 0 10px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFFFFF;
        box-sizing: border-box;
        width: 170px;
        max-width: 100%;
    }
    .dp-rupiah-wrap:focus-within {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    .dp-rupiah-wrap.is-invalid {
        border-color: #991b1b;
    }
    .dp-rupiah-prefix {
        font-weight: 600;
        color: #5C4B43;
        margin-right: 6px;
        font-size: 0.92rem;
        user-select: none;
    }
    #nominal_dp {
        width: 100%;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        font-size: 0.95rem;
        color: #1f1b18;
        font-variant-numeric: tabular-nums;
        padding: 8px 0;
    }
    .nominal-quick-btn {
        min-height: 44px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #d8cbb8;
        background: #ffffff;
        color: #1f1b18;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        font-variant-numeric: tabular-nums;
        transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
    }
    .nominal-quick-btn:hover {
        border-color: #8b3e20;
        color: #8b3e20;
    }
    .nominal-quick-btn[aria-pressed="true"] {
        background: #8b3e20;
        border-color: #8b3e20;
        color: #ffffff;
    }
    .nominal-quick-btn:focus-visible {
        outline: 2px solid #8b3e20;
        outline-offset: 2px;
    }
    @media (max-width: 640px) {
        .skema-group {
            grid-template-columns: 1fr;
        }
        .dp-rupiah-wrap {
            width: 100%;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .skema-option,
        .nominal-quick-btn {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
<div style="width:100%; box-sizing:border-box; margin:24px auto 48px; padding:0 36px;">
    <a href="{{ route('dashboard') }}" style="display:inline-flex; align-items:center; min-height:44px; color:#9e472a; text-decoration:none; font-weight:500; margin-bottom:12px;">
        &larr; Kembali ke Katalog
    </a>

    <div style="background:#FFFFFF; border:1px solid #EDE4DA; border-radius:16px; padding:24px; box-shadow:0 12px 28px rgba(107, 68, 35, 0.10);">
        <h1 style="margin:0 0 6px; font-size:1.8rem;">Form Pemesanan Layanan</h1>
        <p style="margin:0 0 16px; color:#5C4B43; font-size:0.92rem;">Lengkapi detail acara Anda untuk memeriksa ketersediaan jadwal.</p>

        <div style="background:#FAF6F2; border:1px solid #EDE4DA; border-radius:12px; padding:14px 16px; margin-bottom:20px; font-size:0.88rem; color:#2C221E; line-height:1.55;">
            <strong style="display:block; margin-bottom:6px;">Ketentuan Pembayaran &amp; Pembatalan</strong>
            <ul style="margin:0; padding-left:18px;">
                <li>Metode pembayaran saat ini: Transfer Bank, QRIS (nominal kecil), atau Tunai di studio.</li>
                <li>DP minimal 30% (atau dapat langsung melunasi 100%).</li>
                <li>Pelunasan maksimal H-2 acara.</li>
                <li>Pembatalan setelah DP masuk hanya diproses melalui keputusan Owner.</li>
                <li>Konfirmasi bukti pembayaran dikirim ke WhatsApp resmi <a href="https://wa.me/6285178026366" target="_blank" rel="noopener noreferrer" style="color:#135E32; font-weight:600;">+62 851-7802-6366</a>.</li>
            </ul>
        </div>

        @if(session('rekomendasi_slot'))
            <div class="lw-alert lw-alert-warning" style="margin-bottom:16px;">
                <strong>Slot tersedia pada tanggal tersebut:</strong>
                {{ implode(', ', session('rekomendasi_slot')) ?: 'Semua slot penuh, silakan pilih tanggal lain.' }}
            </div>
        @endif

        <form action="{{ route('customer.order.simpan') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label for="nama_klien" style="display:block; font-weight:500; margin-bottom:6px;">Nama Lengkap Pemesan</label>
                <input id="nama_klien" name="nama_klien" type="text" value="{{ old('nama_klien', $user->nama_lengkap) }}" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="margin-bottom:14px;">
                <label for="no_telepon" style="display:block; font-weight:500; margin-bottom:6px;">No. WhatsApp / Telepon</label>
                <input id="no_telepon" name="no_telepon" type="text" value="{{ old('no_telepon') }}" required
                       style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
            </div>
            <div style="margin-bottom:14px;">
                <label for="alamat" style="display:block; font-weight:500; margin-bottom:6px;">Alamat Domisili</label>
                <textarea id="alamat" name="alamat" rows="2" required
                          style="width:100%; box-sizing:border-box; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">{{ old('alamat') }}</textarea>
            </div>
            <div style="margin-bottom:14px;">
                <label for="id_paket" style="display:block; font-weight:500; margin-bottom:6px;">Pilih Paket Layanan</label>
                <select id="id_paket" name="id_paket" required
                        style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; background:#FFFFFF;">
                    @foreach($paketList as $pkg)
                        @php
                            $isRange = stripos((string) $pkg['nama_paket'], 'Pelaminan Tinggi') !== false;
                            $hargaMin = (int) $pkg['harga'];
                            $hargaMax = $isRange ? 30000000 : $hargaMin;
                            $labelHarga = $isRange
                                ? 'Rp 25.000.000 - Rp 30.000.000'
                                : \App\Support\WeddingConfig::rupiah($pkg['harga']);
                        @endphp
                        <option value="{{ $pkg['id_paket'] }}"
                                data-harga-min="{{ $hargaMin }}"
                                data-harga-max="{{ $hargaMax }}"
                                data-is-range="{{ $isRange ? '1' : '0' }}"
                                {{ (string) old('id_paket', $selectedPaketId) === (string) $pkg['id_paket'] ? 'selected' : '' }}>
                            {{ $pkg['nama_paket'] }} - {{ $labelHarga }}
                        </option>
                    @endforeach
                </select>
                <div id="dpSchemeBox" style="margin-top:10px; background:#f8f4ef; border:1px solid #e4d9cc; border-radius:12px; padding:14px 16px; color:#1f1b18; font-size:0.9rem; line-height:1.5; box-sizing:border-box;">
                    <fieldset style="border:none; margin:0; padding:0;">
                        <legend style="font-weight:600; font-size:0.88rem; margin-bottom:8px; color:#1f1b18;">Skema Pembayaran</legend>
                        <div class="skema-group">
                            <label class="skema-option" for="skema_dp">
                                <input id="skema_dp" type="radio" name="skema_pembayaran" value="dp" {{ old('skema_pembayaran', 'dp') === 'dp' ? 'checked' : '' }}>
                                <span>Bayar DP (min. 30%)</span>
                            </label>
                            <label class="skema-option" for="skema_lunas">
                                <input id="skema_lunas" type="radio" name="skema_pembayaran" value="lunas" {{ old('skema_pembayaran') === 'lunas' ? 'checked' : '' }}>
                                <span>Bayar Lunas (100%)</span>
                            </label>
                        </div>
                    </fieldset>

                    <div id="nominalDpSection" style="margin-bottom:12px;">
                        <label for="nominal_dp" style="display:block; font-size:0.84rem; font-weight:500; margin-bottom:6px;">Nominal Bayar Sekarang (DP min. 30%)</label>
                        <div class="persen-row">
                            <div id="nominalDpWrap" class="dp-rupiah-wrap @error('nominal_dp') is-invalid @enderror">
                                <span class="dp-rupiah-prefix" aria-hidden="true">Rp</span>
                                <input id="nominal_dp"
                                       name="nominal_dp"
                                       type="text"
                                       inputmode="numeric"
                                       autocomplete="off"
                                       data-rupiah
                                       value="{{ old('nominal_dp', '') }}"
                                       aria-describedby="nominal_dp_helper nominal_dp_error"
                                       @error('nominal_dp') aria-invalid="true" @enderror>
                            </div>
                            <button type="button" class="nominal-quick-btn" data-ratio="0.30" aria-pressed="false">-</button>
                            <button type="button" class="nominal-quick-btn" data-ratio="0.50" aria-pressed="false">-</button>
                            <button type="button" class="nominal-quick-btn" data-ratio="0.75" aria-pressed="false">-</button>
                        </div>
                        <div id="nominal_dp_helper" style="margin-top:6px; font-size:0.8rem; color:#4A3B34;"></div>
                        <div style="margin-top:4px; font-size:0.8rem; color:#854d0e;">Mode simulasi: nominal langsung tercatat dan mengurangi sisa tagihan otomatis.</div>
                        <div id="nominal_dp_error" role="alert" style="display:@error('nominal_dp') block @else none @enderror; margin-top:4px; font-size:0.82rem; font-weight:600; color:#991b1b;">
                            @error('nominal_dp') {{ $message }} @enderror
                        </div>
                    </div>

                    <div id="dpSummaryBox" aria-live="polite" style="padding-top:10px; border-top:1px solid #e4d9cc;">
                        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:4px 12px; margin-bottom:6px;">
                            <span>Total Paket</span>
                            <strong id="dpTotalPaket" style="font-variant-numeric:tabular-nums;">-</strong>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:4px 12px; margin-bottom:6px; color:#8b3e20;">
                            <span id="dpLabelSekarang">Bayar Sekarang (DP 30%)</span>
                            <strong id="dpNominal" style="font-variant-numeric:tabular-nums;">-</strong>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:4px 12px; padding-top:6px; border-top:1px solid #e4d9cc;">
                            <span id="dpLabelSisa">Sisa Pelunasan (70%)</span>
                            <strong id="dpSisa" style="font-variant-numeric:tabular-nums;">-</strong>
                        </div>
                        <p id="dpRangeNote" style="display:none; margin:8px 0 0; font-size:0.82rem; color:#4A3B34;">
                            Estimasi rentang pembayaran; nominal akhir mengikuti kesepakatan desain.
                        </p>
                    </div>
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
                <div>
                    <label for="tanggal_acara" style="display:block; font-weight:500; margin-bottom:6px;">Tanggal Acara</label>
                    <input id="tanggal_acara" name="tanggal_acara" type="date" value="{{ old('tanggal_acara') }}" required
                           style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">
                </div>
                <div>
                    <label for="slot_waktu" style="display:block; font-weight:500; margin-bottom:6px;">Slot Waktu</label>
                    <select id="slot_waktu" name="slot_waktu" required
                            style="width:100%; box-sizing:border-box; min-height:44px; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px; background:#FFFFFF;">
                        @foreach($slots as $slot)
                            <option value="{{ $slot }}" {{ old('slot_waktu') === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label for="lokasi_acara" style="display:block; font-weight:500; margin-bottom:6px;">Lokasi / Gedung Acara</label>
                <textarea id="lokasi_acara" name="lokasi_acara" rows="2" required
                          style="width:100%; box-sizing:border-box; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">{{ old('lokasi_acara') }}</textarea>
            </div>
            <div style="margin-bottom:20px;">
                <label for="catatan_dekorasi" style="display:block; font-weight:500; margin-bottom:6px;">Catatan Tambahan (Opsional)</label>
                <textarea id="catatan_dekorasi" name="catatan_dekorasi" rows="2"
                          style="width:100%; box-sizing:border-box; padding:10px 12px; border:1px solid #C8B8A8; border-radius:8px;">{{ old('catatan_dekorasi') }}</textarea>
            </div>
            <button type="submit"
                    style="width:100%; min-height:44px; background:#9e472a; color:#FFFFFF; border:none; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer;">
                Kirim Pemesanan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var select = document.getElementById('id_paket');
    var form = select ? select.closest('form') : null;
    var radioDp = document.getElementById('skema_dp');
    var radioLunas = document.getElementById('skema_lunas');
    var nominalSection = document.getElementById('nominalDpSection');
    var nominalWrap = document.getElementById('nominalDpWrap');
    var nominalInput = document.getElementById('nominal_dp');
    var nominalHelper = document.getElementById('nominal_dp_helper');
    var nominalError = document.getElementById('nominal_dp_error');
    var quickBtns = document.querySelectorAll('.nominal-quick-btn');
    var elTotal = document.getElementById('dpTotalPaket');
    var elLabelSekarang = document.getElementById('dpLabelSekarang');
    var elDp = document.getElementById('dpNominal');
    var elLabelSisa = document.getElementById('dpLabelSisa');
    var elSisa = document.getElementById('dpSisa');
    var elNote = document.getElementById('dpRangeNote');
    if (!select || !elTotal || !elDp || !elSisa) return;

    var hasInitialOld = nominalInput && nominalInput.value.trim() !== '';

    function onlyDigits(str) {
        return String(str || '').replace(/\D+/g, '').replace(/^0+/, '');
    }

    function formatRibuan(num) {
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function formatRupiah(num) {
        return 'Rp ' + formatRibuan(num);
    }

    function getBounds() {
        var opt = select.options[select.selectedIndex];
        var minHarga = parseFloat((opt && opt.getAttribute('data-harga-min')) || '0');
        var maxHarga = parseFloat((opt && opt.getAttribute('data-harga-max')) || '0');
        var isRange = opt && opt.getAttribute('data-is-range') === '1' && maxHarga > minHarga;
        return {
            minHarga: minHarga,
            maxHarga: maxHarga > 0 ? maxHarga : minHarga,
            isRange: isRange,
            minDp: Math.ceil(minHarga * 0.30)
        };
    }

    function setError(msg) {
        if (nominalError) {
            nominalError.textContent = msg;
            nominalError.style.display = msg ? 'block' : 'none';
        }
        if (nominalInput) {
            if (msg) {
                nominalInput.setAttribute('aria-invalid', 'true');
            } else {
                nominalInput.removeAttribute('aria-invalid');
            }
        }
        if (nominalWrap) {
            nominalWrap.classList.toggle('is-invalid', Boolean(msg));
        }
    }

    function updateQuickButtons(bounds, currentVal) {
        quickBtns.forEach(function (btn) {
            var ratio = parseFloat(btn.getAttribute('data-ratio') || '0.30');
            var preset = Math.ceil(bounds.minHarga * ratio);
            btn.setAttribute('data-value', String(preset));
            btn.textContent = formatRupiah(preset);
            btn.setAttribute('aria-pressed', currentVal === preset ? 'true' : 'false');
        });
    }

    function validateNominal(bounds) {
        if (radioLunas && radioLunas.checked) {
            setError('');
            return bounds.minHarga;
        }
        var digits = onlyDigits(nominalInput ? nominalInput.value : '');
        if (!digits) {
            setError('Nominal DP minimal 30% (' + formatRupiah(bounds.minDp) + ').');
            return null;
        }
        var val = parseInt(digits, 10);
        if (val < bounds.minDp) {
            setError('Nominal DP minimal 30% (' + formatRupiah(bounds.minDp) + ').');
            return null;
        }
        if (val > bounds.maxHarga) {
            setError('Nominal DP tidak boleh melebihi total paket (' + formatRupiah(bounds.maxHarga) + ').');
            return null;
        }
        setError('');
        return val;
    }

    function updateSummary(resetToMin) {
        var bounds = getBounds();
        var isLunas = radioLunas && radioLunas.checked;
        if (nominalSection) {
            nominalSection.style.display = isLunas ? 'none' : 'block';
        }
        if (resetToMin && nominalInput) {
            nominalInput.value = formatRibuan(bounds.minDp);
        }
        if (nominalHelper) {
            nominalHelper.textContent = 'Minimal DP 30%: ' + formatRupiah(bounds.minDp) + ' (maksimal ' + formatRupiah(bounds.maxHarga) + ')';
        }

        elTotal.textContent = bounds.isRange
            ? formatRupiah(bounds.minHarga) + ' - ' + formatRupiah(bounds.maxHarga)
            : formatRupiah(bounds.minHarga);
        if (elNote) {
            elNote.textContent = 'Sisa pelunasan mengikuti kesepakatan desain.';
            elNote.style.display = bounds.isRange ? 'block' : 'none';
        }

        var currentVal = validateNominal(bounds);
        updateQuickButtons(bounds, currentVal || 0);

        if (isLunas) {
            elLabelSekarang.textContent = 'Bayar Sekarang (Lunas)';
            elDp.textContent = bounds.isRange
                ? formatRupiah(bounds.minHarga) + ' - ' + formatRupiah(bounds.maxHarga)
                : formatRupiah(bounds.minHarga);
            elLabelSisa.textContent = 'Sisa Pelunasan';
            elSisa.textContent = 'Rp 0 (Lunas)';
            return;
        }

        if (currentVal === null) {
            elLabelSekarang.textContent = 'Bayar Sekarang (DP)';
            elDp.textContent = '-';
            elLabelSisa.textContent = 'Sisa Pelunasan';
            elSisa.textContent = '-';
            return;
        }

        if (!bounds.isRange && currentVal >= bounds.minHarga) {
            elLabelSekarang.textContent = 'Bayar Sekarang (Lunas)';
            elDp.textContent = formatRupiah(currentVal);
            elLabelSisa.textContent = 'Sisa Pelunasan';
            elSisa.textContent = 'Rp 0 (Lunas)';
        } else {
            elLabelSekarang.textContent = 'Bayar Sekarang (DP)';
            elDp.textContent = formatRupiah(currentVal);
            elLabelSisa.textContent = 'Sisa Pelunasan';
            elSisa.textContent = bounds.isRange
                ? formatRupiah(Math.max(0, bounds.minHarga - currentVal)) + ' - ' + formatRupiah(Math.max(0, bounds.maxHarga - currentVal))
                : formatRupiah(Math.max(0, bounds.minHarga - currentVal));
        }
    }

    select.addEventListener('change', function () {
        updateSummary(true);
    });
    if (radioDp) radioDp.addEventListener('change', function () { updateSummary(false); });
    if (radioLunas) radioLunas.addEventListener('change', function () { updateSummary(false); });

    if (nominalInput) {
        nominalInput.addEventListener('input', function () {
            updateSummary(false);
        });
        nominalInput.addEventListener('blur', function () {
            var digits = onlyDigits(nominalInput.value);
            nominalInput.value = digits ? formatRibuan(parseInt(digits, 10)) : '';
            updateSummary(false);
        });
    }

    quickBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (radioDp) radioDp.checked = true;
            var presetVal = btn.getAttribute('data-value') || '0';
            if (nominalInput) {
                nominalInput.value = formatRibuan(parseInt(presetVal, 10));
            }
            updateSummary(false);
        });
    });

    if (form) {
        form.addEventListener('submit', function (e) {
            if (radioDp && radioDp.checked && validateNominal(getBounds()) === null) {
                e.preventDefault();
                if (nominalInput) nominalInput.focus();
            }
        });
    }

    if (hasInitialOld) {
        var initDigits = onlyDigits(nominalInput.value);
        if (initDigits) {
            nominalInput.value = formatRibuan(parseInt(initDigits, 10));
        }
        updateSummary(false);
    } else {
        updateSummary(true);
    }
})();
</script>
@endpush

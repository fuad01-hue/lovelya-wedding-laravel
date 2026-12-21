@extends('layouts.app')

@section('title', 'Form Pemesanan - Lovelya Wedding')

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
                <li>DP minimal 30% dalam 24 jam sejak pemesanan (jadwal belum terkunci sebelum DP diterima).</li>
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
                        <option value="{{ $pkg['id_paket'] }}" {{ (string) old('id_paket', $selectedPaketId) === (string) $pkg['id_paket'] ? 'selected' : '' }}>
                            {{ $pkg['nama_paket'] }} - {{ \App\Support\WeddingConfig::rupiah($pkg['harga']) }}
                        </option>
                    @endforeach
                </select>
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

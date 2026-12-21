@extends('layouts.app')

@section('title', 'Katalog Layanan - Lovelya Wedding')

@push('styles')
<style>
    .cust-shell {
        width: 100%;
        max-width: 1640px;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 24px 48px 56px;
    }
    .cust-hero {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 26px rgba(107, 68, 35, 0.08);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }
    .cust-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }
    .cust-filter-btn {
        background: #FFFFFF;
        color: #2C221E;
        border: 1px solid #D8CBB8;
        border-radius: 999px;
        padding: 8px 18px;
        min-height: 44px;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
    }
    .cust-filter-btn.active {
        background: #9e472a;
        color: #FFFFFF;
        border-color: #9e472a;
    }
    .cust-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .cust-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(107, 68, 35, 0.10);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cust-card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        object-position: center 15%;
        display: block;
    }
    .cust-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
        justify-content: space-between;
    }
    .cust-card-title {
        margin: 0 0 6px;
        font-size: 1.25rem;
        color: #2C221E;
    }
    .cust-card-price {
        font-weight: 700;
        color: #2d6a4f;
        font-variant-numeric: tabular-nums;
        font-size: 0.98rem;
        margin-bottom: 8px;
    }
    .cust-card-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }
    .btn-lw-sm {
        flex: 1;
        min-height: 44px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 0 10px;
    }
    @media (max-width: 768px) {
        .cust-shell { padding: 16px 14px 48px; }
        .cust-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .cust-card-img { height: 135px; }
        .cust-card-body { padding: 12px; }
        .cust-card-actions { flex-direction: column; }
    }
</style>
@endpush

@section('content')
@php
    $waUrl = \App\Support\WeddingConfig::whatsappUrl('Halo Admin Lovelya Wedding, saya ' . $user->nama_lengkap . ' ingin berkonsultasi mengenai paket pernikahan.');
    $imgMap = [
        1 => asset('assets/img/pelaminan-sedang.png'),
        2 => asset('assets/img/pelaminan-tinggi.png'),
        3 => asset('assets/img/pengantin-jawa.jpg'),
        4 => asset('assets/img/unduh-mantu.jpg'),
        5 => asset('assets/img/pengantin-minang.jpg'),
        6 => asset('assets/img/makeup-wisuda-standard.png'),
        7 => asset('assets/img/photobooth-wedding.jpg'),
        8 => asset('images/paket-akad-intimate.jpg'),
    ];
@endphp

<div class="cust-shell">
    <section class="cust-hero">
        <div>
            <h1 style="margin:0 0 6px; font-size:1.9rem;">Selamat Datang, {{ $user->nama_lengkap }}</h1>
            <p style="margin:0; color:#4A3B34; font-size:0.95rem;">Pilih layanan dekorasi dan rias pengantin resmi dari Lovelya Wedding.</p>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
               style="background:#15803D; color:#FFFFFF; text-decoration:none; padding:0 16px; min-height:44px; border-radius:8px; font-weight:600; display:inline-flex; align-items:center;">
                Chat WA
            </a>
            <a href="{{ \App\Support\WeddingConfig::INSTAGRAM_URL }}" target="_blank" rel="noopener noreferrer"
               style="background:#FFFFFF; color:#2C221E; border:1px solid #C8B8A8; text-decoration:none; padding:0 16px; min-height:44px; border-radius:8px; font-weight:500; display:inline-flex; align-items:center;">
                Buka IG
            </a>
            <a href="{{ route('customer.order') }}"
               style="background:#9e472a; color:#FFFFFF; text-decoration:none; padding:0 18px; min-height:44px; border-radius:8px; font-weight:600; display:inline-flex; align-items:center;">
                Form Pemesanan
            </a>
        </div>
    </section>


    <div class="cust-filter-bar" role="tablist" aria-label="Filter Kategori Layanan">
        <button type="button" class="cust-filter-btn active" data-filter="all">Semua (7)</button>
        <button type="button" class="cust-filter-btn" data-filter="pelaminan">Pelaminan</button>
        <button type="button" class="cust-filter-btn" data-filter="rias">Rias &amp; Makeup</button>
        <button type="button" class="cust-filter-btn" data-filter="dekorasi">Dekorasi Tambahan</button>
    </div>

    <div class="cust-grid" id="catalogGrid">
        @foreach($paketList as $pkg)
            @php
                $namaLower = mb_strtolower($pkg['nama_paket'], 'UTF-8');
                if (str_contains($namaLower, 'pelaminan')) {
                    $kat = 'pelaminan';
                } elseif (str_contains($namaLower, 'rias') || str_contains($namaLower, 'makeup')) {
                    $kat = 'rias';
                } else {
                    $kat = 'dekorasi';
                }
                $imgSrc = $imgMap[(int) $pkg['id_paket']] ?? asset('assets/img/pelaminan-sedang.png');
                $ringkasDesc = trim((string) preg_replace('/\r?\n-\s*Termasuk:.*$/is', '', (string) $pkg['deskripsi']));
            @endphp
            <article class="cust-card" data-category="{{ $kat }}">
                <img src="{{ $imgSrc }}" alt="{{ $pkg['nama_paket'] }}" width="400" height="200" class="cust-card-img">
                <div class="cust-card-body">
                    <div>
                        <h2 class="cust-card-title">{{ $pkg['nama_paket'] }}</h2>
                        <div class="cust-card-price">
                            @if(str_contains($namaLower, 'pelaminan tinggi'))
                                Rp 25.000.000 - Rp 30.000.000
                            @else
                                {{ \App\Support\WeddingConfig::rupiah($pkg['harga']) }}
                            @endif
                        </div>
                        <p style="font-size:0.88rem; color:#4A3B34; line-height:1.5; margin:0; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                            {{ $ringkasDesc }}
                        </p>
                    </div>
                    <div class="cust-card-actions">
                        <a href="{{ route('paket.detail', $pkg['id_paket']) }}" class="btn-lw-sm" style="background:#FFFFFF; color:#2C221E; border:1px solid #C8B8A8;">Detail</a>
                        <a href="{{ route('customer.order', ['paket' => $pkg['id_paket']]) }}" class="btn-lw-sm" style="background:#9e472a; color:#FFFFFF;">Pesan</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.cust-filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.cust-filter-btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var filter = btn.getAttribute('data-filter');
        document.querySelectorAll('#catalogGrid .cust-card').forEach(function (card) {
            if (filter === 'all' || card.getAttribute('data-category') === filter) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>
@endpush

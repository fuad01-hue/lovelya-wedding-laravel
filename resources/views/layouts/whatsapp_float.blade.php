@php
    $waCustomerName = '';
    if (Auth::check()) {
        $u = Auth::user();
        $waCustomerName = trim($u->nama_lengkap ?? $u->username ?? '');
    }
    $waMessage = $waCustomerName !== ''
        ? "Halo Lovelya Wedding, saya {$waCustomerName} ingin bertanya seputar paket & jadwal acara."
        : "Halo Lovelya Wedding, saya ingin bertanya seputar paket & jadwal acara.";
    $waUrl = 'https://wa.me/6285178026366?text=' . rawurlencode($waMessage);
@endphp
<style>
.lw-wa-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 6px 18px 6px 7px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #f2e4e4;
    box-shadow: 0 6px 20px rgba(28, 33, 29, 0.12);
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.lw-wa-float:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(28, 33, 29, 0.16);
}
.lw-wa-float__icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #25D366;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.lw-wa-float__text {
    color: #1f1916;
    font-weight: 600;
    font-size: 14.5px;
    line-height: 1;
    white-space: nowrap;
}
@media (max-width: 768px) {
    body {
        padding-bottom: 84px;
    }
    .lw-wa-float {
        bottom: 14px;
        right: 14px;
        padding: 5px 14px 5px 6px;
        gap: 8px;
    }
    .lw-wa-float__icon {
        width: 34px;
        height: 34px;
    }
    .lw-wa-float__text {
        font-size: 13.5px;
    }
}
@media print {
    .lw-wa-float {
        display: none !important;
    }
}
</style>
<a href="{{ $waUrl }}"
   class="lw-wa-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Tanya kami melalui WhatsApp">
    <span class="lw-wa-float__icon" aria-hidden="true">
        <svg viewBox="0 0 32 32" width="21" height="21" fill="#ffffff" aria-hidden="true">
            <path d="M16 3C8.82 3 3 8.82 3 16c0 2.3.6 4.55 1.74 6.53L3 29l6.65-1.74A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm0 23.62c-2.06 0-4.08-.55-5.84-1.6l-.42-.25-3.95 1.03 1.05-3.85-.27-.4A10.58 10.58 0 0 1 5.38 16c0-5.86 4.76-10.62 10.62-10.62S26.62 10.14 26.62 16 21.86 26.62 16 26.62zm5.82-7.95c-.32-.16-1.88-.93-2.17-1.04-.29-.1-.5-.16-.71.16-.21.32-.82 1.04-1 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.35-.26-.62-.52-.54-.71-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.1-1.12 2.67s1.15 3.1 1.31 3.31c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.68.77.24 1.47.21 2.02.13.62-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37z"/>
        </svg>
    </span>
    <span class="lw-wa-float__text">Tanya kami</span>
</a>

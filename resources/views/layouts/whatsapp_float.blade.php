@php
    $waCustomerName = '';
    if (Auth::check()) {
        $u = Auth::user();
        $waCustomerName = trim($u->nama_lengkap ?? $u->username ?? '');
    }
    $waMessage = $waCustomerName !== ''
        ? "Halo Lovelya Wedding, saya {$waCustomerName} ingin bertanya seputar paket & jadwal acara."
        : "Halo Lovelya Wedding, saya ingin bertanya seputar paket & jadwal acara.";
    $waUrl = \App\Support\WeddingConfig::whatsappUrl($waMessage);
    $igUrl = \App\Support\WeddingConfig::INSTAGRAM_URL;
@endphp
<style>
.lw-float-stack,
.floating-contact {
    position: fixed;
    bottom: calc(1rem + env(safe-area-inset-bottom));
    right: calc(1rem + env(safe-area-inset-right));
    z-index: 9999;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
}
.lw-float-btn {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    min-width: 48px;
    height: 48px;
    padding: 6px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #ede4da;
    box-shadow: 0 6px 20px rgba(28, 33, 29, 0.12);
    color: #1f1916;
    text-decoration: none;
    cursor: pointer;
    box-sizing: border-box;
    transition: box-shadow 0.2s ease, border-color 0.2s ease;
}
.lw-float-btn:focus-visible {
    outline: 2px solid #9e472a;
    outline-offset: 2px;
    box-shadow: 0 10px 24px rgba(28, 33, 29, 0.16);
    border-color: #d8cbb8;
}
.lw-float-btn__icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.lw-float-btn__icon--wa {
    background: #25D366;
}
.lw-float-btn__icon--ig {
    background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
}
.floating-label {
    display: inline-grid;
    grid-template-columns: 0fr;
    opacity: 0;
    margin: 0;
    transition: grid-template-columns 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, margin 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}
.floating-label__inner {
    overflow: hidden;
    white-space: nowrap;
    color: #1f1916;
    font-weight: 600;
    font-size: 14.5px;
    line-height: 1;
}
@media (hover: hover) and (pointer: fine) {
    .lw-float-btn:hover {
        box-shadow: 0 10px 24px rgba(28, 33, 29, 0.16);
        border-color: #d8cbb8;
    }
    .lw-float-btn:hover .floating-label {
        grid-template-columns: 1fr;
        opacity: 1;
        margin: 0 0.5rem 0 0.625rem;
    }
}
.lw-float-btn:focus-visible .floating-label {
    grid-template-columns: 1fr;
    opacity: 1;
    margin: 0 0.5rem 0 0.625rem;
}
@media (prefers-reduced-motion: reduce) {
    .lw-float-btn,
    .floating-label {
        transition: none;
    }
}
@media print {
    .lw-float-stack,
    .floating-contact {
        display: none !important;
    }
}
</style>
<div class="lw-float-stack floating-contact">
    <a href="{{ $igUrl }}"
       class="lw-float-btn"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Buka Instagram Lovelya Wedding">
        <span class="floating-label"><span class="floating-label__inner">@lovelya_rias_pengantin</span></span>
        <span class="lw-float-btn__icon lw-float-btn__icon--ig" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
        </span>
    </a>
    <a href="{{ $waUrl }}"
       class="lw-float-btn"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Tanya kami lewat WhatsApp">
        <span class="floating-label"><span class="floating-label__inner">Tanya kami</span></span>
        <span class="lw-float-btn__icon lw-float-btn__icon--wa" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="20" height="20" fill="#ffffff" aria-hidden="true">
                <path d="M16 3C8.82 3 3 8.82 3 16c0 2.3.6 4.55 1.74 6.53L3 29l6.65-1.74A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm0 23.62c-2.06 0-4.08-.55-5.84-1.6l-.42-.25-3.95 1.03 1.05-3.85-.27-.4A10.58 10.58 0 0 1 5.38 16c0-5.86 4.76-10.62 10.62-10.62S26.62 10.14 26.62 16 21.86 26.62 16 26.62zm5.82-7.95c-.32-.16-1.88-.93-2.17-1.04-.29-.1-.5-.16-.71.16-.21.32-.82 1.04-1 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.35-.26-.62-.52-.54-.71-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.1-1.12 2.67s1.15 3.1 1.31 3.31c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.68.77.24 1.47.21 2.02.13.62-.09 1.88-.77 2.15-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37z"/>
            </svg>
        </span>
    </a>
</div>

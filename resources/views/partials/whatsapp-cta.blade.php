<style>
    .wa-cta {
        position: fixed;
        z-index: 950;
        right: 24px;
        bottom: max(24px, env(safe-area-inset-bottom));
        display: inline-flex;
        flex-direction: row-reverse;
        align-items: center;
        gap: 10px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(14px) scale(.94);
        transition:
            opacity .38s cubic-bezier(.22, 1, .36, 1),
            transform .38s cubic-bezier(.22, 1, .36, 1),
            visibility 0s linear .38s;
    }
    .wa-cta.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0) scale(1);
        transition:
            opacity .38s cubic-bezier(.22, 1, .36, 1),
            transform .38s cubic-bezier(.22, 1, .36, 1),
            visibility 0s linear 0s;
    }
    .wa-cta-label {
        padding: 8px 13px;
        border: 1px solid rgba(20, 47, 91, .08);
        border-radius: 999px;
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 8px 22px rgba(13, 36, 68, .12);
        color: #142945;
        font: 600 12.5px/1.2 Inter, "Segoe UI", Arial, sans-serif;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(8px);
        pointer-events: none;
        transition: opacity .22s ease, transform .22s ease;
    }
    .wa-cta-button:hover + .wa-cta-label,
    .wa-cta-button:focus-visible + .wa-cta-label {
        opacity: 1;
        transform: translateX(0);
    }
    .wa-cta-button {
        position: relative;
        display: grid;
        width: 56px;
        height: 56px;
        place-items: center;
        border-radius: 999px;
        background: linear-gradient(135deg, #25d366 0%, #1ebe5b 100%);
        box-shadow: 0 10px 26px rgba(31, 184, 87, .34), 0 2px 8px rgba(10, 26, 48, .14);
        color: #fff;
        text-decoration: none;
        isolation: isolate;
        transition: transform .22s cubic-bezier(.22, 1, .36, 1), box-shadow .22s ease, filter .22s ease;
    }
    .wa-cta-button:hover {
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 14px 32px rgba(31, 184, 87, .42), 0 4px 10px rgba(10, 26, 48, .16);
        filter: brightness(1.03);
    }
    .wa-cta-button:active {
        transform: translateY(0) scale(.98);
    }
    .wa-cta-button:focus-visible {
        outline: 3px solid #86efac;
        outline-offset: 4px;
    }
    .wa-cta-button svg {
        position: relative;
        z-index: 1;
        display: block;
        width: 28px;
        height: 28px;
        fill: currentColor;
    }
    .wa-cta-ring {
        position: absolute;
        z-index: -1;
        inset: 0;
        border-radius: inherit;
        background: rgba(37, 211, 102, .45);
        pointer-events: none;
        opacity: 0;
    }
    .wa-cta.is-visible .wa-cta-ring {
        animation: waCtaPulse 2.4s cubic-bezier(.22, .61, .36, 1) infinite;
    }
    .wa-cta.is-visible .wa-cta-ring--delay {
        animation-delay: 1.2s;
    }
    .wa-cta-button:hover .wa-cta-ring {
        animation-play-state: paused;
        opacity: 0;
    }
    @keyframes waCtaPulse {
        0% {
            transform: scale(1);
            opacity: .55;
        }
        75% {
            transform: scale(1.62);
            opacity: 0;
        }
        100% {
            transform: scale(1.62);
            opacity: 0;
        }
    }
    @media (max-width: 700px) {
        .wa-cta {
            right: 16px;
            bottom: max(16px, env(safe-area-inset-bottom));
        }
        .wa-cta-button {
            width: 52px;
            height: 52px;
        }
        .wa-cta-button svg {
            width: 26px;
            height: 26px;
        }
        .wa-cta-label {
            display: none;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .wa-cta,
        .wa-cta.is-visible,
        .wa-cta-button,
        .wa-cta-label {
            transition-duration: .01ms;
        }
        .wa-cta.is-visible .wa-cta-ring {
            animation: none;
        }
    }
</style>

<div class="wa-cta" id="waCta" aria-hidden="true">
    <a
        class="wa-cta-button"
        id="waCtaLink"
        href="https://wa.me/628561039882?text=Hello%20PT%20Sinar%20Mutiara%20Cakrabuana%2C%20I%20would%20like%20to%20inquire%20about%20Yuken%20products."
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat via WhatsApp"
        tabindex="-1"
        data-no-transition
    >
        <span class="wa-cta-ring" aria-hidden="true"></span>
        <span class="wa-cta-ring wa-cta-ring--delay" aria-hidden="true"></span>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.96L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42ZM12.07 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.85 9.85 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.9 6.99c0 5.45-4.44 9.89-9.88 9.89Zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.88 1.21 3.08.15.2 2.09 3.19 5.06 4.47.71.31 1.26.49 1.69.63.71.22 1.35.19 1.86.11.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
        </svg>
    </a>
    <span class="wa-cta-label" aria-hidden="true">Chat via WhatsApp</span>
</div>

<script>
    (() => {
        const waCta = document.getElementById('waCta');
        const waCtaLink = document.getElementById('waCtaLink');
        if (!waCta || !waCtaLink) return;

        const scrollThreshold = 100;
        const syncWaCta = () => {
            const visible = window.scrollY > scrollThreshold;
            waCta.classList.toggle('is-visible', visible);
            waCta.setAttribute('aria-hidden', String(!visible));
            if (visible) {
                waCtaLink.removeAttribute('tabindex');
            } else {
                waCtaLink.setAttribute('tabindex', '-1');
            }
        };

        window.addEventListener('scroll', syncWaCta, { passive: true });
        syncWaCta();
    })();
</script>

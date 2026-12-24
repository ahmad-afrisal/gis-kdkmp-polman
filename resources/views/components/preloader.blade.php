<style>
    .site-preloader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: grid;
        place-items: center;
        overflow: hidden;
        background:
            radial-gradient(circle at 18% 20%, rgba(244, 63, 94, .18), transparent 32%),
            radial-gradient(circle at 82% 78%, rgba(16, 185, 129, .2), transparent 34%),
            linear-gradient(145deg, #071b18, #0d2923 55%, #101827);
        color: #fff;
        opacity: 1;
        visibility: visible;
        transition: opacity .45s ease, visibility 0s linear .45s;
    }

    .site-preloader.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .site-preloader__content {
        display: flex;
        width: min(100% - 2rem, 24rem);
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .site-preloader__mark {
        position: relative;
        display: grid;
        width: 7rem;
        height: 7rem;
        place-items: center;
        margin-bottom: 1.75rem;
    }

    .site-preloader__ring,
    .site-preloader__ring::before {
        position: absolute;
        inset: 0;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 9999px;
        content: "";
        animation: site-preloader-pulse 2.2s ease-out infinite;
    }

    .site-preloader__ring::before {
        inset: .55rem;
        border-color: rgba(251, 113, 133, .45);
        animation-delay: .45s;
    }

    .site-preloader__logo {
        position: relative;
        z-index: 1;
        width: 4.25rem;
        height: 4.25rem;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 1.35rem;
        background: rgba(255, 255, 255, .96);
        object-fit: contain;
        padding: .45rem;
        box-shadow: 0 12px 40px rgba(0, 0, 0, .28);
    }

    .site-preloader__eyebrow {
        color: #fda4af;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .24em;
        text-transform: uppercase;
    }

    .site-preloader__title {
        margin-top: .65rem;
        font-size: clamp(1.35rem, 5vw, 1.8rem);
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .site-preloader__message {
        margin-top: .5rem;
        color: #cbd5e1;
        font-size: .9rem;
    }

    .site-preloader__track {
        width: 10rem;
        height: .25rem;
        overflow: hidden;
        margin-top: 1.75rem;
        border-radius: 9999px;
        background: rgba(255, 255, 255, .16);
    }

    .site-preloader__bar {
        width: 42%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #fb7185, #34d399);
        animation: site-preloader-progress 1.35s ease-in-out infinite;
    }

    @keyframes site-preloader-pulse {
        0% {
            opacity: .8;
            transform: scale(.78);
        }

        100% {
            opacity: 0;
            transform: scale(1.25);
        }
    }

    @keyframes site-preloader-progress {
        0% {
            transform: translateX(-115%);
        }

        100% {
            transform: translateX(250%);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .site-preloader,
        .site-preloader__ring,
        .site-preloader__ring::before,
        .site-preloader__bar {
            animation: none;
            transition-duration: .01ms;
        }

        .site-preloader__bar {
            width: 100%;
            opacity: .75;
        }
    }
</style>

<div id="site-preloader" class="site-preloader" role="status" aria-live="polite" aria-label="Memuat website">
    <div class="site-preloader__content">
        <div class="site-preloader__mark" aria-hidden="true">
            <span class="site-preloader__ring"></span>
            <img class="site-preloader__logo" src="{{ asset('images/logo.png') }}" alt="">
        </div>
        <p class="site-preloader__eyebrow">Koperasi Polewali Mandar</p>
        <p class="site-preloader__title">Menyiapkan informasi koperasi</p>
        <p class="site-preloader__message">Mohon tunggu sebentar, halaman sedang dimuat.</p>
        <div class="site-preloader__track" aria-hidden="true">
            <div class="site-preloader__bar"></div>
        </div>
    </div>
</div>

<script>
    (() => {
        const preloader = document.getElementById('site-preloader');
        if (!preloader) return;

        let hidden = false;
        const hidePreloader = () => {
            if (hidden) return;
            hidden = true;
            preloader.classList.add('is-hidden');
            document.body.style.overflow = '';
            window.setTimeout(() => preloader.remove(), 500);
        };

        document.body.style.overflow = 'hidden';
        window.addEventListener('load', hidePreloader, {
            once: true
        });
        window.setTimeout(hidePreloader, 10000);

        if (document.readyState === 'complete') {
            hidePreloader();
        }
    })();
</script>

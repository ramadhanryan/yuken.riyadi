<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>Page not found | Yuken</title>
    @include('partials.styles-product')
    <style>
        body.error-page { min-height: 100vh; background: #f4f6f8; }
        .error-page .navbar { transform: translateY(0); opacity: 1; }
        .not-found { position: relative; display: grid; min-height: max(620px,calc(100svh - 78px)); margin-top: 78px; overflow: hidden; place-items: center; padding: 76px 24px; isolation: isolate; background: linear-gradient(145deg,#f8fafc,#edf2f7); text-align: center; }
        .not-found::before, .not-found::after { position: absolute; z-index: -1; width: min(58vw,650px); aspect-ratio: 1; content: ""; border: 1px solid rgba(41,72,162,.1); border-radius: 50%; box-shadow: 0 0 0 42px rgba(41,72,162,.035),0 0 0 90px rgba(41,72,162,.025); }
        .not-found::before { top: -58%; right: -17%; }
        .not-found::after { bottom: -65%; left: -20%; }
        .not-found-content { width: min(670px,100%); }
        .not-found-code { margin: 0; color: #2948a2; font-size: clamp(100px,22vw,210px); font-weight: 800; line-height: .82; letter-spacing: -.09em; }
        .not-found-kicker { margin: 28px 0 12px; color: #1769c2; font-size: 11px; font-weight: 750; letter-spacing: .2em; text-transform: uppercase; }
        .not-found-title { margin: 0; color: #142945; font-size: clamp(30px,5vw,48px); line-height: 1.1; letter-spacing: -.045em; }
        .not-found-copy { max-width: 500px; margin: 16px auto 0; color: #68778c; font-size: 15px; line-height: 1.75; }
        .not-found-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 30px; }
        .not-found-link { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; padding: 0 19px; border: 1px solid #cbd5e1; border-radius: 4px; color: #2948a2; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .2s,border-color .2s,color .2s,transform .2s; }
        .not-found-link:hover { transform: translateY(-2px); border-color: #2948a2; background: #fff; }
        .not-found-link.primary { border-color: #2948a2; background: #2948a2; color: #fff; }
        .not-found-link.primary:hover { background: #1e3c8a; }
        @media (max-width:700px) { .not-found { min-height: calc(100svh - 68px); margin-top: 68px; padding: 56px 20px; } .not-found::before,.not-found::after { width: 88vw; } .not-found-actions { flex-direction: column; align-items: stretch; } }
    </style>
</head>
<body class="error-page">
    @include('partials.navbar')
    <main class="not-found">
        <div class="not-found-content">
            <p class="not-found-code" aria-hidden="true">404</p>
            <p class="not-found-kicker">Page not found</p>
            <h1 class="not-found-title">This page could not be found.</h1>
            <p class="not-found-copy">The link may be outdated, or the address may have been entered incorrectly. You can return home or continue browsing our products and applications.</p>
            <nav class="not-found-actions" aria-label="Helpful links">
                <a class="not-found-link primary" href="{{ url('/') }}">Back to home</a>
                <a class="not-found-link" href="{{ route('products.index') }}">Browse products</a>
                <a class="not-found-link" href="{{ route('applications.index') }}">Explore applications</a>
            </nav>
        </div>
    </main>
        <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-logos"><img class="footer-logo-smc" src="{{ asset('images/smc-logo.png') }}" alt="SMC — PT Sinar Mutiara Cakrabuana"></div>
                <p class="footer-text">Wisma 47, Jl Cideng Barat No.46D - 47<br>Kel. Cideng, Kec. Gambir<br>Jakarta Pusat 10150 - Indonesia</p>
            </div>
            <div class="footer-product">
                <p class="footer-heading">Product</p>
                <ul class="footer-list">
                    <li><a href="{{ route('products.index', ['category' => 'flow-controls']) }}">Flow Controls</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'linear-servo-valves']) }}">Linear Servo Valves</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'pumps']) }}">Pumps</a></li>
                    <li><a href="{{ route('products.index') }}">All products</a></li>
                </ul>
            </div>
            <div class="footer-company">
                <p class="footer-heading">Company</p>
                <ul class="footer-list">
                    <li><a href="https://group.riyadi.co.id/about">About Riyadi Group</a></li>
                    <li><a href="https://www.yuken.co.jp/en/corp/info">About Yuken</a></li>
                    <li><a href="{{ route('applications.index') }}">Applications</a></li>
                    <li><a href="{{ url('/contact') }}">Contact us</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <p class="footer-heading">Get in touch</p>
                <div class="footer-contact-item"><span class="footer-contact-label">Email</span><a class="footer-contact-value" href="mailto:suminoue@riyadi.co.id">suminoue@riyadi.co.id</a></div>
                <div class="footer-contact-item"><span class="footer-contact-label">Hours</span><span class="footer-contact-value">Monday-Friday 08.00 AM - 05.00 PM</span></div>
            </div>
        </div>
        <div class="footer-bottom"><div class="footer-bottom-inner"><p class="footer-copy">© 2026 Sinar Mutiara Cakrabuana. Yuken Distributor in Indonesia.</p><div class="footer-meta"><a href="{{ url('/privacy') }}">Privacy policy</a><a href="{{ url('/privacy') }}">Terms &amp; conditions</a></div></div></div>
    </footer>
    @include('partials.scripts')
</body>
</html>

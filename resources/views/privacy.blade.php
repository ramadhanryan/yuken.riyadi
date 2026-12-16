<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172477">
    <title>Privacy Policy | PT Sinar Mutiara Cakrabuana</title>
    @include('partials.styles-contact')
    @include('partials.footer-styles')
    <style>
        :root { --privacy-navy: #172477; --privacy-orange: #f39200; --privacy-ink: #263653; --privacy-muted: #52627a; --privacy-border: #e1e5ea; --privacy-bg: #f4f7fa; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 104px; }
        body { margin: 0; color: var(--privacy-ink); background: var(--privacy-bg); font-family: Inter, "Segoe UI", Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        .privacy-hero { min-height: 408px; display: grid; place-items: center; padding: 105px 24px 58px; text-align: center; color: #fff; background: linear-gradient(115deg, #172477 0%, #1c1b78 100%); }
        .privacy-hero-inner { width: min(760px, 100%); }
        .privacy-shield { width: 70px; height: 70px; display: grid; place-items: center; margin: 0 auto 25px; border-radius: 50%; background: rgba(105, 132, 231, .32); }
        .privacy-shield svg { width: 33px; height: 33px; }
        .privacy-hero h1 { margin: 0 0 13px; font-size: clamp(32px, 4vw, 40px); font-weight: 500; letter-spacing: -.025em; }
        .privacy-hero p { max-width: 700px; margin: 0 auto; color: rgba(255,255,255,.84); font-size: 18px; line-height: 1.55; }
        .privacy-updated { display: block; margin-top: 20px; color: #c6d0ff; font-size: 13px; }
        .privacy-main { min-height: 60vh; padding: 42px 22px 72px; background: var(--privacy-bg); }
        .privacy-layout { display: grid; grid-template-columns: 224px minmax(0, 1fr); gap: 42px; width: min(1100px, 100%); margin: 0 auto; align-items: start; }
        .privacy-toc { position: sticky; top: 28px; padding: 20px 12px 16px; border: 1px solid var(--privacy-border); border-radius: 12px; background: #fff; }
        .privacy-toc h2 { margin: 0 9px 13px; font-size: 14px; font-weight: 600; }
        .privacy-toc-list { display: grid; gap: 5px; }
        .privacy-toc a { min-height: 36px; display: flex; align-items: center; gap: 10px; padding: 7px 10px; border-radius: 7px; color: #52627a; font-size: 13px; text-decoration: none; transition: background-color .18s ease, color .18s ease; }
        .privacy-toc a:hover { background: #fff4e3; color: #9b5c00; }
        .privacy-toc a[aria-current="location"] { color: #fff; background: var(--privacy-orange); }
        .privacy-toc svg { width: 16px; height: 16px; flex: 0 0 16px; stroke: currentColor; }
        .privacy-article { min-width: 0; padding: 38px 40px; border: 1px solid var(--privacy-border); border-radius: 12px; background: #fff; box-shadow: 0 3px 14px rgba(24, 45, 79, .035); }
        .privacy-section { scroll-margin-top: 104px; padding: 0 0 28px; margin: 0 0 28px; border-bottom: 1px solid var(--privacy-border); }
        .privacy-section:last-child { padding-bottom: 0; margin-bottom: 0; border-bottom: 0; }
        .privacy-section h2 { display: flex; align-items: center; gap: 12px; margin: 0 0 13px; color: #1d2d49; font-size: 19px; font-weight: 600; line-height: 1.35; }
        .privacy-section h2 svg { width: 20px; height: 20px; flex: 0 0 20px; color: var(--privacy-orange); stroke: currentColor; }
        .privacy-section p, .privacy-section li { color: var(--privacy-muted); font-size: 14px; line-height: 1.7; }
        .privacy-section p { margin: 0 0 12px; }
        .privacy-section p:last-child { margin-bottom: 0; }
        .privacy-section ul { display: grid; gap: 7px; margin: 8px 0 12px; padding-left: 22px; }
        .privacy-section li strong { color: #263653; font-weight: 600; }
        .privacy-contact-card { display: grid; gap: 10px; margin: 17px 0 13px; padding: 19px 20px; border-radius: 10px; background: #f7f8fa; }
        .privacy-contact-card p { margin: 0; overflow-wrap: anywhere; }
        .privacy-contact-card a { color: #203d91; text-decoration-thickness: 1px; text-underline-offset: 2px; }
        @media (max-width: 1023px) {
            .privacy-layout { grid-template-columns: 190px minmax(0, 1fr); gap: 24px; }
            .privacy-article { padding: 30px; }
        }
        @media (max-width: 767px) {
            .privacy-hero { min-height: auto; padding: 105px 20px 48px; }
            .privacy-shield { width: 62px; height: 62px; margin-bottom: 20px; }
            .privacy-hero p { font-size: 15px; }
            .privacy-main { padding: 20px 14px 44px; }
            .privacy-layout { display: flex; flex-direction: column; gap: 16px; }
            .privacy-toc { position: static; width: 100%; padding: 15px 12px 12px; }
            .privacy-toc h2 { margin-bottom: 10px; }
            .privacy-toc-list { display: flex; overflow-x: auto; gap: 6px; padding-bottom: 4px; scrollbar-width: thin; }
            .privacy-toc a { min-width: max-content; }
            .privacy-article { width: 100%; padding: 22px 20px; }
            .privacy-section { padding-bottom: 22px; margin-bottom: 22px; }
            .privacy-section h2 { font-size: 18px; }
        }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } *, *::before, *::after { transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    @include('partials.navbar')
    <header class="privacy-hero">
        <div class="privacy-hero-inner">
            <div class="privacy-shield" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <h1>Privacy Policy</h1>
            <p>We are committed to protecting your privacy and being transparent about how information is collected and used when you visit PT Sinar Mutiara Cakrabuana's website.</p>
            <!-- <time class="privacy-updated" datetime="2025-08-01">Last updated: August 1, 2025</time> -->
        </div>
    </header>

    <main class="privacy-main">
        <div class="privacy-layout">
            <nav class="privacy-toc" aria-label="Privacy policy sections">
                <h2>Quick Navigation</h2>
                <div class="privacy-toc-list">
                    <a href="#introduction" aria-current="location"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg><span>Introduction</span></a>
                    <a href="#data-collection"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/></svg><span>Data Collection</span></a>
                    <a href="#use-of-data"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9L16 20.5h-2.8l-.4-1.8a8 8 0 0 1-1.7 0l-.4 1.8H8l-.3-1.7a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1-.2-1.8l-1.5-1v-2.8l1.7-.4a8 8 0 0 1 .8-1.5l-.7-1.7 2.4-1.4 1.1 1.4a8 8 0 0 1 1.8-.2l1-1.5h2.8l.4 1.7a8 8 0 0 1 1.5.8l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 .2 1.8l1.5 1v2.8l-1.7.4a8 8 0 0 1-.4 1.4Z"/></svg><span>Use of Data</span></a>
                    <a href="#cookies"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg><span>Cookies</span></a>
                    <a href="#third-parties"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg><span>Third-party Services</span></a>
                    <a href="#your-rights"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM16 11l2 2 4-4"/></svg><span>Your Rights</span></a>
                    <a href="#contact-us"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><span>Contact Us</span></a>
                </div>
            </nav>

            <article class="privacy-article" aria-label="Privacy Policy">
                <section class="privacy-section" id="introduction">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>Introduction</h2>
                    <p>This Privacy Policy explains how PT Sinar Mutiara Cakrabuana collects, uses, and safeguards information when you visit this website or contact us about our products and services.</p>
                </section>

                <section class="privacy-section" id="data-collection">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/></svg>Data Collection</h2>
                    <p>When you contact us or submit information through this website, we may collect personal information such as:</p>
                    <ul>
                        <li><strong>Contact details:</strong> name, email address, and phone number.</li>
                        <li><strong>Business details:</strong> company name and address.</li>
                        <li><strong>Technical information:</strong> browser type, pages visited, and device information.</li>
                    </ul>
                    <p>We use technical information to understand how visitors use the website.</p>
                </section>

                <section class="privacy-section" id="use-of-data">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9L16 20.5h-2.8l-.4-1.8a8 8 0 0 1-1.7 0l-.4 1.8H8l-.3-1.7a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1-.2-1.8l-1.5-1v-2.8l1.7-.4a8 8 0 0 1 .8-1.5l-.7-1.7 2.4-1.4 1.1 1.4a8 8 0 0 1 1.8-.2l1-1.5h2.8l.4 1.7a8 8 0 0 1 1.5.8l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 .2 1.8l1.5 1v2.8l-1.7.4a8 8 0 0 1-.4 1.4Z"/></svg>Use of Data</h2>
                    <p>Information you provide is used to respond to inquiries, provide information about our products and services, improve the website, and comply with legal obligations.</p>
                    <p>We do not sell your personal data to third parties.</p>
                </section>

                <section class="privacy-section" id="cookies">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>Cookies and Tracking</h2>
                    <p>This website may use cookies to support basic website functions. You can control cookie settings through your browser. The cache notice stores your acknowledgment in your browser's local storage; this is separate from the site's performance cache, which temporarily stores catalog data and static assets to help pages load faster.</p>
                    <p>The performance cache stores website content and assets, not information you submit through contact forms.</p>
                </section>

                <section class="privacy-section" id="third-parties">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>Third-party Services</h2>
                    <p>The Contact page includes an embedded Google Maps map to show our office location. When you view that page, Google may process information according to its own privacy policy and settings.</p>
                </section>

                <section class="privacy-section" id="your-rights">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM16 11l2 2 4-4"/></svg>Your Rights</h2>
                    <p>You may contact us to request:</p>
                    <ul>
                        <li><strong>Access:</strong> access to personal data you have provided to us.</li>
                        <li><strong>Correction:</strong> correction of inaccurate or incomplete personal data.</li>
                        <li><strong>Deletion:</strong> deletion of your personal data, where applicable.</li>
                    </ul>
                    <p>To make a request, please use the contact information below.</p>
                </section>

                <section class="privacy-section" id="contact-us">
                    <h2><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>Contact Us</h2>
                    <p>If you have questions about this Privacy Policy or your personal information, contact PT Sinar Mutiara Cakrabuana:</p>
                    <div class="privacy-contact-card">
                        <p><strong>Email:</strong> <a href="mailto:suminoue@riyadi.co.id">suminoue@riyadi.co.id</a></p>
                        <p><strong>Phone:</strong> <a href="tel:+62216308525">+62 21 - 630 8525</a></p>
                        <p><strong>Address:</strong> Wisma 47, Jl Cideng Barat No. 46D–47, Jakarta Pusat 10150, Indonesia</p>
                        <p><strong>Business Hours:</strong> Monday–Friday, 08:00–17:00 WIB</p>
                    </div>
                </section>
            </article>
        </div>
    </main>

    <footer class="site-footer">
            <div class="footer-inner">
                <div class="footer-brand">
                    <div class="footer-logos">
                        <img class="footer-logo-smc" src="{{ asset('images/smc-logo.png') }}" alt="SMC — PT Sinar Mutiara Cakrabuana">
                        </div>
                    <!-- <p class="footer-text">PT Sinar Mutiara Cakrabuana Automation & Industrial Equipment</p> -->
                    <p class="footer-text">Wisma 47, Jl Cideng Barat No.46D - 47<br>Kel. Cideng, Kec. Gambir<br>Jakarta Pusat 10150 - Indonesia</p>
                    <div class="footer-socials" aria-label="Social media">
                        <p class="footer-socials-title">Follow us</p>
                        <div class="footer-social-links">
                            <a class="footer-social-link" href="https://www.instagram.com/sinarmutiaracakrabuana/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (opens in a new tab)">
                                <svg fill="#3d99f0" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 169.063 169.063" xml:space="preserve" stroke="#3d99f0" color="rgb(61, 153, 240)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><g> <path d="M122.406,0H46.654C20.929,0,0,20.93,0,46.655v75.752c0,25.726,20.929,46.655,46.654,46.655h75.752 c25.727,0,46.656-20.93,46.656-46.655V46.655C169.063,20.93,148.133,0,122.406,0z M154.063,122.407 c0,17.455-14.201,31.655-31.656,31.655H46.654C29.2,154.063,15,139.862,15,122.407V46.655C15,29.201,29.2,15,46.654,15h75.752 c17.455,0,31.656,14.201,31.656,31.655V122.407z"></path> <path d="M84.531,40.97c-24.021,0-43.563,19.542-43.563,43.563c0,24.02,19.542,43.561,43.563,43.561s43.563-19.541,43.563-43.561 C128.094,60.512,108.552,40.97,84.531,40.97z M84.531,113.093c-15.749,0-28.563-12.812-28.563-28.561 c0-15.75,12.813-28.563,28.563-28.563s28.563,12.813,28.563,28.563C113.094,100.281,100.28,113.093,84.531,113.093z"></path> <path d="M129.921,28.251c-2.89,0-5.729,1.17-7.77,3.22c-2.051,2.04-3.23,4.88-3.23,7.78c0,2.891,1.18,5.73,3.23,7.78 c2.04,2.04,4.88,3.22,7.77,3.22c2.9,0,5.73-1.18,7.78-3.22c2.05-2.05,3.22-4.89,3.22-7.78c0-2.9-1.17-5.74-3.22-7.78 C135.661,29.421,132.821,28.251,129.921,28.251z"></path> </g> </g></svg>
                            </a>
                            <a class="youtube-icon footer-social-link" href="https://www.youtube.com/@sinarmutiaracakrabuana" target="_blank" rel="noopener noreferrer" aria-label="YouTube (opens in a new tab)">
                                <svg fill="#3d99f0" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" stroke="#3d99f0" color="rgb(61, 153, 240)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M24.325 8.309s-2.655-.334-8.357-.334c-5.517 0-8.294.334-8.294.334A2.675 2.675 0 0 0 5 10.984v10.034a2.675 2.675 0 0 0 2.674 2.676s2.582.332 8.294.332c5.709 0 8.357-.332 8.357-.332A2.673 2.673 0 0 0 27 21.018V10.982a2.673 2.673 0 0 0-2.675-2.673zM13.061 19.975V12.03L20.195 16l-7.134 3.975z"></path></g></svg>
                            </a>
                            <a class="footer-social-link" href="https://www.linkedin.com/company/sinar-mutiara-cakrabuana/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (opens in a new tab)">
                                <svg fill="#3d99f0" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 93.06 93.06" xml:space="preserve" stroke="#3d99f0" color="rgb(61, 153, 240)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><g> <g> <path d="M11.185,0.08C5.004,0.08,0.001,5.092,0,11.259c0,6.173,5.003,11.184,11.186,11.184c6.166,0,11.176-5.011,11.176-11.184 C22.362,5.091,17.351,0.08,11.185,0.08z"></path> <rect x="1.538" y="30.926" width="19.287" height="62.054"></rect> <path d="M69.925,29.383c-9.382,0-15.673,5.144-18.248,10.022h-0.258v-8.479H32.921H32.92v62.053h19.27V62.281 c0-8.093,1.541-15.932,11.575-15.932c9.89,0,10.022,9.256,10.022,16.451v30.178H93.06V58.942 C93.06,42.235,89.455,29.383,69.925,29.383z"></path> </g> </g> </g></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="footer-product">
                    <p class="footer-heading">Product</p>
                    <ul class="footer-list">
                        <li><a href="{{ route('products.index', ['category' => 'flow-controls']) }}#families">Flow Controls</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'linear-servo-valves']) }}#families">Linear Servo Valves</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'hydraulic-cylinders']) }}#families">Hydraulic Cylinders</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'modules']) }}#families">Modules</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'pressure-control-valves']) }}#families">Pressure Control Valves</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'pumps']) }}#families">Pumps</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'solenoid-valves']) }}#families">Solenoid Valves</a></li>
                    </ul>
                </div>
                <div class="footer-company">
                    <p class="footer-heading">Company</p>
                    <ul class="footer-list">
                        <li><a href="https://group.riyadi.co.id" target="_blank" rel="noopener noreferrer">About Riyadi Group</a></li>
                        <li><a href="https://www.yuken.co.jp/en/corp/info#overview" target="_blank" rel="noopener noreferrer">About Yuken</a></li>
                        <li><a href="{{ route('products.index') }}">Product Catalog</a></li>
                        <li><a href="{{ url('contact') }}">Contact us</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <p class="footer-heading">Get in touch</p>
                    <div class="footer-contact-item">
                        <span class="footer-contact-label">Email</span>
                        <span class="footer-contact-value">suminoue@riyadi.co.id</span>
                    </div>
                    <div class="footer-contact-item">
                        <span class="footer-contact-label">Hours</span>
                        <span class="footer-contact-value">Monday-Friday<br> 08.00 AM - 04.00 PM</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-bottom-inner">
                    <p class="footer-copy">© 2026 Sinar Mutiara Cakrabuana. Yuken Distributor in Indonesia.</p>
                    <div class="footer-meta">
                        <a href="{{ url('/privacy') }}">Privacy policy</a>
                        <a href="{{ url('/privacy') }}">Terms &amp; conditions</a>
                    </div>
                </div>
            </div>
        </footer>
    @include('partials.scripts')
    <script>
        (() => {
            const links = [...document.querySelectorAll('.privacy-toc a')];
            const sections = links.map(link => document.querySelector(link.getAttribute('href'))).filter(Boolean);
            const setActive = id => links.forEach(link => {
                if (link.hash === `#${id}`) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(entries => {
                    const visible = entries.filter(entry => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
                    if (visible) setActive(visible.target.id);
                }, { rootMargin: '-18% 0px -68% 0px', threshold: [0, .1, .3, .6] });
                sections.forEach(section => observer.observe(section));
            }
            links.forEach(link => link.addEventListener('click', () => setActive(link.hash.slice(1))));
        })();
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>{{ $product->name }} | Yuken</title>
    @include('partials.styles-product')
    @include('partials.footer-styles')
    <style>
        .cjt-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .cjt-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .cjt-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .cjt-title { margin: 0; font-size: clamp(40px,5.7vw,64px); line-height: 1.03; letter-spacing: -.05em; font-weight: 400;}
        .cjt-intro { max-width: 600px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .cjt-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .cjt-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .cjt-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .cjt-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .cjt-main { padding: 62px 0 92px; background: #f4f6f8; }
        .cjt-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .cjt-back { margin: 0 0 30px; }
        .cjt-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .cjt-heading { margin-bottom: 23px; }
        .cjt-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .cjt-heading p { max-width: 760px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .cjt-grid { display: grid; grid-template-columns: minmax(0,1.3fr) minmax(250px,.7fr); gap: 18px; align-items: start; }
        .cjt-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .cjt-panel h3 { margin: 0 0 18px; color: #1c3762; font-size: 17px; }
        .cjt-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .cjt-table th, .cjt-table td { padding: 11px 9px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .cjt-table th { width: 58%; color: #596b82; font-weight: 600; }
        .cjt-table td { color: #263b57; }
        .cjt-config { overflow-wrap: anywhere; font-weight: 700; }
        .cjt-bore-list { display: flex; flex-wrap: wrap; gap: 7px; }
        .cjt-bore-list span { padding: 5px 8px; border: 1px solid #dce4ed; border-radius: 3px; color: #30445e; font-size: 12px; }
        .cjt-mount-list { color: #263b57; line-height: 1.8; }
        .cjt-notes { display: grid; gap: 10px; margin-top: 18px; padding: 17px 19px; border-left: 3px solid #d69b2d; background: #fff8ea; }
        .cjt-notes.single-note { display: block; }
        .cjt-notes p { margin: 0; color: #705b35; font-size: 12px; line-height: 1.65; }
        @media (max-width: 760px) {
            .cjt-hero { padding: 42px 18px; }
            .cjt-hero-inner { grid-template-columns: 1fr; gap: 28px; }
            .cjt-visual, .cjt-visual img { min-height: 210px; height: 210px; }
            .cjt-main { padding: 42px 0 66px; }
            .cjt-content { width: calc(100% - 32px); }
            .cjt-grid { grid-template-columns: 1fr; }
            .cjt-panel { padding: 17px; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($cjtVariant = $product->variants->first())
    @php($cjtSpecs = $cjtVariant?->specs ?? [])
    <header class="cjt-hero">
        <div class="cjt-hero-inner">
            <div>
                <p class="cjt-kicker">Yuken hydraulic cylinders</p>
                <h1 class="cjt-title">{{ $product->name }}</h1>
                <p class="cjt-intro">{{ $product->description }}</p>
                <ul class="cjt-highlights">
                    <li>3.5 MPa nominal pressure</li>
                    <li>8 bore sizes</li>
                    <li>8–300 mm/s operating speed</li>
                </ul>
            </div>
                <div class="cjt-visual"><img src="{{ $product->image_url }}" alt="Yuken CJT 3.5 MPa series hydraulic cylinder"></div>
        </div>
    </header>
    @include('products.partials.breadcrumb')
    <main class="product-content">
        <section class="cjt-main">
            <div class="cjt-content">
                <p class="cjt-back"><a href="{{ route('products.index', ['category' => 'hydraulic-cylinders']) }}">← Back to hydraulic cylinders</a></p>
                <div class="cjt-heading">
                    <p class="product-section-kicker">CJT-35 product data</p>
                    <h2>Specifications</h2>
                    <p>Model configuration, pressure limits, speed range, and maximum stroke values from the CJT-35 sheet.</p>
                </div>
                <div class="cjt-grid">
                    <section class="cjt-panel" aria-labelledby="cjt-operating-title">
                        <h3 id="cjt-operating-title">Operating specifications</h3>
                        <table class="cjt-table"><tbody>
                            <tr><th scope="row">Model number pattern</th><td class="cjt-config">{{ $cjtVariant->model_code }}</td></tr>
                            <tr><th scope="row">Cylinder bore sizes</th><td><div class="cjt-bore-list">@foreach ($cjtSpecs['Cylinder bore sizes (mm)'] ?? [] as $bore)<span>{{ $bore }} mm</span>@endforeach</div></td></tr>
                            <tr><th scope="row">Mounting types</th><td class="cjt-mount-list">{{ implode(', ', $cjtSpecs['Mounting types'] ?? []) }}</td></tr>
                            <tr><th scope="row">Nominal pressure</th><td>{{ $cjtSpecs['Nominal pressure (MPa)'] ?? '—' }} MPa</td></tr>
                            <tr><th scope="row">Maximum allowable pressure</th><td>{{ $cjtSpecs['Maximum allowable pressure (MPa)'] ?? '—' }} MPa</td></tr>
                            <tr><th scope="row">Proof test pressure</th><td>{{ number_format((float) ($cjtSpecs['Proof test pressure (MPa)'] ?? 0), 1) }} MPa</td></tr>
                            <tr><th scope="row">Minimum working pressure</th><td>{{ number_format((float) ($cjtSpecs['Minimum working pressure (MPa)'] ?? 0), 1) }} MPa</td></tr>
                            <tr><th scope="row">Operating speed range</th><td>{{ $cjtSpecs['Minimum operating speed (mm/s)'] ?? '—' }}–{{ $cjtSpecs['Maximum operating speed (mm/s)'] ?? '—' }} mm/s</td></tr>
                            <tr><th scope="row">Ambient temperature range</th><td>{{ $cjtSpecs['Ambient temperature range'] ?? '—' }}</td></tr>
                            <tr><th scope="row">Thread tolerance</th><td>{{ $cjtSpecs['Thread tolerance'] ?? '—' }}</td></tr>
                            <tr><th scope="row">Applicable standard</th><td>{{ $cjtSpecs['Applicable standard'] ?? '—' }}</td></tr>
                        </tbody></table>
                    </section>
                    <section class="cjt-panel" aria-labelledby="cjt-stroke-title">
                        <h3 id="cjt-stroke-title">Maximum stroke by bore</h3>
                        <table class="cjt-table"><thead><tr><th scope="col">Cylinder bore</th><th scope="col">Maximum stroke</th></tr></thead><tbody>
                            @foreach ($cjtSpecs['Maximum stroke by bore (mm)'] ?? [] as $bore => $stroke)
                                <tr><th scope="row">{{ $bore }} mm</th><td>{{ $stroke }} mm</td></tr>
                            @endforeach
                        </tbody></table>
                        <p class="cjt-notes single-note"><span>Stroke tolerance: {{ $cjtSpecs['Stroke tolerance'] ?? 'Refer to manufacturer documentation.' }}</span></p>
                    </section>
                </div>
                <div class="cjt-notes" aria-label="Operating notes">
                    <p>Consult Yuken before operating above rated pressure because operating conditions are restricted.</p>
                    <p>The workbook lists this specification for the CJT 3.5 MPa series. Confirm suitability for the intended fluid and operating conditions with the manufacturer.</p>
                </div>
            </div>
        </section>
@include('products.partials.applications')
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
</body>
</html>

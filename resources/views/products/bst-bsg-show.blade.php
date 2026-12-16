<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>{{ $product->name }} | Yuken</title>
    @include('partials.styles-product')
    <style>
        .bst-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .bst-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .bst-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .bst-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; }
        .bst-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .bst-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .bst-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .bst-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .bst-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .bst-main { padding: 62px 0 92px; background: #f4f6f8; }
        .bst-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .bst-back { margin: 0 0 30px; }
        .bst-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .bst-heading { margin-bottom: 23px; }
        .bst-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .bst-heading p { max-width: 760px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        #bst-spec-panel { display: block !important; visibility: visible !important; min-height: 300px; padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff !important; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        #bst-spec-table-wrap { display: block !important; width: 100%; overflow-x: auto !important; visibility: visible !important; }
        #bst-spec-table { display: table !important; visibility: visible !important; width: 100%; min-width: 1040px; border-collapse: collapse; color: #52627a !important; font-size: 13px; opacity: 1 !important; }
        #bst-spec-table thead { display: table-header-group !important; visibility: visible !important; }
        #bst-spec-table tbody { display: table-row-group !important; visibility: visible !important; }
        #bst-spec-table tr { display: table-row !important; visibility: visible !important; }
        #bst-spec-table th, #bst-spec-table td { display: table-cell !important; visibility: visible !important; padding: 13px 11px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; opacity: 1 !important; }
        #bst-spec-table thead th { color: #53647c !important; background: #f6f8fb !important; font-size: 11px; font-weight: 700; letter-spacing: .035em; }
        #bst-spec-table tbody th { color: #1c3762 !important; font-weight: 700; white-space: nowrap; }
        #bst-spec-table tbody td { color: #52627a !important; }
        .bst-footnote { margin: 16px 0 0; color: #687486; font-size: 12px; line-height: 1.7; }
        @media (max-width:760px) { .bst-hero { padding: 42px 18px; } .bst-hero-inner { grid-template-columns: 1fr; gap: 28px; } .bst-visual,.bst-visual img { min-height: 210px; height: 210px; } .bst-main { padding: 42px 0 66px; } .bst-content { width: calc(100% - 32px); } #bst-spec-panel { padding: 15px; } }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($bstVariants = $product->variants->sortBy('model_code', SORT_NATURAL | SORT_FLAG_CASE)->values())
    <main class="product-content">
        <header class="bst-hero">
            <div class="bst-hero-inner">
                <div>
                    <p class="bst-kicker">Yuken pressure control valves</p>
                    <h1 class="bst-title">{{ $product->name }}</h1>
                    <p class="bst-intro">{{ $product->description }}</p>
                    <ul class="bst-highlights">
                        <li>{{ $bstVariants->count() }} model configurations</li>
                        <li>Up to 400 L/min max. flow</li>
                        <li>BST threaded / BSG sub-plate mounting</li>
                    </ul>
                </div>
                <div class="bst-visual"><img src="{{ $product->image_url }}" alt="Yuken BST and BSG pressure control valves"></div>
            </div>
        </header>
        @include('products.partials.breadcrumb')
        <section class="bst-main">
            <div class="bst-content">
                <p class="bst-back"><a href="{{ route('products.index', ['category' => 'pressure-control-valves']) }}">← Back to Pressure Control Valves</a></p>
                <div class="bst-heading">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2>BST / BSG series specifications</h2>
                    <p>BST models use threaded connections and BSG models use sub-plate mounting. Compare ratings and mass options by frame size.</p>
                </div>
                <section id="bst-spec-panel" aria-label="BST and BSG model specifications">
                    <div class="bst-table-wrap" id="bst-spec-table-wrap">
                        <table class="bst-table" id="bst-spec-table" data-specification-table="bst-bsg">
                            <thead>
                                <tr><th scope="col">Model number</th><th scope="col">Connection</th><th scope="col">Max. operating pressure<br>(MPa)</th><th scope="col">Pressure adjustment range<br>(MPa)</th><th scope="col">Max. flow<br>(L/min)</th><th scope="col">Mass, double solenoid<br>(kg)</th><th scope="col">Mass, single solenoid<br>(kg)</th><th scope="col">Mass, with vent restrictor<br>(kg)</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($bstVariants as $variant)
                                    @php($spec = $variant->specs ?? [])
                                    <tr>
                                        <th scope="row">{{ $variant->model_code }}</th>
                                        <td>{{ $spec['Connection type'] ?? '—' }}</td>
                                        <td>{{ $spec['Max. operating pressure (MPa)'] ?? '—' }}</td>
                                        <td>{{ $spec['Pressure adjustment range (MPa)'] ?? '—' }}</td>
                                        <td>{{ $spec['Max. flow (L/min)'] ?? '—' }}</td>
                                        <td>{{ $spec['Approx. mass, double solenoid (kg)'] ?? '—' }}</td>
                                        <td>{{ $spec['Approx. mass, single solenoid (kg)'] ?? '—' }}</td>
                                        <td>{{ $spec['Approx. mass, with vent restrictor (kg)'] ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="bst-footnote">★ For relief valves, standard pilot operated relief valves are used. See workbook pages C-9 and C-10 for minimum adjustment pressures and other characteristics. The workbook notes that large-flow flange connection types require contacting Yuken.</p>
                </section>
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
                    </div>
                    <div class="footer-product">
                        <p class="footer-heading">Product</p>
                        <ul class="footer-list">
                            <li><a href="#products">Flow Control</a></li>
                            <li><a href="#products">Linear Servo Valves</a></li>
                            <li><a href="#products">Modules</a></li>
                            <li><a href="#products">Pressure</a></li>
                            <li><a href="#products">Control Valves</a></li>
                        </ul>
                    </div>
                    <div class="footer-company">
                        <p class="footer-heading">Company</p>
                        <ul class="footer-list">
                            <li><a href="#">About Riyadi Group</a></li>
                            <li><a href="#">About Yuken</a></li>
                            <li><a href="#">Product Catalog</a></li>
                            <li><a href="#contact">Contact us</a></li>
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
                            <span class="footer-contact-value">Monday-Friday 08.00 AM - 05.00 PM</span>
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>{{ $product->name }} | Yuken</title>
    @include('partials.styles-product')
    <style>
        .mr10-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .mr10-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .mr10-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .mr10-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; }
        .mr10-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .mr10-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .mr10-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .mr10-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .mr10-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .mr10-main { padding: 62px 0 92px; background: #f4f6f8; }
        .mr10-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .mr10-back { margin: 0 0 30px; }
        .mr10-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .mr10-heading { margin-bottom: 23px; }
        .mr10-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .mr10-heading p { max-width: 720px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .mr10-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .mr10-table-wrap { overflow-x: auto; }
        .mr10-table { width: 100%; min-width: 620px; border-collapse: collapse; font-size: 13px; }
        .mr10-table th, .mr10-table td { padding: 14px 12px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .mr10-table thead th { color: #53647c; background: #f6f8fb; font-size: 11px; font-weight: 700; letter-spacing: .04em; }
        .mr10-table tbody th { color: #1c3762; font-weight: 700; white-space: nowrap; }
        .mr10-table tbody td { color: #52627a; }
        .mr10-footnote { margin: 16px 0 0; color: #687486; font-size: 12px; line-height: 1.7; }
        @media (max-width:760px) { .mr10-hero { padding: 42px 18px; } .mr10-hero-inner { grid-template-columns: 1fr; gap: 28px; } .mr10-visual,.mr10-visual img { min-height: 210px; height: 210px; } .mr10-main { padding: 42px 0 66px; } .mr10-content { width: calc(100% - 32px); } .mr10-panel { padding: 15px; } }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($mr10Variants = $product->variants->sortBy('model_code', SORT_NATURAL | SORT_FLAG_CASE)->values())
    <main class="product-content">
        <header class="mr10-hero">
            <div class="mr10-hero-inner">
                <div>
                    <p class="mr10-kicker">Yuken hydraulic modules</p>
                    <h1 class="mr10-title">{{ $product->name }}</h1>
                    <p class="mr10-intro">{{ $product->description }}</p>
                    <ul class="mr10-highlights">
                        <li>{{ $mr10Variants->count() }} model codes</li>
                        <li>Up to 800 L/min max. flow</li>
                        <li>Module category</li>
                    </ul>
                </div>
                <div class="mr10-visual"><img src="{{ $product->image_url }}" alt="Yuken MR-10 hydraulic module"></div>
            </div>
        </header>
        @include('products.partials.breadcrumb')
        <section class="mr10-main">
            <div class="mr10-content">
                <p class="mr10-back"><a href="{{ route('products.index', ['category' => 'modules']) }}">← Back to Modules</a></p>
                <div class="mr10-heading">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2>MR-10 model specifications</h2>
                    <p>Maximum operating pressure and maximum flow are shown as listed in the MR-10 worksheet.</p>
                </div>
                <div class="mr10-panel">
                    <div class="mr10-table-wrap">
                        <table class="mr10-table">
                            <thead><tr><th scope="col">Model number</th><th scope="col">Max. operating pressure<br>(MPa)</th><th scope="col">Max. flow<br>(L/min)</th></tr></thead>
                            <tbody>
                                @foreach ($mr10Variants as $variant)
                                    @php($spec = $variant->specs ?? [])
                                    <tr>
                                        <th scope="row">{{ $variant->model_code }}</th>
                                        <td>{{ $spec['Max. operating pressure (MPa)'] ?? '—' }}</td>
                                        <td>{{ $spec['Max. flow (L/min)'] ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mr10-footnote">For pressure adjustment ranges A and B, maximum flow is limited by the pressure setting on the secondary side. The workbook leaves some pressure and flow values blank; those are marked “Not specified in workbook.”</p>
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

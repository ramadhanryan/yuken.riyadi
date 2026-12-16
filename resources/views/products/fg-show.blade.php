<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>{{ $product->name }} | Yuken</title>
    @include('partials.styles-product')
    <style>
        .fg-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .fg-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .fg-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .fg-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; }
        .fg-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .fg-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .fg-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .fg-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .fg-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .fg-main { padding: 62px 0 92px; background: #f4f6f8; }
        .fg-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .fg-back { margin: 0 0 30px; }
        .fg-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .fg-heading { margin-bottom: 23px; }
        .fg-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .fg-heading p { max-width: 700px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .fg-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .fg-table-wrap { overflow-x: auto; }
        .fg-table { width: 100%; min-width: 760px; border-collapse: collapse; font-size: 13px; }
        .fg-table th, .fg-table td { padding: 13px 12px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .fg-table thead th { color: #53647c; background: #f6f8fb; font-size: 11px; font-weight: 700; letter-spacing: .04em; }
        .fg-table tbody th { color: #1c3762; font-weight: 700; white-space: nowrap; }
        .fg-table tbody td { color: #52627a; }
        .fg-footnote { margin: 16px 0 0; color: #687486; font-size: 12px; line-height: 1.65; }
        @media (max-width: 760px) { .fg-hero { padding: 42px 18px; } .fg-hero-inner { grid-template-columns: 1fr; gap: 28px; } .fg-visual, .fg-visual img { min-height: 210px; height: 210px; } .fg-main { padding: 42px 0 66px; } .fg-content { width: calc(100% - 32px); } .fg-panel { padding: 15px; } }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($fgVariants = $product->variants->sortBy('model_code', SORT_NATURAL | SORT_FLAG_CASE)->values())
    <header class="fg-hero">
        <div class="fg-hero-inner">
            <div>
                <p class="fg-kicker">Yuken flow control valves</p>
                <h1 class="fg-title">{{ $product->name }}</h1>
                <p class="fg-intro">{{ $product->description }}</p>
                <ul class="fg-highlights">
                    <li>{{ $fgVariants->count() }} model sizes</li>
                    <li>4–500 L/min maximum metered flow</li>
                    <li>FG / FCG solenoid valve series</li>
                </ul>
            </div>
                <div class="fg-visual"><img src="{{ $product->image_url }}" alt="Yuken FG Series flow control valves"></div>
        </div>
    </header>
    @include('products.partials.breadcrumb')
    <main class="product-content">
        <section class="fg-main">
            <div class="fg-content">
                <p class="fg-back"><a href="{{ route('products.index', ['category' => 'flow-controls']) }}">← Back to Flow Controls</a></p>
                <div class="fg-heading">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2>FG / FCG series specifications</h2>
                    <p>Compare metered flow capacity, maximum operating pressure, and approximate mass by frame size. Model option codes are shown as listed in the workbook.</p>
                </div>
                <div class="fg-panel">
                    <div class="fg-table-wrap">
                        <table class="fg-table">
                            <thead><tr><th scope="col">Model</th><th scope="col">Max. metered flow<br>(L/min)</th><th scope="col">Min. metered flow<br>(L/min)</th><th scope="col">Max. operating pressure<br>(MPa)</th><th scope="col">Approx. mass<br>(kg)</th></tr></thead>
                            <tbody>
                            @foreach ($fgVariants as $variant)
                                @php($spec = $variant->specs ?? [])
                                <tr>
                                    <th scope="row">{{ $variant->model_code }}</th>
                                    <td>{{ $spec['Max. metered flow capacity (L/min)'] ?? '—' }}</td>
                                    <td>{{ $spec['Min. metered flow capacity (L/min)'] ?? '—' }}</td>
                                    <td>{{ $spec['Max. operating pressure (MPa)'] ?? '—' }}</td>
                                    <td>{{ $spec['Approx. mass (kg)'] ?? '—' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="fg-footnote">★ Values in parentheses are for pressures above 7 MPa, as noted in the source workbook. The workbook does not specify maximum operating pressure for the 03, 06, and 10 frame sizes.</p>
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
</body>
</html>

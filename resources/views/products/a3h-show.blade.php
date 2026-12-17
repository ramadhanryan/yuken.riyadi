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
        .a3h-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .a3h-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .a3h-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .a3h-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; font-weight: 400;}
        .a3h-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .a3h-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .a3h-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .a3h-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .a3h-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .a3h-main { padding: 62px 0 92px; background: #f4f6f8; }
        .a3h-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .a3h-back { margin: 0 0 30px; }
        .a3h-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .a3h-heading { margin-bottom: 23px; }
        .a3h-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .a3h-heading p { max-width: 760px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .a3h-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .a3h-table-wrap { overflow-x: auto; }
        .a3h-table { width: 100%; min-width: 900px; border-collapse: collapse; font-size: 13px; }
        .a3h-table th, .a3h-table td { padding: 13px 11px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .a3h-table thead th { color: #53647c; background: #f6f8fb; font-size: 11px; font-weight: 700; letter-spacing: .025em; }
        .a3h-table tbody th { color: #1c3762; font-weight: 700; white-space: nowrap; }
        .a3h-table tbody td { color: #52627a; white-space: nowrap; }
        .a3h-notes { display: grid; gap: 10px; margin-top: 18px; padding: 17px 19px; border-left: 3px solid #d69b2d; background: #fff8ea; }
        .a3h-notes p { margin: 0; color: #705b35; font-size: 12px; line-height: 1.65; }
        @media (max-width: 760px) {
            .a3h-hero { padding: 42px 18px; }
            .a3h-hero-inner { grid-template-columns: 1fr; gap: 28px; }
            .a3h-visual, .a3h-visual img { min-height: 210px; height: 210px; }
            .a3h-main { padding: 42px 0 66px; }
            .a3h-content { width: calc(100% - 32px); }
            .a3h-panel { padding: 15px; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($a3hVariants = $product->variants->sortBy('model_code', SORT_NATURAL | SORT_FLAG_CASE)->values())
    <header class="a3h-hero">
        <div class="a3h-hero-inner">
            <div>
                <p class="a3h-kicker">Yuken pump series</p>
                <h1 class="a3h-title">{{ $product->name }}</h1>
                <p class="a3h-intro">{{ $product->description }}</p>
                <ul class="a3h-highlights">
                    <li>{{ $a3hVariants->count() }} model sizes</li>
                    <li>16.3–180.7 cm³/rev displacement</li>
                    <li>28 MPa rated pressure</li>
                </ul>
            </div>
                <div class="a3h-visual"><img src="{{ $product->image_url }}" alt="Yuken A3H pump"></div>
        </div>
    </header>
    @include('products.partials.breadcrumb')
    <main class="product-content">
        <section class="a3h-main">
            <div class="a3h-content">
                <p class="a3h-back"><a href="{{ route('products.index', ['category' => 'pumps']) }}">← Back to pump products</a></p>
                <div class="a3h-heading">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2>A3H series specifications</h2>
                    <p>Compare displacement, pressure, shaft speed, and mounting mass for the seven model sizes listed in the workbook.</p>
                </div>
                <div class="a3h-panel">
                    <div class="a3h-table-wrap">
                        <table class="a3h-table">
                            <thead>
                                <tr><th scope="col">Model number</th><th scope="col">Geometric displacement<br>(cm³/rev)</th><th scope="col">Minimum adjusted flow<br>(cm³/rev)</th><th scope="col">Rated pressure<br>(MPa)</th><th scope="col">Intermittent pressure<br>(MPa)</th><th scope="col">Max shaft speed<br>(r/min)</th><th scope="col">Min shaft speed<br>(r/min)</th><th scope="col">Flange mount mass<br>(kg)</th><th scope="col">Foot mount mass<br>(kg)</th></tr>
                            </thead>
                            <tbody>
                            @foreach ($a3hVariants as $variant)
                                @php($spec = $variant->specs ?? [])
                                <tr>
                                    <th scope="row">{{ $variant->model_code }}</th>
                                    <td>{{ $spec['Geometric displacement (cm³/rev)'] ?? '—' }}</td>
                                    <td>{{ number_format((float) ($spec['Minimum adjusted flow (cm³/rev)'] ?? 0), 1) }}</td>
                                    <td>{{ $spec['Rated operating pressure (MPa)'] ?? '—' }}</td>
                                    <td>{{ $spec['Intermittent operating pressure (MPa)'] ?? '—' }}</td>
                                    <td>{{ $spec['Maximum shaft speed (r/min)'] ?? '—' }}</td>
                                    <td>{{ $spec['Minimum shaft speed (r/min)'] ?? '—' }}</td>
                                    <td>{{ number_format((float) ($spec['Approx. mass, flange mounting (kg)'] ?? 0), 1) }}</td>
                                    <td>{{ number_format((float) ($spec['Approx. mass, foot mounting (kg)'] ?? 0), 1) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="a3h-notes" aria-label="Operating notes">
                        <p>The maximum shaft speeds shown are specified at a suction pressure of 0 kPa.</p>
                        <p>Specifications shown are for petroleum-based oils. Pumps for special fluids are available, but operating pressure, maximum speed, temperature, and viscosity ranges may vary by fluid.</p>
                        <p>Consult Yuken when operating above rated pressure because operating conditions are restricted. The ＊ symbol is shown as in the workbook model numbers.</p>
                    </div>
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

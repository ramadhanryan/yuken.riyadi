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
        .dsg-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .dsg-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .dsg-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .dsg-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; font-weight: 400;}
        .dsg-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .dsg-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .dsg-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .dsg-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .dsg-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .dsg-main { padding: 62px 0 92px; background: #f4f6f8; }
        .dsg-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .dsg-back { margin: 0 0 30px; }
        .dsg-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .dsg-heading { margin-bottom: 23px; }
        .dsg-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .dsg-heading p:last-child { max-width: 760px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .dsg-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .dsg-table-wrap { overflow-x: auto; }
        .dsg-table { width: 100%; min-width: 980px; border-collapse: collapse; font-size: 13px; }
        .dsg-table th, .dsg-table td { padding: 13px 11px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .dsg-table thead th { color: #53647c; background: #f6f8fb; font-size: 11px; font-weight: 700; }
        .dsg-table tbody th { color: #1c3762; font-weight: 700; white-space: nowrap; }
        .dsg-table tbody td { color: #52627a; }
        .dsg-type { min-width: 150px; font-weight: 650; }
        .dsg-model { white-space: nowrap; }
        .dsg-features { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 14px; margin-top: 22px; }
        .dsg-feature { padding: 19px; border: 1px solid #e7ebf0; border-radius: 5px; background: #fff; }
        .dsg-feature h3 { margin: 0 0 8px; color: #1c3762; font-size: 14px; }
        .dsg-feature p { margin: 0; color: #637287; font-size: 13px; line-height: 1.65; }
        .dsg-notes { display: grid; gap: 10px; margin-top: 18px; padding: 17px 19px; border-left: 3px solid #d69b2d; background: #fff8ea; }
        .dsg-notes p { margin: 0; color: #705b35; font-size: 12px; line-height: 1.65; }
        @media (max-width: 760px) {
            .dsg-hero { padding: 42px 18px; }
            .dsg-hero-inner { grid-template-columns: 1fr; gap: 28px; }
            .dsg-visual, .dsg-visual img { min-height: 210px; height: 210px; }
            .dsg-main { padding: 42px 0 66px; }
            .dsg-content { width: calc(100% - 32px); }
            .dsg-panel { padding: 15px; }
            .dsg-features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')
    <main class="product-content">
        <header class="dsg-hero">
            <div class="dsg-hero-inner">
                <div>
                    <p class="dsg-kicker">Yuken solenoid valve</p>
                    <h1 class="dsg-title">{{ $product->name }}</h1>
                    <p class="dsg-intro">{{ $product->description }}</p>
                    <ul class="dsg-highlights" aria-label="Key specifications">
                        <li>Up to 35 MPa operating pressure</li>
                        <li>Up to 100 L/min maximum flow</li>
                        <li>Standard, shockless &amp; 14 W types</li>
                    </ul>
                </div>
                <div class="dsg-visual">
                    <img src="{{ $product->image_url }}" alt="Yuken DSG-01 solenoid valve" fetchpriority="high">
                </div>
            </div>
        </header>
        @include('products.partials.breadcrumb')
        <section class="dsg-main" aria-labelledby="dsg-spec-title">
            <div class="dsg-content">
                <p class="dsg-back"><a href="{{ route('products.index', ['category' => 'solenoid-valves']) }}">&#8592; Back to solenoid valves</a></p>
                <div class="dsg-heading">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2 id="dsg-spec-title">DSG-01 specifications</h2>
                    <p>Compare the standard, shockless, and 14 W low-wattage configurations. Maximum values depend on valve type, spool, and operating conditions.</p>
                </div>

                @php
                    $dsgModelOrder = [
                        'dsg-01-standard-3c' => 0,
                        'dsg-01-standard-2d2' => 1,
                        'dsg-01-standard-2b' => 2,
                        'dsg-01-shockless-3c' => 3,
                        'dsg-01-shockless-2b2' => 4,
                        'dsg-01-low-wattage-3c' => 5,
                        'dsg-01-low-wattage-2d2' => 6,
                        'dsg-01-low-wattage-2n' => 7,
                        'dsg-01-low-wattage-2b' => 8,
                    ];
                    $dsgVariants = $product->variants->sortBy(fn ($variant) => $dsgModelOrder[$variant->slug] ?? 99)->values();
                @endphp
                <div class="dsg-panel">
                    <div class="dsg-table-wrap">
                        <table class="dsg-table">
                            <thead>
                                <tr>
                                    <th scope="col">Valve type</th>
                                    <th scope="col">Model number</th>
                                    <th scope="col">Max. flow<br>(L/min)</th>
                                    <th scope="col">Max. operating pressure<br>(MPa)</th>
                                    <th scope="col">Max. T-line back pressure<br>(MPa)</th>
                                    <th scope="col">Max. changeover frequency<br>(min<sup>&minus;1</sup>)</th>
                                    <th scope="col">Mass<br>(kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dsgVariants as $variant)
                                    @php($spec = $variant->specs ?? [])
                                    <tr>
                                        <td class="dsg-type">{{ $spec['Valve type'] ?? 'DSG-01' }}</td>
                                        <th class="dsg-model" scope="row">{{ $variant->model_code }}</th>
                                        <td>{{ $spec['Maximum flow (L/min)'] ?? '—' }}</td>
                                        <td>{{ $spec['Maximum operating pressure (MPa)'] ?? '—' }}</td>
                                        <td>{{ $spec['Maximum T-line back pressure (MPa)'] ?? '—' }}</td>
                                        <td>{{ $spec['Maximum changeover frequency (min−1)'] ?? '—' }}</td>
                                        <td>{{ $spec['Approx. mass (kg)'] ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="dsg-notes" aria-label="Specification notes">
                        <p>The maximum flow is the limited flow that does not cause abnormal valve changeover. It varies with spool type and operating conditions.</p>
                        <p>The 300 min<sup>&minus;1</sup> changeover frequency applies to R-type solenoids only; 120 min<sup>&minus;1</sup> is shown for the other listed configurations.</p>
                        <p>The low-wattage type is rated at 14 W. Contact us for details on this type and for selection support.</p>
                    </div>
                </div>

                <div class="dsg-features" aria-label="Product features">
                    <article class="dsg-feature">
                        <h3>Lower pressure drop</h3>
                        <p>Reduced from 1.0 to 0.9 MPa at 60 L/min with the 3C2 spool (P to A), compared with the existing line cited in the specification sheet.</p>
                    </article>
                    <article class="dsg-feature">
                        <h3>Compact and lightweight</h3>
                        <p>The sheet lists an overall length of 205 mm and a mass of 1.85 kg for the DC double-solenoid configuration.</p>
                    </article>
                    <article class="dsg-feature">
                        <h3>Connector options</h3>
                        <p>Terminal box, plug-in, M12 4-pin, center plug-in, and Deutsch connector types are listed. The Deutsch type is rated IP67; other versions are described as IP65-equivalent.</p>
                    </article>
                    <article class="dsg-feature">
                        <h3>Shockless option</h3>
                        <p>The shockless type is designed to help reduce noise and vibration in piping when the spool changes over.</p>
                    </article>
                    <article class="dsg-feature">
                        <h3>Stable operation</h3>
                        <p>The specification sheet attributes stable operation and contaminant tolerance to the solenoids' magnetic and spring forces.</p>
                    </article>
                    <article class="dsg-feature">
                        <h3>CE option</h3>
                        <p>CE-compliant standard products are available for equipment intended for the European market.</p>
                    </article>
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

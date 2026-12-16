<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102b5c">
    <title>PT Sinar Mutiara Cakrabuana | Yuken Indonesia</title>
    @include('partials.styles')
    @include('partials.footer-styles')
</head>
<body>
    @include('partials.navbar')

    <main>
        <section class="hero" id="home" aria-labelledby="hero-title">
            <picture class="hero-picture">
                <source media="(max-width: 767px)" srcset="{{ asset('images/banner-mobile.webp') }}" width="852" height="1846">
                <img class="hero-image" src="{{ asset('images/banner-yuken-new.webp') }}" alt="Japanese precision, we are Yuken" width="1280" height="500" fetchpriority="high">
            </picture>
            <h1 class="visually-hidden" id="hero-title">Japanese precision. We are Yuken.</h1>
            <div class="hero-inner">
                <div class="eyebrow">Official Yuken distributor in Indonesia</div>
                <h1 id="hero-copy-title">JAPANESE PRECISION <span>WE ARE YUKEN</span></h1>
                <p class="intro">PT Sinar Mutiara Cakrabuana supplies Yuken hydraulic pumps, valves, and equipment across Indonesia. Since 2018, we have supported industry with Japanese precision and the experience of Riyadi Group.</p>
                <div class="hero-actions">
                    <a class="button" href="#products">Explore our products <span aria-hidden="true">→</span></a>
                    <!-- <span class="since">Trusted hydraulic solutions since 2018</span> -->
                </div>
            </div>
        </section>
        <section class="products-section" id="products" aria-labelledby="products-title">
            <div class="products-inner">
                <div class="products-heading">
                    <div>
                        <p class="products-kicker">The full collection</p>
                        <h2 class="products-title" id="products-title">Our Product</h2>
                    </div>
                    <p class="products-description">Explore Yuken hydraulic components engineered for precise control, dependable performance, and demanding industrial applications.</p>
                </div>
                <div class="product-grid">
                    @php
                        $products = [
                            ['name' => 'Linear Servo Valves', 'image' => 'yuk-linear-servo-valves.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Hydraulics Cylinders', 'image' => 'yuk-hydraulics-cylinders.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Flow Controls', 'image' => 'yuk-flow-control.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Modules', 'image' => 'yuk-modules.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Pressure Control Valves', 'image' => 'yuk-pressure-control-valve.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Pumps', 'image' => 'yuk-pumps.jpg', 'type' => 'Hydraulic equipment'],
                            ['name' => 'Solenoid Valves', 'image' => 'yuk-solenoid-valves.jpg', 'type' => 'Hydraulic equipment'],

                        ];
                    @endphp
                    @foreach ($products as $product)
                        <a class="product-card" id="product-{{ \Illuminate\Support\Str::slug($product['name']) }}" href="{{ $product['url'] ?? 'https://www.yuken.co.jp/en/' }}" target="{{ isset($product['url']) ? '_self' : '_blank' }}" rel="noopener noreferrer" aria-label="View {{ $product['name'] }}">
                            <div class="product-image-wrap">
                                <img class="product-image" src="{{ asset('images/' . $product['image']) }}" alt="Yuken {{ $product['name'] }}" loading="lazy">
                            </div>
                            <div class="product-info">
                                <p class="product-type">{{ $product['type'] }}</p>
                                <h3 class="product-name">{{ $product['name'] }}</h3>
                                <span class="product-link">View product <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
                <a class="product-catalog-link" href="https://www.yuken.co.jp/en/" target="_blank" rel="noopener noreferrer">Visit the Yuken product catalog <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <section class="applications-section" id="applications" aria-labelledby="applications-title">
            <div class="applications-inner">
                <div class="applications-heading">
                    <div>
                        <p class="applications-kicker">Good to know</p>
                        <h2 class="applications-title" id="applications-title">Application</h2>
                    </div>
                    <p class="applications-description">Need something more specific? Our team is happy to help.</p>
                </div>
                <div class="slider-wrap">
                    <button class="slider-btn prev" type="button" aria-label="Previous applications">&#8249;</button>
                    <div class="slider-track" id="appTrack">
                        @php
                            $applications = [
                                ['name' => 'Automotive Transportation', 'image' => 'Automotive Transportation.webp'],
                                ['name' => 'Construction & Earth-moving Equipment', 'image' => 'Construction&Earth-movingEquipment.webp'],
                                ['name' => 'Industrial Robots', 'image' => 'IndustrialRobotos.webp'],
                                ['name' => 'Machine Tools', 'image' => 'machine-tools.webp'],
                                ['name' => 'Manufacturing Machinery', 'image' => 'ManufacturingMachinery.webp'],
                                ['name' => 'Plastic Processing and Forming Machinery', 'image' => 'plastic-processing.webp'],
                                ['name' => 'Power Generation', 'image' => 'PowerGeneration.webp'],
                                ['name' => 'Steel Plant Equipment', 'image' => 'steel-plant-equipment.webp'],
                            ];
                        @endphp
                        @foreach ($applications as $app)
                            <div class="app-slide">
                                <img src="{{ asset('images/' . $app['image']) }}" alt="{{ $app['name'] }}" loading="lazy">
                                <span class="app-label">{{ $app['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <button class="slider-btn next" type="button" aria-label="Next applications">&#8250;</button>
                </div>
            </div>
        </section>
    </main>
        <section class="inquiry-section" id="contact" aria-labelledby="inquiry-title">
            <div class="inquiry-inner">
                <div class="inquiry-heading">
                    <p class="inquiry-kicker">Hydraulic solutions for your application</p>
                    <h2 class="inquiry-title" id="inquiry-title">Let’s find the right Yuken product for your system.</h2>
                    <p class="inquiry-description">Looking for pumps, valves, cylinders, or other hydraulic components? Tell us about your equipment and application. Our team can help you identify a suitable solution.</p>
                    <p class="inquiry-subtext">✉ suminoue@riyadi.co.id</p>
                    <p class="inquiry-subtext">Our team replies within 2 business days.</p>
                </div>
                <form class="inquiry-form" id="inquiryForm" action="{{ route('inquiry.store') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="_form_started_at" value="{{ time() }}">
                    <div class="form-hp" aria-hidden="true">
                        <label for="inquiry-website">Website</label>
                        <input id="inquiry-website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="form-field full">
                        <label class="form-label" for="inquiry-name">Your name <span class="required-mark">*</span></label>
                        <input class="form-input" id="inquiry-name" type="text" name="name" autocomplete="name" placeholder="Your full name" required aria-describedby="inquiry-name-error">
                        <p class="form-error" id="inquiry-name-error" role="alert" hidden></p>
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="inquiry-email">Email address <span class="required-mark">*</span></label>
                        <input class="form-input" id="inquiry-email" type="email" name="email" autocomplete="email" placeholder="e.g. name@company.com" required aria-describedby="inquiry-email-error">
                        <p class="form-error" id="inquiry-email-error" role="alert" hidden></p>
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="inquiry-phone">Phone number <span class="required-mark">*</span></label>
                        <input class="form-input" id="inquiry-phone" type="tel" name="phone" inputmode="numeric" pattern="[0-9]{7,15}" minlength="7" maxlength="15" autocomplete="tel" placeholder="e.g. 081234567890" required aria-describedby="inquiry-phone-error">
                        <p class="form-error" id="inquiry-phone-error" role="alert" hidden></p>
                    </div>
                    <!-- <div class="form-field full">
                        <label class="form-label">Products you're interested in</label>
                        <input class="form-input" type="text" name="products" placeholder="e.g. Linea desk, Ease task chair">
                    </div> -->
                    <div class="form-field full">
                        <label class="form-label" for="inquiry-message">Message <span class="required-mark">*</span></label>
                        <textarea class="form-textarea" id="inquiry-message" name="message" placeholder="Tell us about your equipment, application, or part number" required aria-describedby="inquiry-message-error"></textarea>
                        <p class="form-error" id="inquiry-message-error" role="alert" hidden></p>
                    </div>
                    <p class="form-status is-success" id="inquiryFormStatus" role="status" aria-live="polite" hidden></p>
                    <p class="form-note">We’ll use your details to respond to your inquiry. Read our <a href="{{ url('/privacy') }}">privacy policy</a>.</p>
                    <button class="form-submit" type="submit">Ask about a product <span aria-hidden="true">→</span></button>
                </form>
            </div>
        </section>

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

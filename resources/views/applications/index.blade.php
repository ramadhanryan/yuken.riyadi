<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Applications | Yuken</title>
    @include('partials.styles-product')
</head>
<body>
    @include('partials.navbar')
    <main class="product-content">
        <section class="product-page-banner">
            <div class="product-banner-copy">
                <p class="product-banner-kicker">Industry applications</p>
                <h1 class="product-banner-title">Hydraulic solutions across industries.</h1>
                <p class="product-banner-copy-text">Explore application areas and related product families.</p>
            </div>
        </section>
        <section class="categories-section">
            <div class="product-section-inner">
                <div class="application-grid">
                    @foreach ($applications as $application)
                        <article class="application-card">
                            <a class="application-image-wrap" href="{{ route('applications.show', $application->slug) }}">
                                <img src="{{ $application->image_url }}" alt="{{ $application->name }}">
                            </a>
                            <div class="application-card-body">
                                <p class="product-section-kicker">{{ $application->products_count }} related {{ \Illuminate\Support\Str::plural('family', $application->products_count) }}</p>
                                <h3><a href="{{ route('applications.show', $application->slug) }}">{{ $application->name }}</a></h3>
                                <p class="catalog-description">{{ \Illuminate\Support\Str::limit($application->description ?? '', 160) ?: 'View product families associated with this application.' }}</p>
                                <a class="text-link" href="{{ route('applications.show', $application->slug) }}">Explore application →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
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

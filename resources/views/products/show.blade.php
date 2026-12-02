<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $product->name }} | Yuken</title>
        @include('partials.styles-product')
    </head>
    <body>
        @include('partials.navbar')
        <main class="product-content">
            <section class="product-page-banner">
                <div class="product-banner-copy">
                    <p class="product-banner-kicker">{{ $product->category->name }}</p>
                    <h1 class="product-banner-title">{{ $product->name }}</h1>
                    <p class="product-banner-copy-text">Series {{ $product->series_code }} · {{ $product->variants->count() }} model variants</p>
                </div>
            </section>
            <section class="detail-section">
                <div class="product-section-inner">
                    <p><a class="text-link" href="{{ route('products.index') }}">← All product families</a></p>
                    @if ($product->needs_review)
                        <p class="review-note">{{ $product->review_note ?: 'Application mapping is provisional and needs confirmation against product documentation.' }}</p>
                    @endif
                    <div class="detail-columns">
                        <div class="detail-panel">
                            <p class="product-section-kicker">Models and specifications</p>
                            <h2 class="product-section-title">Available models</h2>
                            <div class="variant-list variant-list-spaced">
                    @foreach ($product->variants as $variant)
                    <article class="variant-card">
                    <h3>{{ $variant->model_code }}
                    </h3>@if ($variant->needs_review)
                    <p class="review-note">{{ $variant->review_note }}</p>
                    @endif
                    @if (is_array($variant->specs) && count($variant->specs))
                    <table class="spec-table">
                        <tbody>@foreach ($variant->specs as $label => $value)
                            <tr>
                                <td>{{ $label }}</td>
                                <td>{{ is_scalar($value) ? $value : json_encode($value) }}</td>
                            </tr>@endforeach
                        </tbody>
                    </table>
                    @else
                    <p>Spesifikasi model ini belum tersedia pada workbook yang diberikan.</p>
                    @endif
                </article>@endforeach
            </div>
        </div>
            <aside class="detail-panel">
                <p class="product-section-kicker">Potential applications</p>
                <h2 class="product-section-title product-section-title-compact">Related industries</h2>
                <ul class="application-list">
                    @foreach ($product->applications as $application)
                    <li>
                    <a class="text-link" href="{{ route('applications.show', $application->slug) }}">{{ $application->name }}</a>
                    <small>{{ $application->pivot->relevance === 'primary' ? 'Recommended' : 'Secondary fit' }}{{ $application->pivot->note ? ' · '.$application->pivot->note : '' }}</small>
                    </li>@endforeach</ul>
                </aside>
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

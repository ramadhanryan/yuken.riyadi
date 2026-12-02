<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $application->name }} | Applications</title>
    @include('partials.styles-product')
    <style>
        .application-product-group { margin-top: 38px; }
        .application-product-group + .application-product-group { margin-top: 54px; }
        .application-group-heading { margin: 0 0 18px; color: #142945; font-size: clamp(24px,3vw,32px); letter-spacing: -.035em; }
        .application-relevance { display: inline-flex; margin: 0 0 12px; padding: 6px 9px; border-radius: 3px; color: #1458a5; background: #eaf2ff; font-size: 10px; font-weight: 750; letter-spacing: .05em; text-transform: uppercase; }
        .application-relevance.secondary { color: #64748b; background: #eef1f5; }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php($productsByCategory = $products->groupBy(fn ($product) => $product->category->name))
    <main class="product-content">
        <section class="product-page-banner">
            <div class="product-banner-copy">
                <p class="product-banner-kicker">Application area</p>
                <h1 class="product-banner-title">{{ $application->name }}</h1>
                <p class="product-banner-copy-text">{{ $application->short_description ?: 'Product families currently associated with this industry.' }} {{ $products->count() }} related {{ \Illuminate\Support\Str::plural('family', $products->count()) }}.</p>
            </div>
        </section>
        <section class="categories-section">
            <div class="product-section-inner">
                <p><a class="text-link" href="{{ route('applications.index') }}">← All applications</a></p>
                <p class="review-note">Application mappings follow the supplied category fallback matrix and should be confirmed against product-specific documentation.</p>
                @forelse ($productsByCategory as $categoryName => $categoryProducts)
                    <section class="application-product-group" aria-labelledby="category-{{ \Illuminate\Support\Str::slug($categoryName) }}">
                        <h2 class="application-group-heading" id="category-{{ \Illuminate\Support\Str::slug($categoryName) }}">{{ $categoryName }}</h2>
                        <div class="family-grid">
                            @foreach ($categoryProducts as $product)
                                <article class="family-card">
                                    <a class="family-image-wrap" href="{{ route('products.show', $product->slug) }}" aria-label="View {{ $product->name }}">
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                                    </a>
                                    <div class="family-card-body">
                                        <span class="application-relevance{{ $product->pivot->relevance === 'primary' ? '' : ' secondary' }}">{{ $product->pivot->relevance === 'primary' ? 'Recommended' : 'Secondary fit' }}</span>
                                        <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                                        @if ($product->series_code)<p class="family-series">Series code: <strong>{{ $product->series_code }}</strong></p>@endif
                                        <p class="family-model-count">{{ $product->variants->count() }} model variants</p>
                                        <div class="model-chip-list">
                                            @foreach ($product->variants->take(5) as $variant)<span>{{ $variant->model_code }}</span>@endforeach
                                            @if ($product->variants->count() > 5)<span>+{{ $product->variants->count() - 5 }} more</span>@endif
                                        </div>
                                        <a class="family-card-link" href="{{ route('products.show', $product->slug) }}">View specifications <span aria-hidden="true">→</span></a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="empty-state"><h3>No related product families yet</h3><p>There are no active products linked to this application.</p></div>
                @endforelse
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

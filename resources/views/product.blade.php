<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>Products | PT Sinar Mutiara Cakrabuana</title>
    @include('partials.styles-product')
</head>
<body>
    @include('partials.navbar')
    <main class="product-content">
        <section class="product-page-banner" aria-labelledby="product-page-title">
            <div class="product-banner-copy">
                <p class="product-banner-kicker">Yuken hydraulic solutions</p>
                <h1 class="product-banner-title" id="product-page-title">Precision for every flow.</h1>
                <p class="product-banner-copy-text">Browse product families and compare model specifications.</p>
            </div>
        </section>
        <nav class="breadcrumb" aria-label="Breadcrumb"><div class="breadcrumb-inner"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">›</span><span class="current" aria-current="page">Products</span></div></nav>

        <section class="categories-section" id="categories" aria-labelledby="categories-title">
            <div class="product-section-inner">
                <div class="product-section-heading">
                    <div><p class="product-section-kicker">Product catalogue</p><h2 class="product-section-title" id="categories-title">Product families</h2></div>
                    <p class="product-section-description">Choose a category, then open a product family to review its available models and technical data.</p>
                </div>
                <form class="catalog-search" action="{{ route('products.index') }}" method="GET" role="search" aria-label="Search product families">
                    @if ($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
                    <label class="catalog-search-label" for="catalog-search-input">Find a product</label>
                    <div class="catalog-search-controls">
                        <span class="catalog-search-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </span>
                        <input id="catalog-search-input" type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Search product, series code, or model (e.g. PV2R, DSG-01)" autocomplete="off">
                        @if ($search)<a class="catalog-search-clear" href="{{ route('products.index', array_filter(['category' => $selectedCategory])) }}#families" aria-label="Clear search">Clear</a>@endif
                        <button type="submit">Search</button>
                        <div class="catalog-suggestions" id="catalog-suggestions" role="listbox" aria-label="Product suggestions" hidden>
                            @foreach ($suggestionProducts as $suggestionProduct)
                                @php
                                    $suggestionSearchText = implode(' ', array_filter(array_merge([
                                        $suggestionProduct->name,
                                        $suggestionProduct->series_code,
                                        $suggestionProduct->category?->name,
                                    ], $suggestionProduct->variants->pluck('model_code')->all())));
                                @endphp
                                <a class="catalog-suggestion" role="option" href="{{ route('products.show', $suggestionProduct->slug) }}" data-search-text="{{ \Illuminate\Support\Str::lower($suggestionSearchText) }}">
                                    <img src="{{ $suggestionProduct->image_url ?: asset('images/smc-logo.png') }}" alt="" loading="lazy">
                                    <span class="catalog-suggestion-copy">
                                        <strong>{{ $suggestionProduct->name }}</strong>
                                        <small>{{ $suggestionProduct->series_code ?: ($suggestionProduct->category?->name ?: 'Yuken product') }}</small>
                                    </span>
                                    <!-- <span class="catalog-suggestion-arrow" aria-hidden="true">&#8594;</span> -->
                                </a>
                            @endforeach
                            <p class="catalog-suggestions-empty" hidden>No matching products. Try a different name or model code.</p>
                        </div>
                    </div>
                    <p class="catalog-search-help">Search by product name, series code, category, description, or model code.</p>
                </form>
                <nav class="category-filter" aria-label="Filter product families by category">
                    <a class="category-filter-link{{ $selectedCategory ? '' : ' selected' }}" href="{{ route('products.index', array_filter(['q' => $search])) }}#families">All families</a>
                    @foreach ($categories as $category)
                        <a class="category-filter-link{{ $selectedCategory === $category->slug ? ' selected' : '' }}" id="category-{{ $category->slug }}" href="{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $search])) }}#families">{{ $category->name }} <span>{{ $category->products_count }}</span></a>
                    @endforeach
                </nav>

                <p class="catalog-results" aria-live="polite">
                    @if ($search)
                        {{ $products->count() }} {{ \Illuminate\Support\Str::plural('result', $products->count()) }} for <strong>“{{ $search }}”</strong>
                    @else
                        Showing {{ $products->count() }} {{ \Illuminate\Support\Str::plural('product family', $products->count()) }}
                    @endif
                </p>

                <div class="family-grid" id="families">
                    @forelse ($products as $product)
                        <article class="family-card">
                            <a class="family-image-wrap" href="{{ route('products.show', $product->slug) }}" aria-label="View {{ $product->name }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->category->name }}" loading="lazy">
                            </a>
                            <div class="family-card-body">
                                <p class="category-type">{{ $product->category->name }}</p>
                                <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                                @if ($product->series_code)<p class="family-series">Series code: <strong>{{ $product->series_code }}</strong></p>@endif
                                <p class="family-model-count">{{ $product->variants->count() }} model variants</p>
                                <div class="model-chip-list">
                                    @foreach ($product->variants->take(5) as $variant)<span>{{ $variant->model_code }}</span>@endforeach
                                    @if ($product->variants->count() > 5)<span>+{{ $product->variants->count() - 5 }} more</span>@endif
                                </div>
                                @if ($product->needs_review)<p class="review-flag">Application mapping needs review</p>@endif
                                <a class="family-card-link" href="{{ route('products.show', $product->slug) }}">View models and specifications <span aria-hidden="true">&#8594;</span></a>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state"><h3>{{ $search ? 'No matching products found' : 'No product families in this category yet' }}</h3><p>{{ $search ? 'Try another product name, series code, category, or model code.' : 'More product data will appear here when it is available.' }}</p>@if ($search)<a href="{{ route('products.index', array_filter(['category' => $selectedCategory])) }}#families">Clear search</a>@else<a href="{{ route('products.index') }}">View all families</a>@endif</div>
                    @endforelse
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
    <script>
        (() => {
            const input = document.getElementById('catalog-search-input');
            const suggestions = document.getElementById('catalog-suggestions');
            if (!input || !suggestions) return;

            const options = [...suggestions.querySelectorAll('.catalog-suggestion')];
            const emptyMessage = suggestions.querySelector('.catalog-suggestions-empty');

            const updateSuggestions = () => {
                const term = input.value.trim().toLocaleLowerCase();
                let visibleCount = 0;
                options.forEach((option) => {
                    const matches = !term || option.dataset.searchText.includes(term);
                    option.hidden = !matches;
                    if (matches) visibleCount++;
                });
                emptyMessage.hidden = visibleCount > 0;
                suggestions.hidden = false;
            };

            input.addEventListener('focus', updateSuggestions);
            input.addEventListener('input', updateSuggestions);
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    suggestions.hidden = true;
                    return;
                }
                if (event.key === 'ArrowDown' && !suggestions.hidden) {
                    const firstVisible = options.find((option) => !option.hidden);
                    if (firstVisible) {
                        event.preventDefault();
                        firstVisible.focus();
                    }
                }
            });
            suggestions.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    suggestions.hidden = true;
                    input.focus();
                    return;
                }
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    const visibleOptions = options.filter((option) => !option.hidden);
                    const currentIndex = visibleOptions.indexOf(document.activeElement);
                    const direction = event.key === 'ArrowDown' ? 1 : -1;
                    const nextIndex = currentIndex + direction;
                    event.preventDefault();
                    if (nextIndex < 0) input.focus();
                    else if (visibleOptions[nextIndex]) visibleOptions[nextIndex].focus();
                }
            });
            document.addEventListener('click', (event) => {
                if (!event.target.closest('.catalog-search')) suggestions.hidden = true;
            });
        })();
    </script>
</body>
</html>

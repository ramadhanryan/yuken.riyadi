<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>Products | PT Sinar Mutiara Cakrabuana</title>
    @include('partials.styles-product')
    @include('partials.footer-styles')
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
        <nav class="product-breadcrumb" aria-label="Breadcrumb"><div class="product-breadcrumb-inner"><a class="product-breadcrumb-home" href="{{ url('/') }}" aria-label="Home">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="product-breadcrumb-home-label">Home</span>
        </a><span class="product-breadcrumb-separator" aria-hidden="true">/</span><span class="product-breadcrumb-current" aria-current="page">Products</span></div></nav>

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
    <script>
        (() => {
            const input = document.getElementById('catalog-search-input');
            const suggestions = document.getElementById('catalog-suggestions');
            if (!input || !suggestions) return;

            const options = [...suggestions.querySelectorAll('.catalog-suggestion')];
            const emptyMessage = suggestions.querySelector('.catalog-suggestions-empty');
            const searchForm = input.closest('.catalog-search');
            let searchOrigin = 0;
            let searchSpacer = null;

            const syncSearchPosition = () => {
                if (!searchForm || suggestions.hidden) return;
                const shouldFix = window.scrollY + 90 >= searchOrigin;
                if (shouldFix && !searchForm.classList.contains('is-fixed')) {
                    const rect = searchForm.getBoundingClientRect();
                    const styles = window.getComputedStyle(searchForm);
                    searchSpacer = document.createElement('div');
                    searchSpacer.className = 'catalog-search-spacer';
                    searchSpacer.style.height = `${rect.height}px`;
                    searchSpacer.style.marginBottom = styles.marginBottom;
                    searchForm.before(searchSpacer);
                    searchForm.classList.add('is-fixed');
                    searchForm.style.left = `${rect.left}px`;
                    searchForm.style.width = `${rect.width}px`;
                } else if (!shouldFix && searchForm.classList.contains('is-fixed')) {
                    searchForm.classList.remove('is-fixed');
                    searchForm.style.removeProperty('left');
                    searchForm.style.removeProperty('width');
                    searchSpacer?.remove();
                    searchSpacer = null;
                } else if (searchForm.classList.contains('is-fixed')) {
                    const rect = searchSpacer?.getBoundingClientRect();
                    if (rect) {
                        searchForm.style.left = `${rect.left}px`;
                        searchForm.style.width = `${rect.width}px`;
                    }
                }
            };

            const closeSuggestions = () => {
                suggestions.hidden = true;
                searchForm?.classList.remove('is-suggesting');
                searchForm?.classList.remove('is-fixed');
                searchForm?.style.removeProperty('left');
                searchForm?.style.removeProperty('width');
                searchSpacer?.remove();
                searchSpacer = null;
                document.body.classList.remove('catalog-search-active');
            };

            const updateSuggestions = () => {
                const wasClosed = suggestions.hidden;
                if (wasClosed) searchOrigin = searchForm.getBoundingClientRect().top + window.scrollY;
                const term = input.value.trim().toLocaleLowerCase();
                let visibleCount = 0;
                options.forEach((option) => {
                    const matches = !term || option.dataset.searchText.includes(term);
                    option.hidden = !matches;
                    if (matches) visibleCount++;
                });
                emptyMessage.hidden = visibleCount > 0;
                suggestions.hidden = false;
                searchForm?.classList.add('is-suggesting');
                document.body.classList.add('catalog-search-active');
                syncSearchPosition();
            };

            input.addEventListener('focus', updateSuggestions);
            input.addEventListener('input', updateSuggestions);
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeSuggestions();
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
                    closeSuggestions();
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
                if (!event.target.closest('.catalog-search')) closeSuggestions();
            });
            window.addEventListener('scroll', syncSearchPosition, { passive: true });
            window.addEventListener('resize', syncSearchPosition);
        })();
    </script>
</body>
</html>

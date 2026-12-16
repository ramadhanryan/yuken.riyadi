<nav class="product-breadcrumb" aria-label="Breadcrumb">
    <div class="product-breadcrumb-inner">
        <a class="product-breadcrumb-home" href="{{ url('/') }}" aria-label="Home">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="product-breadcrumb-home-label">Home</span>
        </a>
        <span class="product-breadcrumb-separator" aria-hidden="true">/</span>
        <a class="product-breadcrumb-optional" href="{{ route('products.index') }}">Products</a>
        @if ($product->category)
            <span class="product-breadcrumb-separator product-breadcrumb-optional" aria-hidden="true">/</span>
            <a class="product-breadcrumb-optional" href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        @endif
        <span class="product-breadcrumb-separator product-breadcrumb-optional" aria-hidden="true">/</span>
        <span class="product-breadcrumb-current" aria-current="page">{{ $product->name }}</span>
    </div>
</nav>

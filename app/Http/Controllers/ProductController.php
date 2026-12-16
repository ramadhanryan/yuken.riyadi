<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $contentVersion = Cache::store('file')->get('cms.website_content_version', 1);
        $categories = Cache::remember('catalog:categories:v'.$contentVersion, now()->addMinutes(10), fn () =>
            ProductCategory::active()->withCount(['products' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('sort_order')->get()
        );
        $suggestionProducts = Cache::remember('catalog:product-suggestions:v'.$contentVersion, now()->addMinutes(10), fn () =>
            Product::active()->with(['category', 'variants' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')->get(['id', 'product_category_id', 'name', 'slug', 'series_code', 'image'])
        );
        $selectedCategory = $request->query('category');
        $search = trim((string) $request->query('q', ''));
        $search = mb_substr($search, 0, 100);

        $productQuery = Product::active()
                ->with(['category', 'variants' => fn ($query) => $query->where('is_active', true)])
                ->when($selectedCategory, fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $selectedCategory)))
                ->when($search !== '', function ($query) use ($search) {
                    $term = '%'.$search.'%';
                    $query->where(function ($matches) use ($term) {
                        $matches->where('name', 'like', $term)
                            ->orWhere('slug', 'like', $term)
                            ->orWhere('series_code', 'like', $term)
                            ->orWhere('short_description', 'like', $term)
                            ->orWhere('description', 'like', $term)
                            ->orWhereHas('category', fn ($category) => $category->where('name', 'like', $term))
                            ->orWhereHas('variants', fn ($variants) => $variants->where('is_active', true)->where('model_code', 'like', $term));
                    });
                })
                ->orderBy('name');

        if ($search !== '') {
            $products = $productQuery->get();
        } else {
            $cacheKey = 'catalog:products:v'.$contentVersion.':'.($selectedCategory ? 'category:'.sha1($selectedCategory) : 'all');
            $products = Cache::remember($cacheKey, now()->addMinutes(5), fn () => $productQuery->get());
        }

        return view('product', compact('categories', 'products', 'selectedCategory', 'search', 'suggestionProducts'));
    }

    public function show(string $slug)
    {
        $contentVersion = Cache::store('file')->get('cms.website_content_version', 1);
        $product = Cache::remember('catalog:product:v'.$contentVersion.':'.$slug, now()->addMinutes(5), fn () =>
            Product::active()->with([
                'category',
                'applications' => fn ($query) => $query->active()->orderBy('product_application.sort_order'),
                'variants' => fn ($query) => $query->active()->orderByRaw("CAST(SUBSTRING_INDEX(model_code, '-', -1) AS UNSIGNED)")->orderBy('model_code'),
            ])->where('slug', $slug)->firstOrFail()
        );

        $view = match ($slug) {
            'dsg-01' => 'products.dsg01-show',
            'fg-series' => 'products.fg-show',
            'mr-10' => 'products.mr10-show',
            'bst-bsg-series' => 'products.bst-bsg-show',
            'asr-series' => 'products.asr-show',
            'a3h-series' => 'products.a3h-show',
            'cjt35-series' => 'products.cjt35-show',
            'pv2r-series' => 'products.pv2r-show',
            default => 'products.show',
        };

        return view($view, compact('product'));
    }
}

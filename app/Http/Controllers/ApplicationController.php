<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Cache;

class ApplicationController extends Controller
{
    public function index()
    {
        $contentVersion = Cache::store('file')->get('cms.website_content_version', 1);
        $applications = Cache::remember('applications:index:v'.$contentVersion, now()->addMinutes(10), fn () =>
            Application::active()->withCount(['products' => fn ($query) => $query->where('products.is_active', true)])
                ->orderBy('sort_order')->get()
        );

        return view('applications.index', compact('applications'));
    }

    public function show(string $slug)
    {
        $contentVersion = Cache::store('file')->get('cms.website_content_version', 1);
        [$application, $products] = Cache::remember('applications:show:v'.$contentVersion.':'.$slug, now()->addMinutes(5), function () use ($slug) {
            $application = Application::active()->where('slug', $slug)->firstOrFail();
            $products = $application->products()
                ->where('products.is_active', true)
                ->with(['category', 'variants' => fn ($query) => $query->active()])
                ->orderByRaw("FIELD(product_application.relevance, 'primary', 'secondary')")
                ->orderBy('product_application.sort_order')
                ->get();

            return [$application, $products];
        });

        return view('applications.show', compact('application', 'products'));
    }
}

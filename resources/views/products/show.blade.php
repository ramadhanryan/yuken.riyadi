<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d65">
    <title>{{ $product->name }} | Yuken</title>
    @include('partials.styles-product')
    <style>
        .gen-hero { margin-top: 78px; padding: 58px 24px; color: #fff; background: linear-gradient(120deg,#172d65,#2948a2 58%,#4f75c7); }
        .gen-hero-inner { display: grid; grid-template-columns: minmax(0,1fr) minmax(320px,.82fr); align-items: center; gap: clamp(36px,7vw,100px); width: min(1180px,100%); margin: auto; }
        .gen-kicker { margin: 0 0 14px; color: #c5d9ff; font-size: 11px; font-weight: 750; letter-spacing: .18em; text-transform: uppercase; }
        .gen-title { margin: 0; font-size: clamp(42px,6vw,68px); line-height: 1; letter-spacing: -.055em; }
        .gen-intro { max-width: 590px; margin: 20px 0 0; color: #e0eaff; font-size: 16px; line-height: 1.75; }
        .gen-highlights { display: flex; flex-wrap: wrap; gap: 10px; margin: 26px 0 0; padding: 0; list-style: none; }
        .gen-highlights li { padding: 9px 12px; border: 1px solid rgba(255,255,255,.24); border-radius: 3px; color: #fff; font-size: 12px; }
        .gen-visual { display: grid; min-height: 285px; place-items: center; overflow: hidden; border: 1px solid rgba(255,255,255,.55); border-radius: 14px; background: #fff; box-shadow: 0 22px 55px rgba(6,20,55,.2); }
        .gen-visual img { display: block; width: 100%; height: 285px; object-fit: contain; }
        .gen-main { padding: 62px 0 92px; background: #f4f6f8; }
        .gen-content { width: min(1180px,calc(100% - 48px)); margin: auto; }
        .gen-back { margin: 0 0 30px; }
        .gen-back a { color: #1769c2; font-size: 13px; font-weight: 700; text-decoration: none; }
        .gen-heading { margin-bottom: 23px; }
        .gen-heading-spaced { margin: 42px 0 18px; }
        .gen-heading h2 { margin: 0; color: #142945; font-size: clamp(28px,3.5vw,40px); letter-spacing: -.035em; }
        .gen-heading p { max-width: 700px; margin: 10px 0 0; color: #637287; font-size: 14px; line-height: 1.65; }
        .gen-panel { padding: 24px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
        .gen-overview p { margin: 0 0 14px; color: #52627a; font-size: 14px; line-height: 1.75; }
        .gen-overview p:last-child { margin-bottom: 0; }
        .gen-table-wrap { overflow-x: auto; }
        .gen-table { width: 100%; min-width: 760px; border-collapse: collapse; font-size: 13px; }
        .gen-table th, .gen-table td { padding: 13px 12px; border-bottom: 1px solid #e9edf2; text-align: left; vertical-align: top; }
        .gen-table thead th { color: #53647c; background: #f6f8fb; font-size: 11px; font-weight: 700; letter-spacing: .04em; }
        .gen-table tbody th { color: #1c3762; font-weight: 700; white-space: nowrap; }
        .gen-table tbody td { color: #52627a; }
        .gen-model-details { margin-top: 10px; border: 1px solid #e1e7ee; border-radius: 4px; background: #fff; }
        .gen-model-details summary { display: flex; justify-content: space-between; gap: 16px; padding: 15px 17px; color: #1c3762; font-size: 14px; font-weight: 700; cursor: pointer; list-style-position: inside; }
        .gen-model-details summary span:last-child { color: #1769c2; font-size: 12px; font-weight: 600; }
        .gen-model-details[open] summary { border-bottom: 1px solid #e9edf2; }
        .gen-model-details .spec-table { margin: 8px 12px 14px; width: calc(100% - 24px); }
        .gen-model-details .gen-specs-empty { margin: 8px 12px 14px; color: #687486; font-size: 13px; }
        .gen-footnote { margin: 16px 0 0; color: #687486; font-size: 12px; line-height: 1.65; }
        .gen-catalog { display: inline-flex; align-items: center; gap: 8px; margin-top: 26px; padding: 12px 18px; border: 1px solid #174eae; border-radius: 3px; color: #174eae; background: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
        .gen-catalog:hover { background: #174eae; color: #fff; }
        @media (max-width: 760px) {
            .gen-hero { padding: 42px 18px; }
            .gen-hero-inner { grid-template-columns: 1fr; gap: 28px; }
            .gen-visual, .gen-visual img { min-height: 210px; height: 210px; }
            .gen-main { padding: 42px 0 66px; }
            .gen-content { width: calc(100% - 32px); }
            .gen-panel { padding: 15px; }
        }
        @media (max-width: 420px) { .gen-model-details summary { align-items: flex-start; flex-direction: column; gap: 5px; } }
    </style>
</head>
<body>
    @include('partials.navbar')
    @php
        $genVariants = $product->variants->sortBy('model_code', SORT_NATURAL | SORT_FLAG_CASE)->values();
        $genIntro = filled($product->short_description) ? $product->short_description : $product->description;
        $genKicker = filled($product->hero_kicker) ? $product->hero_kicker : ('Yuken '.($product->category?->name ?? 'product series'));
        $genHighlights = collect($product->highlights)->filter(fn ($item) => filled($item))->values();
        if ($genHighlights->isEmpty()) {
            $genHighlights = collect([
                $genVariants->count() > 0 ? $genVariants->count().' model variants' : null,
                filled($product->series_code) ? 'Series '.$product->series_code : null,
                $product->category?->name,
            ])->filter()->values();
        }
        $genKnownOrder = [
            'Valve type',
            'Power capacity code',
            'Max flow (L/min)',
            'Maximum flow (L/min)',
            'Max. flow (L/min)',
            'Max operating pressure (MPa)',
            'Maximum operating pressure (MPa)',
            'Rated output (kW)',
            'Cooling system',
            'Mass single displacement (kg)',
            'Mass dual displacement (kg)',
            'Maximum T-line back pressure (MPa)',
            'Maximum changeover frequency (min−1)',
            'Approx. mass (kg)',
        ];
        $genColumns = [];
        foreach ($genKnownOrder as $genKey) {
            if ($genVariants->contains(fn ($variant) => is_array($variant->specs) && array_key_exists($genKey, $variant->specs))) {
                $genColumns[] = $genKey;
            }
        }
        if ($genColumns === []) {
            foreach ($genVariants as $genVariant) {
                foreach (($genVariant->specs ?? []) as $genKey => $genValue) {
                    if (! in_array($genKey, $genColumns, true)) {
                        $genColumns[] = $genKey;
                    }
                }
            }
            $genColumns = array_slice($genColumns, 0, 4);
        }
        $genColumns = array_slice($genColumns, 0, 7);
        $genOverviewParagraphs = [];
        if (filled($product->description) && $product->description !== $genIntro) {
            $genOverviewParagraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $product->description))));
        }
    @endphp
    <header class="gen-hero">
        <div class="gen-hero-inner">
            <div>
                <p class="gen-kicker">{{ $genKicker }}</p>
                <h1 class="gen-title">{{ $product->name }}</h1>
                @if (filled($genIntro))
                    <p class="gen-intro">{{ $genIntro }}</p>
                @endif
                @if ($genHighlights->isNotEmpty())
                    <ul class="gen-highlights" aria-label="Key specifications">
                        @foreach ($genHighlights as $genHighlight)
                            <li>{{ $genHighlight }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="gen-visual">
                <img src="{{ $product->image_url ?: asset('images/smc-logo.png') }}" alt="{{ $product->name }}" fetchpriority="high">
            </div>
        </div>
    </header>
    @include('products.partials.breadcrumb')
    <main class="product-content">
        <section class="gen-main">
            <div class="gen-content">
                <p class="gen-back">
                    @if ($product->category)
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">&#8592; Back to {{ $product->category->name }}</a>
                    @else
                        <a href="{{ route('products.index') }}">&#8592; All product families</a>
                    @endif
                </p>

                @if ($product->needs_review)
                    <p class="review-note">{{ $product->review_note ?: 'Application mapping is provisional and needs confirmation against product documentation.' }}</p>
                @endif

                @if ($genOverviewParagraphs !== [])
                    <div class="gen-heading">
                        <p class="product-section-kicker">Overview</p>
                        <h2>About {{ $product->name }}</h2>
                    </div>
                    <div class="gen-panel gen-overview">
                        @foreach ($genOverviewParagraphs as $genParagraph)
                            <p>{!! nl2br(e($genParagraph)) !!}</p>
                        @endforeach
                    </div>
                @endif

                <div class="gen-heading{{ $genOverviewParagraphs !== [] ? ' gen-heading-spaced' : '' }}">
                    <p class="product-section-kicker">Model comparison</p>
                    <h2>{{ $product->name }} specifications</h2>
                    <p>Compare the main ratings below. Expand a model to view its full specifications.</p>
                </div>
                <div class="gen-panel">
                    @if ($genVariants->isNotEmpty())
                        <div class="gen-table-wrap">
                            <table class="gen-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Model</th>
                                        @foreach ($genColumns as $genColumn)
                                            <th scope="col">{{ $genColumn }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($genVariants as $variant)
                                    @php($spec = is_array($variant->specs) ? $variant->specs : [])
                                    <tr>
                                        <th scope="row">{{ $variant->model_code }}</th>
                                        @foreach ($genColumns as $genColumn)
                                            @php($genValue = $spec[$genColumn] ?? null)
                                            <td>
                                                @if ($genColumn === 'Cooling system' && filled($genValue))
                                                    {{ str_contains(strtolower((string) $genValue), 'fan') ? 'Fan-cooled' : 'Self-cooled' }}
                                                @elseif (filled($genValue))
                                                    {{ is_scalar($genValue) ? $genValue : json_encode($genValue) }}
                                                @else
                                                    &mdash;
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="gen-footnote">Spesifikasi model belum tersedia untuk produk ini.</p>
                    @endif
                    @if (filled($product->spec_notes))
                        <p class="gen-footnote">{{ $product->spec_notes }}</p>
                    @endif
                </div>

                @if ($genVariants->isNotEmpty())
                    <div class="gen-heading gen-heading-spaced">
                        <p class="product-section-kicker">Technical data</p>
                        <h2>Full specifications by model</h2>
                    </div>
                    @foreach ($genVariants as $variant)
                        <details class="gen-model-details">
                            <summary><span>{{ $variant->model_code }}</span><span>View full specifications</span></summary>
                            @if ($variant->needs_review)
                                <p class="review-note" style="margin: 8px 12px 0;">{{ $variant->review_note }}</p>
                            @endif
                            @if (is_array($variant->specs) && count($variant->specs))
                                <table class="spec-table"><tbody>
                                @foreach ($variant->specs as $label => $value)
                                    <tr><td>{{ $label }}</td><td>{{ is_scalar($value) ? $value : json_encode($value) }}</td></tr>
                                @endforeach
                                </tbody></table>
                            @else
                                <p class="gen-specs-empty">Spesifikasi model ini belum tersedia.</p>
                            @endif
                        </details>
                    @endforeach
                @endif

                @if (filled($product->catalog_pdf))
                    <p>
                        <a class="gen-catalog" href="{{ asset('storage/'.$product->catalog_pdf) }}" target="_blank" rel="noopener">Download catalog PDF</a>
                    </p>
                @endif
            </div>
        </section>
        @include('products.partials.applications')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-logos"><img class="footer-logo-smc" src="{{ asset('images/smc-logo.png') }}" alt="SMC &mdash; PT Sinar Mutiara Cakrabuana"></div>
                <p class="footer-text">Wisma 47, Jl Cideng Barat No.46D - 47<br>Kel. Cideng, Kec. Gambir<br>Jakarta Pusat 10150 - Indonesia</p>
            </div>
            <div class="footer-product"><p class="footer-heading">Product</p><ul class="footer-list"><li><a href="{{ url('/product?category=flow-controls') }}">Flow Controls</a></li><li><a href="{{ url('/product?category=linear-servo-valves') }}">Linear Servo Valves</a></li><li><a href="{{ url('/product?category=modules') }}">Modules</a></li><li><a href="{{ url('/product?category=pressure-control-valves') }}">Pressure Control Valves</a></li></ul></div>
            <div class="footer-company"><p class="footer-heading">Company</p><ul class="footer-list"><li><a href="https://group.riyadi.co.id/about">About Riyadi Group</a></li><li><a href="https://www.yuken.co.jp/en/corp/info">About Yuken</a></li><li><a href="https://www.yuken.co.jp/en/">Product Catalog</a></li><li><a href="{{ url('/contact') }}">Contact us</a></li></ul></div>
            <div class="footer-contact"><p class="footer-heading">Get in touch</p><div class="footer-contact-item"><span class="footer-contact-label">Email</span><span class="footer-contact-value">suminoue@riyadi.co.id</span></div><div class="footer-contact-item"><span class="footer-contact-label">Hours</span><span class="footer-contact-value">Monday-Friday 08.00 AM - 05.00 PM</span></div></div>
        </div>
        <div class="footer-bottom"><div class="footer-bottom-inner"><p class="footer-copy">&copy; 2026 Sinar Mutiara Cakrabuana. Yuken Distributor in Indonesia.</p><div class="footer-meta"><a href="{{ url('/privacy') }}">Privacy policy</a><a href="{{ url('/privacy') }}">Terms &amp; conditions</a></div></div></div>
    </footer>
    @include('partials.scripts')
</body>
</html>

<style>
    .product-applications { padding: 0 0 68px; background: #f4f6f8; }
    .product-applications-inner { width: min(1180px,calc(100% - 48px)); margin: auto; padding: 28px; border: 1px solid #e1e7ee; border-radius: 5px; background: #fff; box-shadow: 0 12px 28px rgba(30,47,73,.045); }
    .product-applications-heading { margin: 0 0 8px; color: #142945; font-size: clamp(25px,3vw,34px); letter-spacing: -.035em; }
    .product-applications-intro { max-width: 760px; margin: 0; color: #637287; font-size: 14px; line-height: 1.7; }
    .product-application-grid { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 10px; margin: 22px 0 0; padding: 0; list-style: none; }
    .product-application-link { display: flex; align-items: center; justify-content: space-between; gap: 12px; min-height: 48px; padding: 11px 13px; border: 1px solid #e1e7ee; color: #1c3762; text-decoration: none; font-size: 13px; font-weight: 650; transition: border-color .18s, background .18s; }
    .product-application-link:hover { border-color: #9bb8e4; background: #f7faff; }
    .product-application-badge { flex: 0 0 auto; color: #1769c2; font-size: 10px; font-weight: 750; text-transform: uppercase; letter-spacing: .04em; }
    .product-application-badge.secondary { color: #758398; }
    .product-application-note { margin: 16px 0 0; color: #687486; font-size: 12px; line-height: 1.65; }
    @media(max-width:900px) { .product-application-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
    @media(max-width:600px) { .product-applications { padding-bottom: 48px; } .product-applications-inner { width: calc(100% - 32px); padding: 18px; } .product-application-grid { grid-template-columns: 1fr; } }
</style>
<section class="product-applications" aria-labelledby="product-applications-title">
    <div class="product-applications-inner">
        <p class="product-section-kicker">Industry applications</p>
        <h2 class="product-applications-heading" id="product-applications-title">Where this product can be used</h2>
        <p class="product-applications-intro">These are indicative application matches. Confirm suitability for your machine, hydraulic circuit, and operating conditions with the product documentation.</p>
        @if ($product->applications->isNotEmpty())
            <ul class="product-application-grid">
                @foreach ($product->applications as $application)
                    <li>
                        <a class="product-application-link" href="{{ route('applications.show', $application->slug) }}">
                            <span>{{ $application->name }}</span>
                            <span class="product-application-badge{{ $application->pivot->relevance === 'primary' ? '' : ' secondary' }}">{{ $application->pivot->relevance === 'primary' ? 'Recommended' : 'Secondary fit' }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="product-application-note">“Recommended” indicates a likely application area, not confirmed compatibility. Check the complete model code and operating requirements before selection.</p>
        @else
            <p class="product-application-note">No industry applications are currently linked to this product.</p>
        @endif
    </div>
</section>

<nav class="application-breadcrumb" aria-label="Breadcrumb">
    <div class="application-breadcrumb-inner">
        <a class="application-breadcrumb-home" href="{{ url('/') }}" aria-label="Home">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="application-breadcrumb-home-label">Home</span>
        </a>
        <span class="application-breadcrumb-separator" aria-hidden="true">/</span>
        @if (isset($application) && $application)
            <a class="application-breadcrumb-optional" href="{{ route('applications.index') }}">Applications</a>
            <span class="application-breadcrumb-separator application-breadcrumb-optional" aria-hidden="true">/</span>
            <span class="application-breadcrumb-current" aria-current="page">{{ $application->name }}</span>
        @else
            <span class="application-breadcrumb-current" aria-current="page">Applications</span>
        @endif
    </div>
</nav>

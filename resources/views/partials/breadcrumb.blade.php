<nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="breadcrumb-inner">
        @foreach ($items as $index => $item)
            @if ($index > 0)
                <span class="breadcrumb-sep" aria-hidden="true">›</span>
            @endif
            @if ($loop->last)
                <span class="current" aria-current="page">{{ $item['label'] }}</span>
            @else
                <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            @endif
        @endforeach
    </div>
</nav>

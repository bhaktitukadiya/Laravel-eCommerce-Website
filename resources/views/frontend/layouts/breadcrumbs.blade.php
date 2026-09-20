@props(['items' => []])

@if(!empty($items))
<nav aria-label="breadcrumb" class="th-breadcrumbs-wrapper">
    <ol class="th-breadcrumbs list-unstyled d-flex flex-wrap align-items-center mb-0" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li class="th-breadcrumb-item d-flex align-items-center" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a href="{{ route('home') }}" itemprop="item" class="th-breadcrumb-link">
                <i class="fa fa-house me-1" style="font-size: 0.68rem;"></i>
                <span itemprop="name">Home</span>
            </a>
            <meta itemprop="position" content="1" />
        </li>

        @php $pos = 2; @endphp
        @foreach($items as $label => $url)
            <li class="th-breadcrumb-separator mx-2 text-muted" aria-hidden="true">/</li>
            <li class="th-breadcrumb-item d-flex align-items-center {{ $loop->last || is_null($url) ? 'active' : '' }}" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                @if(!$loop->last && $url)
                    <a href="{{ $url }}" itemprop="item" class="th-breadcrumb-link">
                        <span itemprop="name">{{ $label }}</span>
                    </a>
                @else
                    <span class="th-breadcrumb-current text-dark fw-bold" itemprop="name">{{ $label }}</span>
                    <link itemprop="item" href="{{ url()->current() }}" />
                @endif
                <meta itemprop="position" content="{{ $pos++ }}" />
            </li>
        @endforeach
    </ol>
</nav>
@endif

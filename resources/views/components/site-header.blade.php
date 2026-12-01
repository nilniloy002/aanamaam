@php($brandLogo = \App\Models\SiteSetting::assetUrl($siteSettings['brand_logo'] ?? null, 'logo-mark.png'))

<header class="site-header">
    <div class="container flex items-center justify-between">
        <a href="{{ route('home') }}" aria-label="Aana Creative Therapy home">
            <img class="brand-logo" src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Aana Creative Therapy' }}">
        </a>
        <nav data-nav class="nav-panel" aria-label="Primary navigation">
            @forelse($primaryMenu?->items ?? [] as $item)
                <a class="nav-link {{ url()->current() === url($item->href) ? 'active' : '' }}" href="{{ $item->href }}" target="{{ $item->target }}">{{ $item->label }}</a>
            @empty
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('about') }}">About Anowara</a>
                <a class="nav-link" href="{{ route('art-therapy') }}">Art Therapy</a>
                <a class="nav-link" href="{{ route('neurodiversity') }}">Neurodiversity</a>
                <a class="nav-link" href="{{ route('my-art') }}">My Art</a>
                <a class="nav-link" href="{{ route('resources') }}">Resources</a>
                <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            @endforelse
        </nav>
        <a href="{{ route('contact') }}" class="btn-primary hidden md:inline-flex">Get in touch <i data-lucide="arrow-right"></i></a>
        <button data-menu class="menu-btn" type="button" aria-label="Open menu" aria-expanded="false"><span class="menu-icon" aria-hidden="true"><span></span><span></span><span></span></span></button>
    </div>
</header>

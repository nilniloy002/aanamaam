@php($brandLogo = \App\Models\SiteSetting::assetUrl($siteSettings['brand_logo'] ?? null, 'logo-mark.png'))

<footer class="site-footer">
    <div class="container footer-grid">
        <div><img class="footer-logo" src="{{ $brandLogo }}" alt="{{ $siteSettings['site_name'] ?? 'Aana Creative Therapy' }}"><p class="footer-description">{{ $siteSettings['tagline'] ?? 'Art therapy, mental health & neurodiversity.' }}<br>A space to create, express, connect, and be yourself.</p></div>
        <div><p class="footer-heading">Explore</p><nav class="footer-links">@foreach($footerMenu?->items ?? [] as $item)<a href="{{ $item->href }}" target="{{ $item->target }}">{{ $item->label }}</a>@endforeach</nav></div>
        <div><p class="footer-heading">Connect</p><nav class="footer-links"><a href="mailto:{{ $siteSettings['contact_email'] ?? '' }}">{{ $siteSettings['contact_email'] ?? '' }}</a><a href="tel:{{ preg_replace('/[^+0-9]/', '', $siteSettings['contact_phone'] ?? '') }}">{{ $siteSettings['contact_phone'] ?? '' }}</a><span>{{ $siteSettings['contact_address'] ?? '' }}</span>@foreach(['linkedin_url' => 'LinkedIn', 'instagram_url' => 'Instagram', 'facebook_url' => 'Facebook', 'youtube_url' => 'YouTube'] as $key => $label)@if(filled($siteSettings[$key] ?? null))<a href="{{ $siteSettings[$key] }}" target="_blank" rel="noopener">{{ $label }}</a>@endif@endforeach</nav></div>
    </div>
    <div class="container footer-bottom"><span>© {{ now()->year }} Anowara Aman. All original artwork and images are protected by copyright.</span><span>Information on this website is provided for educational and informational purposes and is not a substitute for individualized mental health care.</span></div>
</footer>

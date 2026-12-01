<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($siteName = $siteSettings['site_name'] ?? 'Aana Creative Therapy')
    @php($metaTitle = ($page->seo_title ?? null) ?: ($siteSettings['default_og_title'] ?? null) ?: ($title ?? ($page->title ?? $siteName)))
    @php($metaDescription = ($page->seo_description ?? null) ?: ($siteSettings['default_og_description'] ?? null) ?: ($siteSettings['default_seo_description'] ?? 'Art therapy, mental health, and neurodiversity-affirming support.'))
    @php($socialImage = ($page->social_image_url ?? null) ?: \App\Models\SiteSetting::assetUrl($siteSettings['default_social_image'] ?? null, 'hero-art.jpg'))
    @php($canonicalUrl = url()->current())
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <title>{{ $metaTitle }}</title>
    @if($favicon = \App\Models\SiteSetting::assetUrl($siteSettings['favicon'] ?? null))
        <link rel="icon" href="{{ $favicon }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site-assets/css/site.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(filled($siteSettings['google_tag_manager_id'] ?? null))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $siteSettings['google_tag_manager_id'] }}');</script>
    @elseif(filled($siteSettings['google_analytics_id'] ?? null))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $siteSettings['google_analytics_id'] }}');</script>
    @endif
    @if(filled($siteSettings['meta_pixel_id'] ?? null))
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $siteSettings['meta_pixel_id'] }}');fbq('track','PageView');</script>
    @endif
    @if(filled($siteSettings['custom_head_code'] ?? null))
        {!! $siteSettings['custom_head_code'] !!}
    @endif
</head>
<body>
    @if(filled($siteSettings['google_tag_manager_id'] ?? null))<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $siteSettings['google_tag_manager_id'] }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
    <x-site-header />
    <main>{{ $slot }}</main>
    <x-site-footer />
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('site-assets/js/site.js') }}"></script>
</body>
</html>

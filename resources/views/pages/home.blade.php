<x-public-layout>
    <section class="home-intro" data-hero @if($page->hero_image_url) style="--cms-hero-image: url('{{ $page->hero_image_url }}')" @endif>
        <div class="container home-intro-grid">
            <div class="home-intro-copy">
                <p class="eyebrow">{{ $page->hero_eyebrow }}</p>
                <h1>{{ $page->hero_title }}</h1>
                <div class="hero-rich-copy">{!! $page->rendered_hero_intro !!}</div>
                <div class="hero-actions"><a class="btn-primary" href="{{ $page->section('art_therapy')?->setting('cta_url', '/art-therapy') }}">Explore art therapy <i data-lucide="arrow-right"></i></a><a class="btn-secondary" href="{{ $page->section('meet')?->setting('cta_url', '/about-anowara') }}">Meet Anowara <i data-lucide="arrow-right"></i></a></div>
            </div>
        </div>
    </section>

    @php($meet = $page->section('meet'))
    <section class="section"><div class="container profile-grid"><div class="feature-image reveal"><img src="{{ $meet?->image_url ?: asset('site-assets/images/anowara-portrait.jpg') }}" alt="{{ $meet?->image_alt ?: 'Anowara Aman' }}"></div><div class="profile-copy reveal"><p class="section-number">{{ $meet?->eyebrow }}</p><h2 class="display mt-9">{{ $meet?->heading }}</h2><div class="body-copy mt-10">{!! $meet?->rendered_content !!}</div><a class="link-arrow" href="{{ $meet?->setting('cta_url', '/about-anowara') }}">{{ $meet?->setting('cta_label', 'Learn about Anowara') }} <i data-lucide="arrow-right"></i></a></div></div></section>

    @php($therapy = $page->section('art_therapy'))
    <section class="art-therapy"><div class="container"><div><p class="eyebrow">{{ $therapy?->eyebrow }}</p><h2 class="display mt-9">{{ $therapy?->heading }}</h2></div><div><div class="body-copy">{!! $therapy?->rendered_content !!}</div><a class="link-arrow" href="{{ $therapy?->setting('cta_url', '/art-therapy') }}">{{ $therapy?->setting('cta_label', 'What is art therapy?') }} <i data-lucide="arrow-right"></i></a></div></div></section>

    @php($approach = $page->section('approach'))
    <section class="section"><div class="container approach-grid"><div><p class="section-number">{{ $approach?->eyebrow }}</p><h2 class="display mt-9">{{ $approach?->heading }}</h2><div class="body-copy mt-10">{!! $approach?->rendered_content !!}</div><a class="link-arrow" href="{{ $approach?->setting('cta_url', '/neurodiversity') }}">{{ $approach?->setting('cta_label', 'Explore neurodiversity') }} <i data-lucide="arrow-right"></i></a></div><div class="steps"><article class="step"><b>01</b><div><h3>Create</h3><p>Make space for the creative process, without pressure to make a perfect product.</p></div></article><article class="step"><b>02</b><div><h3>Express</h3><p>Find another way to communicate what may be difficult to put into words.</p></div></article><article class="step"><b>03</b><div><h3>Connect</h3><p>Explore strengths, build connections, and tell your stories.</p></div></article></div></div></section>

    @php($artSection = $page->section('my_art'))
    <section class="my-art section"><div class="container art-grid">@if($artSection?->image_url)<img class="art-thumb" src="{{ $artSection->image_url }}" alt="{{ $artSection->image_alt ?: $artSection->heading }}">@else<div class="art-thumb"></div>@endif<div><p class="section-number">{{ $artSection?->eyebrow }}</p><h2 class="display mt-9">{{ $artSection?->heading }}</h2><div class="body-copy mt-10">{!! $artSection?->rendered_content !!}</div><a class="link-arrow" href="{{ $artSection?->setting('cta_url', '/my-art') }}">{{ $artSection?->setting('cta_label', 'Explore my art') }} <i data-lucide="arrow-right"></i></a></div></div></section>

    @php($journey = $page->section('journey'))
    <section class="section"><div class="container journey-grid"><div><p class="section-number">{{ $journey?->eyebrow }}</p><h2 class="display mt-9">{{ $journey?->heading }}</h2><p class="body-copy journey-copy">{{ $journey?->content }}</p><a class="link-arrow" href="{{ $journey?->setting('cta_url', '/about-anowara') }}">{{ $journey?->setting('cta_label', 'See the full journey') }} <i data-lucide="arrow-right"></i></a></div><div class="journey"><article class="journey-row"><span>2024–2026</span><div><b>M.A. in Creative Arts Therapy (Art Therapy)</b><p>New York University</p></div></article><article class="journey-row"><span>2021–2022</span><div><b>Advanced Certificate in Autism Spectrum Disorder</b><p>Adelphi University</p></div></article><article class="journey-row"><span>2006–2011</span><div><b>LLB (Bachelor of Law)</b><p>University of London</p></div></article></div></div></section>

    @php($resourceSection = $page->section('resources'))
    <section class="resources section-tight"><div class="container"><p class="section-number">{{ $resourceSection?->eyebrow }}</p><h2 class="display mt-9">{{ $resourceSection?->heading }}</h2><div class="resource-list">@forelse($featuredResources as $resource)<a class="resource-row" href="{{ $resourceSection?->setting('cta_url', '/resources') }}"><span class="resource-tag">{{ $resource->category ?? 'Resource' }}</span><span><b>{{ $resource->title }}</b><small>{{ $resource->excerpt }}</small></span><i data-lucide="arrow-right"></i></a>@empty<a class="resource-row" href="{{ $resourceSection?->setting('cta_url', '/resources') }}"><span class="resource-tag">Research</span><span><b>A Picture Worth a Thousand Words</b><small>Resources and research are coming soon.</small></span><i data-lucide="arrow-right"></i></a>@endforelse</div><a class="link-arrow" href="{{ $resourceSection?->setting('cta_url', '/resources') }}">{{ $resourceSection?->setting('cta_label', 'View resources') }} <i data-lucide="arrow-right"></i></a></div></section>

    <x-contact-band />
</x-public-layout>

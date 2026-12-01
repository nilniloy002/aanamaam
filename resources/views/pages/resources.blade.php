<x-public-layout :title="$page->title . ' | Aana Creative Therapy'">
    <section class="page-hero"><div class="container"><p class="eyebrow">{{ $page->hero_eyebrow }}</p><h1>{{ $page->hero_title }}</h1><div class="hero-copy hero-rich-copy">{!! $page->rendered_hero_intro !!}</div></div></section>
    <section class="resources section"><div class="container"><div class="resource-list">@forelse($resources as $resource)<article class="resource-row"><span class="resource-tag">{{ $resource->category ?: 'Resource' }}</span><span><b>{{ $resource->title }}</b><small>{{ $resource->excerpt }}</small></span>@if($resource->external_url)<a href="{{ $resource->external_url }}" target="_blank" rel="noopener" aria-label="Open {{ $resource->title }}"><i data-lucide="arrow-up-right"></i></a>@else<i data-lucide="arrow-right"></i>@endif</article>@empty<p>No resources have been published yet.</p>@endforelse</div></div></section>
    <x-contact-band />
</x-public-layout>

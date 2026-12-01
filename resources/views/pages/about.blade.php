<x-public-layout :title="$page->title . ' | Aana Creative Therapy'">
    <section class="page-hero texture"><div class="container"><p class="eyebrow">{{ $page->hero_eyebrow }}</p><h1>{{ $page->hero_title }}</h1><div class="hero-copy hero-rich-copy">{!! $page->rendered_hero_intro !!}</div></div></section>
    @php($story = $page->section('story')) @php($philosophy = $page->section('philosophy'))
    <section class="section"><div class="container profile-grid"><div class="feature-image"><img src="{{ $story?->image_url ?: asset('site-assets/images/anowara-portrait.jpg') }}" alt="{{ $story?->image_alt ?: 'Anowara Aman' }}"></div><div class="profile-copy"><p class="section-number">{{ $story?->eyebrow }}</p><h2 class="display mt-9">{{ $story?->heading }}</h2><div class="body-copy mt-10">{!! $story?->rendered_content !!}</div></div></div></section>
    <section class="art-therapy"><div class="container"><div><p class="eyebrow">{{ $philosophy?->eyebrow }}</p><h2 class="display mt-9">{{ $philosophy?->heading }}</h2></div><div class="body-copy">{!! $philosophy?->rendered_content !!}</div></div></section>
    <x-contact-band />
</x-public-layout>

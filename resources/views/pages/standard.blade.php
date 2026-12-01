<x-public-layout :title="$page->title . ' | Aana Creative Therapy'">
    <section class="page-hero"><div class="page-hero-image" @if($page->hero_image_url) style="background-image:url('{{ $page->hero_image_url }}')" @endif></div><div class="container"><p class="eyebrow">{{ $page->hero_eyebrow }}</p><h1>{{ $page->hero_title }}</h1><div class="hero-copy hero-rich-copy">{!! $page->rendered_hero_intro !!}</div></div></section>
    @php($primary = $page->section('primary'))
    <section class="section"><div class="container approach-grid"><div><p class="section-number">{{ $primary?->eyebrow }}</p><h2 class="display mt-9">{{ $primary?->heading }}</h2></div><div class="body-copy">{!! $primary?->rendered_content !!}<a href="{{ $primary?->setting('cta_url', '/contact') }}" class="link-arrow">{{ $primary?->setting('cta_label', 'Start a conversation') }} <i data-lucide="arrow-right"></i></a></div></div></section>
    <x-contact-band />
</x-public-layout>

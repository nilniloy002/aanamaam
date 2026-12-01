<x-public-layout :title="$page->title . ' | Aana Creative Therapy'">
    <section class="contact-shell">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">{{ $page->hero_eyebrow }}</p>
                <h1 class="display mt-9">{{ $page->hero_title }}</h1>
                <div class="body-copy mt-10">
                    {!! $page->rendered_hero_intro !!}
                    <p>This website provides educational information and is not a substitute for individualized mental-health care.</p>
                    <p>
                        <a href="mailto:{{ $siteSettings['contact_email'] ?? '' }}">{{ $siteSettings['contact_email'] ?? '' }}</a><br>
                        <a href="tel:{{ preg_replace('/[^+0-9]/', '', $siteSettings['contact_phone'] ?? '') }}">{{ $siteSettings['contact_phone'] ?? '' }}</a><br>
                        {{ $siteSettings['contact_address'] ?? '' }}
                    </p>
                </div>
            </div>

            <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                @csrf

                @if (session('status'))
                    <div class="status-message">{{ session('status') }}</div>
                @endif

                <label>
                    Name
                    <input name="name" value="{{ old('name') }}" required autocomplete="name">
                    @error('name')<span class="error">{{ $message }}</span>@enderror
                </label>

                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email')<span class="error">{{ $message }}</span>@enderror
                </label>

                <label>
                    Phone <span>(optional)</span>
                    <input name="phone" value="{{ old('phone') }}" autocomplete="tel">
                </label>

                <label>
                    How can I help?
                    <textarea name="message" required>{{ old('message') }}</textarea>
                    @error('message')<span class="error">{{ $message }}</span>@enderror
                </label>

                <input name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <button class="btn-primary" type="submit">Send enquiry <i data-lucide="arrow-right"></i></button>
            </form>
        </div>
    </section>
</x-public-layout>

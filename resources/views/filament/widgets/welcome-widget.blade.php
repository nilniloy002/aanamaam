<x-filament-widgets::widget>
    <x-filament::section>
        <div style="display: grid; grid-template-columns: 88px minmax(0, 1fr) auto; gap: 1.5rem; align-items: center;">
            <div style="display: flex; width: 88px; height: 88px; flex: 0 0 88px; align-items: center; justify-content: center; overflow: hidden; border: 1px solid rgb(219 234 254); border-radius: 1rem; background: rgb(239 246 255); padding: .65rem;">
                <img src="{{ asset('logo-mark.png') }}" alt="Aana Creative Therapy" style="display: block; max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
            </div>

            <div>
                <p style="margin: 0; color: rgb(0 74 120); font-size: .75rem; font-weight: 700; letter-spacing: .12em;">AANA CREATIVE THERAPY</p>
                <h2 style="margin: .35rem 0 0; color: rgb(17 24 39); font-size: 1.5rem; font-weight: 700; line-height: 1.25;">Your website workspace</h2>
                <p style="max-width: 44rem; margin: .55rem 0 0; color: rgb(75 85 99); font-size: .9375rem; line-height: 1.6;">Update content, artwork, menus, and public information from one clear dashboard. Saved changes are reflected on the website immediately.</p>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: .5rem; justify-content: flex-end;">
                <x-filament::button tag="a" :href="$pagesUrl" icon="heroicon-o-document-text">Manage pages</x-filament::button>
                <x-filament::button tag="a" :href="$artworksUrl" color="gray" icon="heroicon-o-paint-brush">Artwork</x-filament::button>
                <x-filament::button tag="a" :href="$siteUrl" color="gray" icon="heroicon-o-arrow-top-right-on-square" target="_blank">View website</x-filament::button>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid rgb(229 231 235);">
            <a href="{{ $pagesUrl }}" style="display: block; border: 1px solid rgb(229 231 235); border-radius: .75rem; background: rgb(249 250 251); padding: 1rem; color: inherit; text-decoration: none;">
                <span style="display: block; color: rgb(17 24 39); font-size: .9375rem; font-weight: 700;">Edit page content</span>
                <span style="display: block; margin-top: .35rem; color: rgb(107 114 128); font-size: .875rem; line-height: 1.45;">Headings, text, images, and SEO.</span>
            </a>
            <a href="{{ $artworksUrl }}" style="display: block; border: 1px solid rgb(229 231 235); border-radius: .75rem; background: rgb(249 250 251); padding: 1rem; color: inherit; text-decoration: none;">
                <span style="display: block; color: rgb(17 24 39); font-size: .9375rem; font-weight: 700;">Update artwork</span>
                <span style="display: block; margin-top: .35rem; color: rgb(107 114 128); font-size: .875rem; line-height: 1.45;">Upload and curate the gallery.</span>
            </a>
            <a href="{{ $settingsUrl }}" style="display: block; border: 1px solid rgb(229 231 235); border-radius: .75rem; background: rgb(249 250 251); padding: 1rem; color: inherit; text-decoration: none;">
                <span style="display: block; color: rgb(17 24 39); font-size: .9375rem; font-weight: 700;">Review site settings</span>
                <span style="display: block; margin-top: .35rem; color: rgb(107 114 128); font-size: .875rem; line-height: 1.45;">Branding, contact, SEO, and analytics.</span>
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

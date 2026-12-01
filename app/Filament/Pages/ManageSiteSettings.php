<?php

namespace App\Filament\Pages;

use App\Filament\Forms\Components\MediaUpload;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected string $view = 'filament.pages.manage-site-settings';

    protected static ?string $slug = 'settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->all();

        $this->form->fill([
            'site_name' => $settings['site_name'] ?? 'Aana Creative Therapy',
            'tagline' => $settings['tagline'] ?? 'Art therapy, mental health & neurodiversity.',
            'brand_logo' => $settings['brand_logo'] ?? 'logo-mark.png',
            'favicon' => $settings['favicon'] ?? null,
            'contact_email' => $settings['contact_email'] ?? null,
            'contact_phone' => $settings['contact_phone'] ?? null,
            'contact_address' => $settings['contact_address'] ?? null,
            'instagram_url' => $settings['instagram_url'] ?? null,
            'facebook_url' => $settings['facebook_url'] ?? null,
            'linkedin_url' => $settings['linkedin_url'] ?? null,
            'youtube_url' => $settings['youtube_url'] ?? null,
            'show_artwork_title' => filter_var($settings['show_artwork_title'] ?? false, FILTER_VALIDATE_BOOL),
            'show_artwork_description' => filter_var($settings['show_artwork_description'] ?? false, FILTER_VALIDATE_BOOL),
            'default_og_title' => $settings['default_og_title'] ?? 'Aana Creative Therapy',
            'default_og_description' => $settings['default_og_description'] ?? 'Art therapy, mental health, and neurodiversity-affirming support.',
            'default_social_image' => $settings['default_social_image'] ?? 'hero-art.jpg',
            'default_seo_description' => $settings['default_seo_description'] ?? null,
            'google_analytics_id' => $settings['google_analytics_id'] ?? null,
            'google_tag_manager_id' => $settings['google_tag_manager_id'] ?? null,
            'meta_pixel_id' => $settings['meta_pixel_id'] ?? null,
            'custom_head_code' => $settings['custom_head_code'] ?? null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Brand identity')
                    ->description('Your logo and name are used throughout the public website.')
                    ->schema([
                        MediaUpload::make('brand_logo')->directory('branding')->helperText('Use a transparent PNG, SVG, or WebP logo.'),
                        MediaUpload::make('favicon')->directory('branding')->helperText('A square icon for browser tabs and bookmarks.'),
                        TextInput::make('site_name')->required()->maxLength(120),
                        TextInput::make('tagline')->maxLength(180),
                    ])->columns(2),
                Section::make('Public contact information')
                    ->description('Shown in the footer and contact page.')
                    ->schema([
                        TextInput::make('contact_email')->email(),
                        TextInput::make('contact_phone')
                            ->inputMode('tel')
                            ->helperText('You may use spaces, brackets, hyphens, and an international + prefix.'),
                        Textarea::make('contact_address')->rows(3)->columnSpanFull(),
                    ])->columns(2),
                Section::make('Social media')
                    ->description('Add only the profiles you want to show publicly.')
                    ->schema([
                        TextInput::make('instagram_url')->url()->prefix('Instagram'),
                        TextInput::make('facebook_url')->url()->prefix('Facebook'),
                        TextInput::make('linkedin_url')->url()->prefix('LinkedIn'),
                        TextInput::make('youtube_url')->url()->prefix('YouTube'),
                    ])->columns(2),
                Section::make('Artwork gallery display')
                    ->description('Choose the information displayed below each artwork on the public My Art page.')
                    ->schema([
                        Toggle::make('show_artwork_title')
                            ->label('Show artwork titles')
                            ->helperText('Disabled by default for a clean image-only gallery.')
                            ->default(false),
                        Toggle::make('show_artwork_description')
                            ->label('Show artwork descriptions')
                            ->helperText('Enable only when you want text beneath the artwork.')
                            ->default(false),
                    ])->columns(2),
                Section::make('Search & sharing')
                    ->description('Default search and share preview information. Individual pages can override these values in their SEO & sharing tab.')
                    ->schema([
                        Textarea::make('default_seo_description')->rows(4)->maxLength(160)->columnSpanFull(),
                        TextInput::make('default_og_title')->label('Default share title')->maxLength(60),
                        Textarea::make('default_og_description')->label('Default share description')->rows(3)->maxLength(160),
                        MediaUpload::make('default_social_image')->label('Default share image')->directory('social')->helperText('Recommended: 1200 × 630 pixels. This image is used when a page has no custom share image.')->columnSpanFull(),
                    ]),
                Section::make('Analytics & integrations')
                    ->description('Optional integrations. Leave a field empty to keep its tracking script disabled.')
                    ->schema([
                        TextInput::make('google_analytics_id')->label('Google Analytics measurement ID')->placeholder('G-XXXXXXXXXX'),
                        TextInput::make('google_tag_manager_id')->label('Google Tag Manager ID')->placeholder('GTM-XXXXXXX'),
                        TextInput::make('meta_pixel_id')->label('Meta Pixel ID')->numeric(),
                        Textarea::make('custom_head_code')->label('Additional head code')->rows(6)->helperText('For a verified third-party script only.')->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($this->definitions() as $key => [$group, $type]) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $data[$key] ?? null, 'type' => $type],
            );
        }

        Notification::make()
            ->title('Website settings saved')
            ->success()
            ->send();
    }

    /** @return array<string, array{string, string}> */
    private function definitions(): array
    {
        return [
            'site_name' => ['general', 'text'], 'tagline' => ['general', 'text'], 'brand_logo' => ['general', 'image'], 'favicon' => ['general', 'image'],
            'contact_email' => ['contact', 'email'], 'contact_phone' => ['contact', 'text'], 'contact_address' => ['contact', 'textarea'],
            'instagram_url' => ['social', 'url'], 'facebook_url' => ['social', 'url'], 'linkedin_url' => ['social', 'url'], 'youtube_url' => ['social', 'url'],
            'show_artwork_title' => ['display', 'boolean'], 'show_artwork_description' => ['display', 'boolean'],
            'default_seo_description' => ['seo', 'textarea'], 'default_og_title' => ['seo', 'text'], 'default_og_description' => ['seo', 'textarea'], 'default_social_image' => ['seo', 'image'],
            'google_analytics_id' => ['tracking', 'text'], 'google_tag_manager_id' => ['tracking', 'text'], 'meta_pixel_id' => ['tracking', 'text'], 'custom_head_code' => ['tracking', 'html'],
        ];
    }
}

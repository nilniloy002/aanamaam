<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'template', 'hero_eyebrow', 'hero_title', 'hero_intro', 'hero_image', 'status', 'published_at', 'seo_title', 'seo_description', 'social_image'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function section(string $type): ?PageSection
    {
        return $this->relationLoaded('sections')
            ? $this->sections->firstWhere('type', $type)
            : $this->sections()->where('type', $type)->first();
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        if (! $this->hero_image) {
            return null;
        }

        return str_starts_with($this->hero_image, 'site-assets/') || str_starts_with($this->hero_image, 'hero-art')
            ? asset($this->hero_image)
            : Storage::disk('public')->url($this->hero_image);
    }

    public function getSocialImageUrlAttribute(): ?string
    {
        if (! $this->social_image) {
            return null;
        }

        return str_starts_with($this->social_image, 'site-assets/') || str_starts_with($this->social_image, 'hero-art')
            ? asset($this->social_image)
            : Storage::disk('public')->url($this->social_image);
    }

    public function getRenderedHeroIntroAttribute(): HtmlString
    {
        $content = $this->hero_intro ?? '';

        return new HtmlString(str_contains($content, '<') ? $content : nl2br(e($content)));
    }
}

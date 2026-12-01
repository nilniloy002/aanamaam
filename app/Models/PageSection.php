<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $fillable = ['page_id', 'type', 'eyebrow', 'heading', 'content', 'image_path', 'image_alt', 'settings', 'sort_order'];

    protected function casts(): array
    {
        return ['settings' => 'array'];
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return str_starts_with($this->image_path, 'site-assets/') || str_starts_with($this->image_path, 'hero-art')
            ? asset($this->image_path)
            : Storage::disk('public')->url($this->image_path);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function getRenderedContentAttribute(): HtmlString
    {
        $content = $this->content ?? '';

        return new HtmlString(str_contains($content, '<') ? $content : nl2br(e($content)));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArtWork extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image_path', 'alt_text', 'category', 'sort_order', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('published_at');
    }

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image_path, 'site-assets/') || str_starts_with($this->image_path, 'hero-art')
            ? asset($this->image_path)
            : Storage::disk('public')->url($this->image_path);
    }
}

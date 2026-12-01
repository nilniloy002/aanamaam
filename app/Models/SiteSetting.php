<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type'];

    public static function value(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("site-setting.{$key}", function () use ($key, $default) {
            return static::query()->where('key', $key)->value('value') ?? $default;
        });
    }

    /**
     * Return a public URL for either a CMS-managed upload or an existing
     * project asset. This lets the settings screen safely migrate branding
     * without breaking the live site while an editor is making changes.
     */
    public static function assetUrl(?string $path, ?string $fallback = null): ?string
    {
        $path ??= $fallback;

        if (blank($path)) {
            return null;
        }

        return Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : asset($path);
    }

    protected static function booted(): void
    {
        static::saved(fn (self $setting) => Cache::forget("site-setting.{$setting->key}"));
        static::deleted(fn (self $setting) => Cache::forget("site-setting.{$setting->key}"));
    }
}

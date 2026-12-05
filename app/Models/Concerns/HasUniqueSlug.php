<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Trait bersama untuk menghasilkan slug unik pada model (Article, Product).
 */
trait HasUniqueSlug
{
    public static function generateUniqueSlug(string $source, ?int $ignoreId = null, string $fallback = 'item'): string
    {
        $base = Str::slug($source) ?: $fallback;
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

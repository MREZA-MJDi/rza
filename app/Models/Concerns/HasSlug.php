<?php

namespace App\Models\Concerns;

/**
 * اسلاگ یونیکد (فارسی هم کار می‌کند؛ Str::slug حروف فارسی را حذف می‌کند).
 */
trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slug ?: $model->title;
            $base = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($source)), '-') ?: 'item';
            $slug = $base;
            $i = 2;
            while (static::where('slug', $slug)->where('id', '!=', $model->id ?? 0)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $model->slug = $slug;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

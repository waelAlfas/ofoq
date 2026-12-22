<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * يولّد slug فريداً من العنوان عند الحفظ إذا تُرك الحقل فارغاً.
 */
trait GeneratesSlug
{
    protected static function bootGeneratesSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug) && filled($model->title)) {
                $model->slug = static::uniqueSlug($model->title, $model->getKey());
            }
        });
    }

    public static function uniqueSlug(string $text, int|string|null $ignoreId = null): string
    {
        $base = Str::slug($text, '-', 'ar') ?: Str::lower(Str::random(8));
        $slug = $base;
        $i = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

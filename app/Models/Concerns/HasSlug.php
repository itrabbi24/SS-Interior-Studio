<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Auto-generates a unique slug from the "title" (or "name") column when one is not supplied. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->title ?? $model->name;
            if (blank($model->slug) && $source) {
                $model->slug = $source;
            }
            if ($model->isDirty('slug')) {
                $base = Str::slug($model->slug) ?: Str::random(8);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

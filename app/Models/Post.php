<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasSlug, HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['title', 'excerpt', 'body', 'meta_title', 'meta_description'];

    protected $guarded = ['id'];

    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime', 'tags' => 'array'];

    protected $appends = ['cover_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_image);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }
}

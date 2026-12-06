<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasSlug, HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['title', 'location', 'excerpt', 'body', 'meta_title', 'meta_description'];

    protected $guarded = ['id'];

    protected $casts = ['is_featured' => 'boolean', 'is_published' => 'boolean', 'completed_at' => 'date:Y-m-d'];

    protected $appends = ['cover_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        // Fall back to the first gallery image when no explicit cover is set.
        return Media::url($this->cover_image ?: $this->images()->value('path'));
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSlug, HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['title', 'excerpt', 'body', 'features', 'meta_title', 'meta_description'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'features' => 'array'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }
}

<?php

namespace App\Models;

use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['eyebrow', 'title', 'subtitle', 'button_text'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }
}

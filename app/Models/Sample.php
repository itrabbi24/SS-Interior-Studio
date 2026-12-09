<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

/** Work sample (room type) or material sample: cover + photo set. See SampleController. */
class Sample extends Model
{
    use HasTranslations;

    public const GROUPS = ['residential', 'office', 'material'];

    protected array $translatable = ['title', 'description'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'images' => 'array'];

    protected $appends = ['cover_url', 'image_urls'];

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_image ?: ($this->images[0] ?? null));
    }

    /** @return list<string> */
    public function getImageUrlsAttribute(): array
    {
        return array_values(array_map(fn ($p) => Media::url($p), $this->images ?? []));
    }
}

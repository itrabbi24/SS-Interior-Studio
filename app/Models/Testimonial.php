<?php

namespace App\Models;

use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['name', 'role', 'quote'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute(): ?string
    {
        return Media::url($this->avatar);
    }
}

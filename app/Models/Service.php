<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSlug;

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'features' => 'array'];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }
}

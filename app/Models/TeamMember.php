<?php

namespace App\Models;

use App\Support\Media;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamMember extends Model
{
    use HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['name', 'designation', 'bio', 'qualifications'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean', 'qualifications' => 'array', 'socials' => 'array'];

    protected $appends = ['photo_url'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(TeamDepartment::class, 'team_department_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return Media::url($this->photo);
    }
}

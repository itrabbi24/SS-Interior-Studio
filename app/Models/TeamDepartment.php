<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamDepartment extends Model
{
    use HasSlug, HasTranslations;

    /** Columns with a Bangla version (translations.bn.*). */
    protected array $translatable = ['name'];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class)->orderBy('sort_order')->orderBy('id');
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class HeroSlideController extends CrudController
{
    protected string $model = HeroSlide::class;

    protected array $imageFields = ['image'];

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'eyebrow' => 'nullable|string|max:120',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:500',
            'image' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:60',
            'button_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}

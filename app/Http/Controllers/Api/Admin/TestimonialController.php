<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;

    protected array $search = ['name', 'quote'];

    protected array $imageFields = ['avatar'];

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'name' => 'required|string|max:120',
            'role' => 'nullable|string|max:150',
            'quote' => 'required|string|max:1500',
            'avatar' => 'nullable|string|max:255',
            'rating' => 'integer|min:1|max:5',
            'is_active' => 'boolean',
        ];
    }
}

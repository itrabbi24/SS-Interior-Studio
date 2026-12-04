<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ServiceController extends CrudController
{
    protected string $model = Service::class;

    protected array $imageFields = ['image'];

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:170',
            'icon' => 'nullable|string|max:60',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'features.*' => 'string|max:200',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:170',
        ];
    }
}

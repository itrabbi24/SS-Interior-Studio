<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProjectCategoryController extends CrudController
{
    protected string $model = ProjectCategory::class;

    protected array $search = ['name'];

    protected array $order = ['sort_order' => 'asc', 'name' => 'asc'];

    protected function query(Request $request): Builder
    {
        return parent::query($request)->withCount('projects');
    }

    protected function rules(Request $request, ?Model $item = null): array
    {
        return ['name' => 'required|string|max:100', 'slug' => 'nullable|string|max:120'];
    }
}

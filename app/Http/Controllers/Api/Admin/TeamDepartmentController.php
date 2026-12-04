<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\TeamDepartment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TeamDepartmentController extends CrudController
{
    protected string $model = TeamDepartment::class;

    protected array $search = ['name'];

    protected array $order = ['sort_order' => 'asc', 'id' => 'asc'];

    protected function query(Request $request): Builder
    {
        return parent::query($request)->withCount('members');
    }

    protected function rules(Request $request, ?Model $item = null): array
    {
        return ['name' => 'required|string|max:100', 'slug' => 'nullable|string|max:120', 'is_active' => 'boolean'];
    }
}

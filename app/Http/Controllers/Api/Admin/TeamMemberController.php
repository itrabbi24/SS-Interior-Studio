<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TeamMemberController extends CrudController
{
    protected string $model = TeamMember::class;

    protected array $with = ['department:id,name'];

    protected array $search = ['name', 'designation'];

    protected array $imageFields = ['photo'];

    protected array $order = ['sort_order' => 'asc', 'id' => 'asc'];

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'team_department_id' => 'nullable|exists:team_departments,id',
            'name' => 'required|string|max:120',
            'designation' => 'nullable|string|max:150',
            'bio' => 'nullable|string|max:2000',
            'qualifications' => 'nullable|array',
            'qualifications.*' => 'string|max:200',
            'photo' => 'nullable|string|max:255',
            'socials' => 'nullable|array',
            'level' => 'nullable|integer|min:1|max:9',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}

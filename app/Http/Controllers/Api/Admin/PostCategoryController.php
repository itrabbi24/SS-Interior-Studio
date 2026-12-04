<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PostCategoryController extends CrudController
{
    protected string $model = PostCategory::class;

    protected array $search = ['name'];

    protected array $order = ['name' => 'asc'];

    protected function query(Request $request): Builder
    {
        return parent::query($request)->withCount('posts');
    }

    protected function rules(Request $request, ?Model $item = null): array
    {
        return ['name' => 'required|string|max:100', 'slug' => 'nullable|string|max:120'];
    }
}

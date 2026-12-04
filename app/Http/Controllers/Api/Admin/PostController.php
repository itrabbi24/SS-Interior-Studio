<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PostController extends CrudController
{
    protected string $model = Post::class;

    protected array $with = ['category:id,name'];

    protected array $imageFields = ['cover_image'];

    protected array $order = ['id' => 'desc'];

    protected bool $paginate = true;

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'post_category_id' => 'nullable|exists:post_categories,id',
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:170',
        ];
    }

    protected function prepare(array $data, ?Model $item = null): array
    {
        if (! empty($data['is_published']) && empty($data['published_at']) && ! $item?->published_at) {
            $data['published_at'] = now();
        }

        return $data;
    }
}

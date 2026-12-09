<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Sample;
use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SampleController extends CrudController
{
    protected string $model = Sample::class;

    protected array $search = ['title', 'description'];

    protected array $imageFields = ['cover_image'];

    protected array $order = ['group' => 'asc', 'sort_order' => 'asc', 'id' => 'asc'];

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'group' => ['required', Rule::in(Sample::GROUPS)],
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|string|max:255',
            'images' => 'nullable|array|max:60',
            'images.*' => 'string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function update(Request $request, $id)
    {
        // Photos removed from the set are deleted from disk.
        $item = Sample::findOrFail($id);
        $old = $item->images ?? [];
        $res = parent::update($request, $id);
        if ($request->has('images')) {
            foreach (array_diff($old, $request->input('images') ?? []) as $path) {
                Media::delete($path);
            }
        }

        return $res;
    }

    protected function beforeDelete(Model $item): void
    {
        foreach ($item->images ?? [] as $path) {
            Media::delete($path);
        }
    }
}

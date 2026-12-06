<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Generic admin CRUD: subclasses declare the model, validation rules, searchable columns,
 * image columns (old files are removed when replaced/deleted) and default ordering.
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected array $with = [];

    protected array $search = ['title'];

    protected array $imageFields = [];

    protected array $order = ['sort_order' => 'asc', 'id' => 'desc'];

    protected bool $paginate = false;

    /** Bangla versions of text columns, sent by the admin forms' "বাংলা" section (models without HasTranslations never get it). */
    protected const TRANSLATION_RULES = ['translations' => 'sometimes|nullable|array', 'translations.bn' => 'nullable|array'];

    abstract protected function rules(Request $request, ?Model $item = null): array;

    protected function query(Request $request): Builder
    {
        $q = $this->model::query()->with($this->with);
        if ($term = $request->query('q')) {
            $q->where(function ($w) use ($term) {
                foreach ($this->search as $col) {
                    $w->orWhere($col, 'like', "%{$term}%");
                }
            });
        }
        foreach ($this->order as $col => $dir) {
            $q->orderBy($col, $dir);
        }

        return $q;
    }

    public function index(Request $request)
    {
        $q = $this->query($request);

        return $this->paginate ? $q->paginate((int) $request->query('per_page', 15)) : $q->get();
    }

    public function show($id)
    {
        return $this->model::with($this->with)->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request) + self::TRANSLATION_RULES);
        $item = $this->model::create($this->prepare($data));
        $this->afterSave($item, $request);

        return response()->json($item->fresh($this->with), 201);
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $data = $request->validate($this->rules($request, $item) + self::TRANSLATION_RULES);
        foreach ($this->imageFields as $f) {
            if (array_key_exists($f, $data) && $item->{$f} && $item->{$f} !== $data[$f]) {
                Media::delete($item->{$f});
            }
        }
        $item->update($this->prepare($data, $item));
        $this->afterSave($item, $request);

        return $item->fresh($this->with);
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);
        $this->beforeDelete($item);
        foreach ($this->imageFields as $f) {
            Media::delete($item->{$f});
        }
        $item->delete();

        return response()->noContent();
    }

    /** Body: { ids: [3,1,2] } — saves sort_order in that order. */
    public function reorder(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'];
        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $id) {
                $this->model::whereKey($id)->update(['sort_order' => $i + 1]);
            }
        });

        return response()->noContent();
    }

    protected function prepare(array $data, ?Model $item = null): array
    {
        return $data;
    }

    protected function afterSave(Model $item, Request $request): void {}

    protected function beforeDelete(Model $item): void {}
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Portfolio projects + their photo galleries (bulk upload, captions, drag reorder, set cover). */
class ProjectController extends CrudController
{
    protected string $model = Project::class;

    protected array $with = ['category:id,name'];

    // cover_image points at one of the gallery photos, so it must NOT be auto-deleted when the cover changes.
    protected array $imageFields = [];

    protected bool $paginate = true;

    protected function query(Request $request): Builder
    {
        return parent::query($request)->withCount('images')
            ->when($request->query('category'), fn ($q, $c) => $q->where('project_category_id', $c));
    }

    public function show($id)
    {
        return Project::with(['category:id,name', 'images'])->findOrFail($id);
    }

    protected function rules(Request $request, ?Model $item = null): array
    {
        return [
            'project_category_id' => 'nullable|exists:project_categories,id',
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'client' => 'nullable|string|max:150',
            'location' => 'nullable|string|max:150',
            'area' => 'nullable|string|max:60',
            'architect' => 'nullable|string|max:150',
            'completed_at' => 'nullable|date',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'gallery_layout' => 'in:masonry,grid,carousel',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:170',
        ];
    }

    protected function beforeDelete(Model $item): void
    {
        foreach ($item->images as $img) {
            Media::delete($img->path);
        }
    }

    public function uploadImages(Request $request, Project $project)
    {
        $request->validate(['images' => 'required|array|max:30', 'images.*' => 'image|max:15360']);
        $next = (int) $project->images()->max('sort_order');
        $created = [];
        foreach ($request->file('images') as $file) {
            $stored = Media::store($file, 'projects');
            $created[] = $project->images()->create($stored + ['sort_order' => ++$next]);
        }
        if (! $project->cover_image && $created) {
            $project->update(['cover_image' => $created[0]->path]);
        }

        return response()->json($created, 201);
    }

    public function updateImage(Request $request, Project $project, ProjectImage $image)
    {
        abort_unless($image->project_id === $project->id, 404);
        $image->update($request->validate(['caption' => 'nullable|string|max:200']));

        return $image;
    }

    public function deleteImage(Project $project, ProjectImage $image)
    {
        abort_unless($image->project_id === $project->id, 404);
        if ($project->cover_image === $image->path) {
            $project->update(['cover_image' => null]);
        }
        Media::delete($image->path);
        $image->delete();

        return response()->noContent();
    }

    public function reorderImages(Request $request, Project $project)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'];
        DB::transaction(fn () => collect($ids)->each(fn ($id, $i) => $project->images()->whereKey($id)->update(['sort_order' => $i + 1])));

        return response()->noContent();
    }
}

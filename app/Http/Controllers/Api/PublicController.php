<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Models\Sample;
use App\Models\Service;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

/** Read-only JSON API consumed by the public Vue SPA. */
class PublicController extends Controller
{
    public function site()
    {
        return [
            'settings' => SiteSettings::public(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(['id', 'title', 'slug', 'icon', 'translations']),
        ];
    }

    public function home()
    {
        return [
            'slides' => HeroSlide::where('is_active', true)->orderBy('sort_order')->get(),
            // Photo strip: recent gallery photos from published projects.
            'gallery' => ProjectImage::whereIn('project_id', Project::published()->select('id'))
                ->latest('id')->limit(12)->get(['id', 'path', 'project_id']),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'projects' => Project::published()->with('category:id,name,slug,translations')
                ->orderByDesc('is_featured')->orderBy('sort_order')->latest('id')->take(8)->get(),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
            'team' => TeamMember::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->take(4)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
        ];
    }

    /** Work samples (?group=work → residential + office) or material samples (?group=material). Only rows with photos. */
    public function samples(Request $request)
    {
        $groups = $request->query('group') === 'material' ? ['material'] : ['residential', 'office'];

        return Sample::where('is_active', true)->whereIn('group', $groups)
            ->where(fn ($q) => $q->whereNotNull('cover_image')->orWhereJsonLength('images', '>', 0))
            ->orderBy('sort_order')->orderBy('id')->get();
    }

    public function services()
    {
        return Service::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function service(string $slug)
    {
        $service = Service::where('is_active', true)->where('slug', $slug)->firstOrFail();

        return [
            'service' => $service,
            'others' => Service::where('is_active', true)->whereKeyNot($service->id)->orderBy('sort_order')->get(['id', 'title', 'slug', 'icon', 'translations']),
        ];
    }

    public function projects(Request $request)
    {
        $q = Project::published()->with('category:id,name,slug,translations')->withCount('images')
            ->orderByDesc('is_featured')->orderBy('sort_order')->latest('id');
        if ($cat = $request->query('category')) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $cat));
        }

        return [
            'categories' => ProjectCategory::whereHas('projects', fn ($p) => $p->published())->orderBy('sort_order')->get(),
            'projects' => $q->paginate((int) $request->query('per_page', 12)),
        ];
    }

    public function project(string $slug)
    {
        $project = Project::published()->with(['category:id,name,slug,translations', 'images'])
            ->where(fn ($q) => $q->where('slug', $slug)->orWhere('legacy_id', is_numeric($slug) ? (int) $slug : -1))
            ->firstOrFail();

        $related = Project::published()->whereKeyNot($project->id)
            ->when($project->project_category_id, fn ($q) => $q->orderByRaw('project_category_id = ? desc', [$project->project_category_id]))
            ->latest('id')->take(3)->get();

        return ['project' => $project, 'related' => $related];
    }

    public function team()
    {
        return TeamDepartment::where('is_active', true)->orderBy('sort_order')
            ->with(['members' => fn ($q) => $q->where('is_active', true)])->get()
            ->filter(fn ($d) => $d->members->isNotEmpty())->values();
    }

    public function posts(Request $request)
    {
        $q = Post::published()->with('category:id,name,slug,translations')->latest('published_at');
        if ($cat = $request->query('category')) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $cat));
        }

        return [
            'categories' => PostCategory::whereHas('posts', fn ($p) => $p->published())->get(),
            'posts' => $q->paginate(9),
        ];
    }

    public function post(string $slug)
    {
        $post = Post::published()->with('category:id,name,slug,translations')->where('slug', $slug)->firstOrFail();

        return [
            'post' => $post,
            'related' => Post::published()->whereKeyNot($post->id)->latest('published_at')->take(3)->get(),
        ];
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'nullable|email|max:150|required_without:phone',
            'phone' => 'nullable|string|max:30|required_without:email',
            'service' => 'nullable|string|max:120',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
            'website' => 'prohibited', // honeypot: bots fill hidden fields
        ], [
            'email.required_without' => __('Please give us a phone number or an email so we can reply.'),
            'phone.required_without' => __('Please give us a phone number or an email so we can reply.'),
            'website.prohibited' => __('Your message could not be sent.'),
        ]);
        ContactMessage::create($data + ['ip' => $request->ip()]);

        return response()->json(['message' => __('Thank you! We will get back to you shortly.')], 201);
    }
}

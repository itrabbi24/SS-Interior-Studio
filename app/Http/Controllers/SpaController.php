<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Serves the single SPA shell but resolves <title>, description, canonical, Open Graph & JSON-LD
 * on the server per URL, so crawlers and social link previews see real content without running JS.
 */
class SpaController extends Controller
{
    public function __invoke(Request $request, ?string $any = null)
    {
        $s = SiteSettings::localized();
        $path = trim($request->path(), '/');
        $segments = $path === '' ? [] : explode('/', $path);
        $site = $s['general']['site_name'];

        $meta = [
            'title' => $s['seo']['title'],
            'description' => $s['seo']['description'],
            'image' => $s['seo']['og_image_url'] ?: url('/brand/og-default.jpg'),
            'type' => 'website',
            'robots' => 'index,follow',
            'status' => 200,
            'schema' => null,
        ];
        $page = fn (string $t, ?string $d = null) => array_merge($meta, ['title' => "$t | $site"] + ($d ? ['description' => $d] : []));

        switch ($segments[0] ?? '') {
            case '':
                break;
            case 'admin':
                $meta = array_merge($page(__('Admin')), ['robots' => 'noindex,nofollow']);
                break;
            case 'services':
                if (isset($segments[1])) {
                    $sv = Service::where('is_active', true)->where('slug', $segments[1])->first();
                    $meta = $sv ? array_merge($page($sv->tr('meta_title') ?: $sv->tr('title'), $sv->tr('meta_description') ?: $sv->tr('excerpt')), ['image' => $sv->image_url ?: $meta['image']]) : $this->notFound($page);
                } else {
                    $meta = $page(__('Interior Design Services'), __('Residential, office, restaurant, showroom and commercial interior design, 3D visualisation and turnkey fit-out in Dhaka.'));
                }
                break;
            case 'portfolio':
                if (isset($segments[1])) {
                    $p = Project::published()->where('slug', $segments[1])->first();
                    if (! $p && is_numeric($segments[1]) && ($legacy = Project::published()->where('legacy_id', $segments[1])->first())) {
                        return redirect('/portfolio/'.$legacy->slug, 301);
                    }
                    $meta = $p ? array_merge($page($p->tr('meta_title') ?: $p->tr('title'), $p->tr('meta_description') ?: ($p->tr('excerpt') ?: Str::limit(strip_tags((string) $p->tr('body')), 160))), ['image' => $p->cover_url ?: $meta['image'], 'type' => 'article']) : $this->notFound($page);
                } else {
                    $meta = $page(__('Portfolio'), __('Explore completed residential, office, restaurant, rooftop and showroom interior projects by SS Interior Studio.'));
                }
                break;
            case 'team':
                $meta = $page(__('Our Team'), __('Meet the architects, engineers and craftsmen behind SS Interior Studio.'));
                break;
            case 'blog':
                if (isset($segments[1])) {
                    $post = Post::published()->where('slug', $segments[1])->first();
                    $meta = $post ? array_merge($page($post->tr('meta_title') ?: $post->tr('title'), $post->tr('meta_description') ?: ($post->tr('excerpt') ?: Str::limit(strip_tags((string) $post->tr('body')), 160))), ['image' => $post->cover_url ?: $meta['image'], 'type' => 'article']) : $this->notFound($page);
                } else {
                    $meta = $page(__('Journal'), __('Interior design ideas, project stories and tips from SS Interior Studio.'));
                }
                break;
            case 'work-samples':
                $meta = $page(__('Work Samples'), __('Kitchen cabinets, TV units, bedrooms, dining, washrooms, balconies and office interiors — sample work by SS Interior Studio.'));
                break;
            case 'materials':
                $meta = $page(__('Material Samples'), __('Laminates, veneers, tiles, fabrics and hardware we use in our interiors.'));
                break;
            case 'contact-us':
                $meta = $page(__('Contact Us'), __('Book a consultation with SS Interior Studio — call :phone or visit us at :address.', ['phone' => $s['contact']['phone'], 'address' => $s['contact']['address']]));
                break;
            default:
                $meta = $this->notFound($page);
        }

        $meta['canonical'] = url($path);
        $meta['image'] = Str::startsWith($meta['image'], 'http') ? $meta['image'] : url($meta['image']);
        $meta['schema'] = [
            '@context' => 'https://schema.org',
            '@type' => 'InteriorDesigner',
            'name' => $site,
            'url' => url('/'),
            'logo' => url($s['general']['logo_url'] ?? '/brand/logo.webp'),
            'image' => $meta['image'],
            'telephone' => $s['contact']['phone'],
            'email' => $s['contact']['email'],
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => $s['contact']['address'], 'addressLocality' => 'Dhaka', 'addressCountry' => 'BD'],
            'sameAs' => array_values(array_filter($s['social'])),
        ];

        // Home: first hero photo is preloaded and handed to the SPA so a design image shows the moment the page opens
        // (client request 2026-12-09) instead of waiting for the /api/home call.
        $hero = null;
        if ($path === '') {
            $hero = HeroSlide::where('is_active', true)->whereNotNull('image')->orderBy('sort_order')->first()?->image_url
                ?: Project::published()->whereNotNull('cover_image')->orderByDesc('is_featured')->orderBy('sort_order')->latest('id')->first()?->cover_url;
        }

        return response()->view('app', ['meta' => $meta, 'settings' => $s, 'hero' => $hero], $meta['status']);
    }

    private function notFound(callable $page): array
    {
        return array_merge($page(__('Page not found')), ['robots' => 'noindex', 'status' => 404]);
    }
}

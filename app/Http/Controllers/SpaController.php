<?php

namespace App\Http\Controllers;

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
        $s = SiteSettings::all();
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
                $meta = array_merge($page('Admin'), ['robots' => 'noindex,nofollow']);
                break;
            case 'services':
                if (isset($segments[1])) {
                    $sv = Service::where('is_active', true)->where('slug', $segments[1])->first();
                    $meta = $sv ? array_merge($page($sv->meta_title ?: $sv->title, $sv->meta_description ?: $sv->excerpt), ['image' => $sv->image_url ?: $meta['image']]) : $this->notFound($page);
                } else {
                    $meta = $page('Interior Design Services', 'Residential, office, restaurant, showroom and commercial interior design, 3D visualisation and turnkey fit-out in Dhaka.');
                }
                break;
            case 'portfolio':
                if (isset($segments[1])) {
                    $p = Project::published()->where('slug', $segments[1])->first();
                    if (! $p && is_numeric($segments[1]) && ($legacy = Project::published()->where('legacy_id', $segments[1])->first())) {
                        return redirect('/portfolio/'.$legacy->slug, 301);
                    }
                    $meta = $p ? array_merge($page($p->meta_title ?: $p->title, $p->meta_description ?: ($p->excerpt ?: Str::limit(strip_tags((string) $p->body), 160))), ['image' => $p->cover_url ?: $meta['image'], 'type' => 'article']) : $this->notFound($page);
                } else {
                    $meta = $page('Portfolio', 'Explore completed residential, office, restaurant, rooftop and showroom interior projects by SS Interior Studio.');
                }
                break;
            case 'team':
                $meta = $page('Our Team', 'Meet the architects, engineers and craftsmen behind SS Interior Studio.');
                break;
            case 'blog':
                if (isset($segments[1])) {
                    $post = Post::published()->where('slug', $segments[1])->first();
                    $meta = $post ? array_merge($page($post->meta_title ?: $post->title, $post->meta_description ?: ($post->excerpt ?: Str::limit(strip_tags((string) $post->body), 160))), ['image' => $post->cover_url ?: $meta['image'], 'type' => 'article']) : $this->notFound($page);
                } else {
                    $meta = $page('Journal', 'Interior design ideas, project stories and tips from SS Interior Studio.');
                }
                break;
            case 'contact-us':
                $meta = $page('Contact Us', 'Book a consultation with SS Interior Studio — call '.$s['contact']['phone'].' or visit us at '.$s['contact']['address'].'.');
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

        return response()->view('app', ['meta' => $meta, 'settings' => $s], $meta['status']);
    }

    private function notFound(callable $page): array
    {
        return array_merge($page('Page not found'), ['robots' => 'noindex', 'status' => 404]);
    }
}

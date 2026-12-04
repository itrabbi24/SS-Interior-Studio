<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect(['/', '/services', '/portfolio', '/team', '/blog', '/contact-us'])
            ->map(fn ($u) => ['loc' => url($u), 'lastmod' => null]);

        Service::where('is_active', true)->get(['slug', 'updated_at'])->each(fn ($m) => $urls->push(['loc' => url('services/'.$m->slug), 'lastmod' => $m->updated_at]));
        Project::published()->get(['slug', 'updated_at'])->each(fn ($m) => $urls->push(['loc' => url('portfolio/'.$m->slug), 'lastmod' => $m->updated_at]));
        Post::published()->get(['slug', 'updated_at'])->each(fn ($m) => $urls->push(['loc' => url('blog/'.$m->slug), 'lastmod' => $m->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '').'</url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /api\n\nSitemap: ".url('sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}

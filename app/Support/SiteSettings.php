<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Grouped site settings (one DB row per group, JSON value) merged over sane defaults.
 * Everything the client may want to change without a developer lives here.
 */
class SiteSettings
{
    public const CACHE_KEY = 'site_settings';

    /** Image keys per group, resolved to *_url on read. */
    public const IMAGE_KEYS = [
        'general' => ['logo', 'logo_dark', 'favicon'],
        'seo' => ['og_image'],
        'home' => ['about_image', 'cta_image'],
    ];

    public static function defaults(): array
    {
        return [
            'general' => [
                'site_name' => 'SS Interior Studio',
                'tagline' => 'Interior architecture & build, Dhaka',
                'logo' => '/brand/logo.webp',
                'logo_dark' => '/brand/logo-dark.webp',
                'favicon' => '/favicon.png',
                'founded_year' => 2019,
            ],
            'contact' => [
                'phone' => '01949405772',
                'phone_alt' => '',
                'whatsapp' => '8801949405772',
                'email' => 'ssinterior2233@gmail.com',
                'address' => '17/30, Shershahsuri Road, Mohammadpur, Dhaka-1207',
                'map_embed' => 'https://www.google.com/maps?q=Shershahsuri+Road+Mohammadpur+Dhaka&output=embed',
                'hours' => [
                    ['day' => 'Monday – Friday', 'time' => '9:00 AM – 5:00 PM'],
                    ['day' => 'Saturday', 'time' => '10:00 AM – 6:00 PM'],
                    ['day' => 'Sunday', 'time' => 'Closed'],
                ],
            ],
            'social' => [
                'facebook' => 'https://www.facebook.com/profile.php?id=100040721897212',
                'instagram' => '',
                'linkedin' => '',
                'youtube' => '',
                'pinterest' => '',
            ],
            'seo' => [
                'title' => 'SS Interior Studio — Interior Design & Build in Dhaka',
                'description' => 'SS Interior Studio designs and builds residential, office, restaurant and commercial interiors across Dhaka, Bangladesh — from concept and 3D layout to turnkey delivery.',
                'keywords' => 'interior design Dhaka, interior designer Bangladesh, office interior, residential interior, restaurant interior, 3D interior design, SS Interior',
                'og_image' => null,
                'google_analytics_id' => '',
                'google_site_verification' => '',
                'facebook_pixel_id' => '',
            ],
            'home' => [
                'hero_title' => 'Rooms with *character*, built to be lived in.',
                'hero_text' => 'An architecture-led interior studio in Dhaka. We plan, draw and build homes, workplaces and hospitality spaces — with our own engineers and craftsmen on every site.',
                'about_eyebrow' => 'The studio',
                'about_title' => 'One team from the *first sketch* to the last screw.',
                'about_text' => 'Architects, structural, civil and mechanical engineers, project managers and master craftsmen work under one roof. That means one budget, one schedule and one team accountable for the result — no hand-offs, no surprises.',
                'about_image' => null,
                'about_points' => ['Architects & engineers in-house', 'Own carpentry, paint & MEP crews', 'Fixed budgets, shared timelines', 'Site supervision every day'],
                'stats' => [
                    ['value' => '2019', 'label' => 'Studio founded'],
                    ['value' => '250+', 'label' => 'Spaces delivered'],
                    ['value' => '420+', 'label' => 'Clients served'],
                    ['value' => '25+', 'label' => 'People in the team'],
                ],
                'process_title' => 'How a project *unfolds*',
                'process' => [
                    ['title' => 'Listen', 'text' => 'A site visit and an honest conversation about how you live or work, what you need and what you can spend.'],
                    ['title' => 'Draw', 'text' => 'Space plans, 2D drawings and 3D views so every decision is made on paper before anything is built.'],
                    ['title' => 'Build', 'text' => 'Our engineers and craftsmen execute on a shared schedule with daily supervision and clear reporting.'],
                    ['title' => 'Hand over', 'text' => 'A walkthrough, a closed snag list and a space that is ready to use from day one.'],
                ],
                'cta_title' => 'Got a space? Let’s *talk* about it.',
                'cta_text' => 'Free first consultation — at our studio or on your site.',
                'cta_image' => null,
            ],
            'appearance' => [
                'primary_color' => '#1f4d47',     // buttons, links, highlights
                'accent_color' => '#c49a5a',      // clay accent: dots, small labels, highlights
                'light_bg' => '#faf7f2',          // soft off-white page background in light mode
                'dark_bg' => '#0e1716',           // page background in dark mode
                'heading_font' => 'classic',       // modern (Inter Tight + serif italics) | serif (Instrument Serif) | classic (Fraunces)
                'default_theme' => 'system',      // system | light | dark
                'team_layout' => 'cards',         // cards | grid | minimal | circle
                'portfolio_layout' => 'masonry',  // masonry | grid
                'show_testimonials' => true,
                'show_blog_on_home' => true,
            ],
            'footer' => [
                'about' => 'Interior design, architecture and turnkey fit-out for homes and businesses in Dhaka.',
                'copyright' => '© {year} SS Interior Studio. All rights reserved.',
                'credit_text' => 'Developed by RotexIT',
                'credit_url' => 'https://rotexit.com',
            ],
        ];
    }

    public static function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $stored = Setting::pluck('value', 'key')->all();
            $out = [];
            foreach (self::defaults() as $group => $defaults) {
                $out[$group] = array_merge($defaults, is_array($stored[$group] ?? null) ? $stored[$group] : []);
                foreach (self::IMAGE_KEYS[$group] ?? [] as $k) {
                    $out[$group][$k.'_url'] = Media::url($out[$group][$k] ?? null);
                }
            }

            return $out;
        });
    }

    public static function get(string $path, $default = null)
    {
        return data_get(self::all(), $path, $default);
    }

    public static function put(string $group, array $values): void
    {
        $values = array_intersect_key($values, self::defaults()[$group]);
        $current = Setting::firstOrNew(['key' => $group]);
        $current->value = array_merge(is_array($current->value) ? $current->value : [], $values);
        $current->save();
        Cache::forget(self::CACHE_KEY);
    }

    /** Settings safe to expose publicly (no tracking ids leaking is fine; they are public anyway). */
    public static function public(): array
    {
        return self::all();
    }
}

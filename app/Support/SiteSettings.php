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
                'tagline' => 'Fusing creativity with design',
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
                'about_eyebrow' => 'About the studio',
                'about_title' => 'We design thoughtful, livable spaces.',
                'about_text' => 'SS Interior Studio is a Dhaka-based team of architects, engineers and craftsmen. We turn homes, offices, restaurants and showrooms into spaces that work beautifully every day — planned in detail, built by our own crews, delivered on time.',
                'about_image' => null,
                'about_points' => ['In-house architects & engineers', 'Own carpentry & finishing teams', 'Transparent budgets & timelines', 'Warranty on workmanship'],
                'stats' => [
                    ['value' => '7+', 'label' => 'Years of practice'],
                    ['value' => '250+', 'label' => 'Projects delivered'],
                    ['value' => '420+', 'label' => 'Happy clients'],
                    ['value' => '25+', 'label' => 'Specialists in-house'],
                ],
                'process_title' => 'From first meeting to final handover',
                'process' => [
                    ['title' => 'Meet the designer', 'text' => 'We visit your space, listen to how you live or work, and agree on scope and budget.'],
                    ['title' => 'Concept & 3D layout', 'text' => '2D plans and photoreal 3D views let you see every corner before work begins.'],
                    ['title' => 'Build & craft', 'text' => 'Our own engineers, carpenters and finishing crews execute on a clear schedule.'],
                    ['title' => 'Smooth delivery', 'text' => 'A detailed walkthrough, snag list closed, and your space handed over ready to use.'],
                ],
                'cta_title' => 'Have a space in mind? Let’s design it together.',
                'cta_text' => 'Book a free consultation with our design team — in studio or at your site.',
                'cta_image' => null,
            ],
            'appearance' => [
                'primary_color' => '#3b55a6',     // buttons, links, highlights
                'accent_color' => '#a8844f',      // small headings, icons, dividers
                'light_bg' => '#f7f5f2',          // page background in light mode
                'dark_bg' => '#0e0f12',           // page background in dark mode
                'heading_font' => 'serif',        // serif (Fraunces) | sans (Inter)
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

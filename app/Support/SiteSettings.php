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

    /** Settings text that has a Bangla version (Admin → Settings → বাংলা). Lists are overlaid item by item. */
    public const TRANSLATABLE = [
        'general' => ['site_name', 'tagline'],
        'contact' => ['address', 'hours'],
        'seo' => ['title', 'description'],
        'home' => ['hero_title', 'hero_text', 'about_eyebrow', 'about_title', 'about_text', 'about_points', 'stats',
            'process_title', 'process_intro', 'process', 'cta_title', 'cta_text', 'why_title', 'why_items', 'faq'],
        'footer' => ['about', 'copyright'], // 'credit_text' removed: developer credit is fixed, not editable
    ];

    /** Image keys per group, resolved to *_url on read. */
    public const IMAGE_KEYS = [
        'general' => ['logo', 'logo_dark', 'favicon'],
        'seo' => ['og_image'],
        'home' => ['about_image', 'cta_image'],
    ];

    /** Default "Our working process" steps (client copy, 2026-12-09). Also used by ProcessStepsSeeder. */
    public const PROCESS_STEPS = [
        ['title' => 'First Meeting', 'text' => "Welcome each other — consultation and questionnaire.
We clearly identify your needs and purposes."],
        ['title' => 'Beginning Phase', 'text' => "Space measurement & analysis.
Effective solutions are discussed at this time and we identify what to incorporate into the design."],
        ['title' => 'Design Proposal', 'text' => '2D design with suggestions to work within the environment, lighting solutions and enhancements to the final layout. 3D renderings of key areas give you a real feel of the new spaces. The presentation includes a personalised design proposal with a sample board and budgetary costs.'],
        ['title' => 'Planning Phase', 'text' => 'Quotation for the implementation of the project, with detailed working drawings — architectural, structural, electrical, plumbing and fire design where needed.'],
        ['title' => 'Construction', 'text' => 'Materials procurement and supply, workforce and supervisor team set-up. Each phase of construction is monitored, keeping you informed and up to date at all times.'],
        ['title' => 'Delivery & After Service', 'text' => 'We complete and hand over the finished project with 100% satisfaction. Free service within a specified time, and long-term service on a cost-to-cost basis.'],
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
                'enable_bangla' => false, // EN/BN language switch on site + admin (English is always the default)
            ],
            'contact' => [
                'phone' => '01949405772',
                'phone_alt' => '',
                'whatsapp' => '8801949405772',
                'email' => 'ssinterior2233@gmail.com',
                'address' => '17/30, Shershahsuri Road, Mohammadpur, Dhaka-1207',
                // client 2026-12-12: Dhaka Wheels, Bosila Rd, Mohammadpur (maps.app.goo.gl/ojKGSXJGVCD3bZc69). Old: Shershahsuri Road.
                'map_link' => 'https://maps.app.goo.gl/ojKGSXJGVCD3bZc69', // "Get directions" button on Contact page
                'map_embed' => 'https://www.google.com/maps?q=P9X3%2B944+Bosila+Rd,+Mohammadpur,+Dhaka&output=embed',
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
                'process_title' => 'Our working *process*',
                'process_intro' => 'We’ve distilled our interior design process into 6 steps — the same steps we follow on every single project, from the first meeting to after-service.',
                // 6 steps from the client's brief (2026-12-09). Old 4-step defaults: Listen / Draw / Build / Hand over.
                'process' => self::PROCESS_STEPS,
                'cta_title' => 'Got a space? Let’s *talk* about it.',
                'cta_text' => 'Free first consultation — at our studio or on your site.',
                'cta_image' => null,
                // Home page blocks: order + on/off, managed in Admin -> Settings -> Home.
                'sections' => [
                    ['key' => 'about', 'label' => 'About the studio', 'enabled' => true],
                    ['key' => 'services', 'label' => 'Services', 'enabled' => true],
                    ['key' => 'why', 'label' => 'Why choose us', 'enabled' => true],
                    ['key' => 'projects', 'label' => 'Projects', 'enabled' => true],
                    ['key' => 'process', 'label' => 'How we work', 'enabled' => true],
                    ['key' => 'stats', 'label' => 'Numbers', 'enabled' => true],
                    ['key' => 'gallery', 'label' => 'Photo gallery strip', 'enabled' => true],
                    ['key' => 'testimonials', 'label' => 'Testimonials', 'enabled' => true],
                    ['key' => 'team', 'label' => 'Team', 'enabled' => true],
                    ['key' => 'faq', 'label' => 'FAQ', 'enabled' => true],
                    ['key' => 'blog', 'label' => 'Blog', 'enabled' => true],
                ],
                'why_title' => 'Why clients *choose us*',
                'why_items' => [
                    ['icon' => 'compass', 'title' => 'Design + build, one team', 'text' => 'No juggling contractors — our architects and craftsmen work together from day one.'],
                    ['icon' => 'ruler', 'title' => 'Clear budget upfront', 'text' => 'Itemised quotations before work starts, so there are no surprise costs later.'],
                    ['icon' => 'layers', 'title' => '3D before we build', 'text' => 'See your room in realistic 3D and approve every finish before anything is made.'],
                    ['icon' => 'hammer', 'title' => 'Own workshop & crews', 'text' => 'Carpentry, paint and MEP by our own people — quality we can stand behind.'],
                    ['icon' => 'building', 'title' => 'Daily site supervision', 'text' => 'An engineer on site every day and regular progress updates on your phone.'],
                    ['icon' => 'sparkles', 'title' => 'After-handover support', 'text' => 'We stay reachable after the keys are handed over, for fixes and adjustments.'],
                ],
                'faq' => [
                    ['q' => 'How much does an interior project cost?', 'a' => 'It depends on size, materials and scope. After a free site visit we share an itemised quotation so you can decide with clear numbers.'],
                    ['q' => 'How long does a typical project take?', 'a' => 'A single apartment usually takes 6–10 weeks from approved design to handover; offices and restaurants depend on area and complexity.'],
                    ['q' => 'Do you show the design before starting work?', 'a' => 'Yes. You get 2D plans and 3D views, and we start building only after you approve them.'],
                    ['q' => 'Do you work outside Dhaka?', 'a' => 'Yes, we take projects across Bangladesh. Contact us with your location and requirements.'],
                    ['q' => 'Is the first consultation really free?', 'a' => 'Yes — a first meeting at our studio or on your site costs nothing and carries no obligation.'],
                ],
            ],
            'appearance' => [
                'primary_color' => '#1f4d47',     // buttons, links, highlights
                'accent_color' => '#c49a5a',      // clay accent: dots, small labels, highlights
                'light_bg' => '#faf7f2',          // soft off-white page background in light mode
                'dark_bg' => '#0e1716',           // page background in dark mode
                'heading_font' => 'classic',       // modern (Inter Tight + serif italics) | serif (Instrument Serif) | classic (Fraunces)
                'default_theme' => 'system',      // system | light | dark
                'team_layout' => 'spotlight',     // card style: spotlight | cards | overlay | grid | circle | minimal
                'team_template' => 'grouped',     // page arrangement: grouped (by department) | pyramid (by level) | table (flat list)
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

    /** Stored Bangla (etc.) overrides: ['bn' => ['home' => ['hero_title' => '…']]]. */
    public static function translations(): array
    {
        $v = Setting::where('key', 'translations')->value('value');

        return is_array($v) ? $v : [];
    }

    public static function putTranslations(string $locale, array $values): void
    {
        $clean = [];
        foreach (self::TRANSLATABLE as $group => $keys) {
            $clean[$group] = array_intersect_key($values[$group] ?? [], array_flip($keys));
        }
        $row = Setting::firstOrNew(['key' => 'translations']);
        $row->value = array_merge(is_array($row->value) ? $row->value : [], [$locale => $clean]);
        $row->save();
        self::flush();
    }

    /** All settings with the given locale's text laid over the English (blank → English). */
    public static function localized(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        if ($locale === 'en') {
            return self::all();
        }

        return Cache::rememberForever(self::CACHE_KEY.'_'.$locale, function () use ($locale) {
            $out = self::all();
            foreach (self::translations()[$locale] ?? [] as $group => $values) {
                foreach ($values as $k => $v) {
                    if (array_key_exists($k, $out[$group] ?? [])) {
                        $out[$group][$k] = self::overlay($out[$group][$k], $v);
                    }
                }
            }

            return $out;
        });
    }

    private static function overlay($base, $tr)
    {
        if (is_array($base) && is_array($tr)) {
            foreach ($tr as $k => $v) {
                if (array_key_exists($k, $base)) {
                    $base[$k] = self::overlay($base[$k], $v);
                }
            }

            return $base;
        }

        return is_string($tr) && trim($tr) !== '' ? $tr : $base;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        foreach (Locale::SUPPORTED as $l) {
            Cache::forget(self::CACHE_KEY.'_'.$l);
        }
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
        self::flush();
    }

    /** Settings safe to expose publicly (no tracking ids leaking is fine; they are public anyway). */
    public static function public(): array
    {
        return self::localized();
    }
}

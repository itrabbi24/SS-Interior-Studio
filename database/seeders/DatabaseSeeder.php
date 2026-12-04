<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\TeamDepartment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Base content for a fresh install. Real projects/team are imported from the old site by LegacyImportSeeder
 * (runs automatically when LEGACY_DB_DATABASE is set).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD') ?: Str::password(16);
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ssinteriorstudio.com')],
            ['name' => env('ADMIN_NAME', 'SS Interior Admin'), 'password' => $password],
        );
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Generated admin password: {$password}  (change it from Admin → Profile)");
        }

        $services = [
            ['Residential Interior', 'home', 'Apartments, duplexes and family homes planned around how you actually live — storage, light and flow first, then the finishes you love.', ['Space planning & furniture layout', 'Custom kitchens & wardrobes', 'False ceiling & lighting design', 'Turnkey execution & handover']],
            ['Office & Corporate Interior', 'briefcase', 'Workplaces that reflect your brand and help teams focus — from compact start-up suites to multi-floor corporate offices and buying houses.', ['Workstation & meeting-room planning', 'Brand-led reception design', 'Acoustic & lighting solutions', 'Phased fit-out with minimal downtime']],
            ['Restaurant & Café', 'utensils', 'Dining spaces with atmosphere — rooftop cafés, restaurants and lounges designed for guest experience and efficient service.', ['Concept & mood development', 'Kitchen & service flow', 'Ambient & feature lighting', 'Durable, easy-clean materials']],
            ['Showroom & Commercial', 'store', 'Retail and showroom interiors that guide customers and make products shine, designed to the brand guidelines you work with.', ['Customer journey layout', 'Display & signage integration', 'Brand-compliant detailing', 'Fast-track delivery']],
            ['Architecture & 2D/3D Design', 'ruler', 'Architectural planning, detailed 2D drawings and photoreal 3D visualisation so every decision is made before construction begins.', ['Architectural & structural drawings', 'Photoreal 3D renders & walkthroughs', 'Material & colour boards', 'BOQ & cost estimation']],
            ['Renovation & Rooftop', 'hammer', 'Give existing spaces a second life — rooftop gardens, pools, community halls and complete renovations handled by our own crews.', ['Civil, plumbing & electrical works', 'Waterproofing & rooftop landscaping', 'Carpentry, paint & tiles', 'Supervised by in-house engineers']],
        ];
        foreach ($services as $i => [$title, $icon, $excerpt, $features]) {
            Service::updateOrCreate(['title' => $title], [
                'icon' => $icon,
                'excerpt' => $excerpt,
                'features' => $features,
                'body' => '<p>'.$excerpt.'</p><p>Every project starts with a conversation at your site or in our studio. We then prepare layouts and 3D views, agree a transparent budget, and execute with our in-house team of architects, engineers and craftsmen — so you deal with one accountable partner from concept to handover.</p>',
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        foreach (['Founder & Leadership', 'Senior Advisors', 'Architects', 'Engineers', 'Management', 'Operations'] as $i => $name) {
            TeamDepartment::firstOrCreate(['name' => $name], ['sort_order' => $i + 1]);
        }

        $cat = PostCategory::firstOrCreate(['name' => 'Design Tips']);
        $posts = [
            ['5 ways to make a small Dhaka apartment feel bigger', 'Light, storage and a disciplined palette do more for a compact flat than any single piece of furniture.', '<p>Most city apartments fight the same battle: limited floor area and too much stuff. Before buying anything new, try these five moves.</p><h2>1. Plan storage into the walls</h2><p>Full-height wardrobes and built-in niches free the floor and visually raise the ceiling.</p><h2>2. Keep the palette calm</h2><p>Two or three base tones across rooms make spaces read as one continuous area.</p><h2>3. Layer your lighting</h2><p>Combine a soft ambient source, task lights and one or two accents instead of a single bright tube light.</p><h2>4. Choose furniture with legs</h2><p>Seeing floor under sofas and cabinets makes rooms feel larger.</p><h2>5. Use mirrors deliberately</h2><p>Place a mirror to reflect a window, not a wall, and you borrow both light and view.</p>'],
            ['What to expect from an office fit-out, step by step', 'A clear look at timelines, approvals and decisions so your team can keep working while the new space comes together.', '<p>An office fit-out is a sequence of decisions. Here is how we usually structure it.</p><h2>Brief & survey</h2><p>We measure the space, review building rules and understand headcount, growth and brand.</p><h2>Layout & 3D</h2><p>Zoning for focus work, collaboration and meetings, then 3D views of key areas.</p><h2>Budget & schedule</h2><p>A transparent BOQ and phased timeline agreed before any work begins.</p><h2>Execution</h2><p>Civil, MEP, carpentry and finishing by our own supervised crews.</p><h2>Handover</h2><p>Walkthrough, snag list, and as-built documentation.</p>'],
            ['Choosing materials that survive Bangladesh’s humidity', 'Board, finishes and hardware choices that keep kitchens, bathrooms and wardrobes looking new through every monsoon.', '<p>Humidity is the silent enemy of interiors here. Good choices up front save years of repairs.</p><h2>Boards</h2><p>Use moisture-resistant boards for kitchens and bathrooms, and seal every cut edge.</p><h2>Finishes</h2><p>Laminates and PU finishes tolerate moisture far better than raw veneers.</p><h2>Hardware</h2><p>Stainless or coated hinges and channels avoid rust and sagging doors.</p><h2>Ventilation</h2><p>No material survives a sealed, damp cabinet — plan airflow into the design.</p>'],
        ];
        foreach ($posts as $i => [$title, $excerpt, $body]) {
            Post::updateOrCreate(['title' => $title], [
                'post_category_id' => $cat->id, 'excerpt' => $excerpt, 'body' => $body,
                'tags' => ['interior', 'tips'], 'is_published' => true, 'published_at' => now()->subDays(($i + 1) * 9),
            ]);
        }

        if (config('database.connections.legacy.database')) {
            $this->call(LegacyImportSeeder::class);
        }
    }
}

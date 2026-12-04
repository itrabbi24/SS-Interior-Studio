<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use App\Support\Media;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Imports real content from the OLD site database (connection "legacy"):
 * - portfolio categories & projects; base64 photos embedded in the old Summernote "details" HTML
 *   are extracted into proper gallery images (WebP) so the new gallery can show them.
 * - team members, mapped to the new departments, with their photos.
 * Safe to re-run: projects are matched by legacy_id, members by name+designation.
 */
class LegacyImportSeeder extends Seeder
{
    public function run(): void
    {
        $db = DB::connection('legacy');
        $public = rtrim((string) env('LEGACY_PUBLIC_PATH'), '/\\');

        $catMap = [];
        foreach ($db->table('portfolio_categories')->orderBy('id')->get() as $i => $c) {
            $catMap[$c->id] = ProjectCategory::firstOrCreate(['name' => trim($c->name)], ['sort_order' => $i + 1])->id;
        }

        foreach ($db->table('projects')->orderBy('id')->get() as $i => $row) {
            if (Project::where('legacy_id', $row->id)->exists()) {
                continue;
            }
            $html = (string) $row->details;
            preg_match_all('#data:image/(\w+);base64,([A-Za-z0-9+/=\s]+)#', $html, $m, PREG_SET_ORDER);
            $text = trim(strip_tags(preg_replace('#<img[^>]*>#i', '', $html), '<p><br><strong><em><ul><ol><li><h2><h3>'));
            // Old entries often contained only placeholder "-" paragraphs; drop empty/dash-only blocks.
            $text = preg_replace('#<p>(\s|&nbsp;|-|<br\s*/?>)*</p>#i', '', $text);
            if (trim(strip_tags(str_replace('&nbsp;', ' ', $text)), ' -
	') === '') {
                $text = '';
            }

            $project = Project::create([
                'legacy_id' => $row->id,
                'project_category_id' => $catMap[$row->category_id] ?? null,
                'title' => $this->title($row->name),
                'client' => $this->clean($row->client),
                'architect' => $this->clean($row->architect),
                'completed_at' => $row->project_date,
                'body' => $text ?: null,
                'is_featured' => $i < 6,
                'is_published' => true,
                'sort_order' => $i + 1,
            ]);

            $order = 0;
            $thumb = $row->thumbnail ? $public.'/'.$row->thumbnail : null;
            if ($thumb && is_file($thumb)) {
                $stored = Media::storeBinary(file_get_contents($thumb), 'projects');
                $project->images()->create($stored + ['sort_order' => ++$order]);
                $project->cover_image = $stored['path'];
            }
            foreach ($m as $img) {
                $bin = base64_decode(preg_replace('/\s+/', '', $img[2]), true);
                if ($bin && strlen($bin) > 5000) {
                    $project->images()->create(Media::storeBinary($bin, 'projects', 2000, $img[1]) + ['sort_order' => ++$order]);
                }
            }
            $project->cover_image ??= $project->images()->value('path');
            $project->excerpt = "{$project->title} — interior design and execution by SS Interior Studio.";
            $project->save();
            $this->command?->info("Project: {$project->title} ({$order} photos)");
        }

        $deptFor = [
            'founder' => 'Founder & Leadership', 'senior_advisor' => 'Senior Advisors',
            'principal_architect' => 'Architects', 'associate_architect' => 'Architects',
            'structural_engineer' => 'Engineers', 'civil_engineer' => 'Engineers', 'mechanical_engineer' => 'Engineers',
            'management' => 'Management', 'operation' => 'Operations',
        ];
        $levelRank = array_flip(array_keys($deptFor));
        $rows = $db->table('teams')->get()->sortBy(fn ($t) => [$levelRank[$t->position_level] ?? 99, $t->order, $t->id])->values();
        foreach ($rows as $i => $t) {
            if (TeamMember::where('name', $t->name)->where('designation', $t->designation)->exists()) {
                continue;
            }
            $dept = TeamDepartment::firstOrCreate(['name' => $deptFor[$t->position_level] ?? 'Team']);
            $photo = null;
            foreach ([$public.'/images/'.$t->image, $public.'/storage/'.$t->image, $public.'/'.$t->image] as $p) {
                if ($t->image && is_file($p)) {
                    $photo = Media::storeBinary(file_get_contents($p), 'team', 900)['path'];
                    break;
                }
            }
            TeamMember::create([
                'team_department_id' => $dept->id,
                'name' => $t->name,
                'designation' => $t->designation,
                'qualifications' => json_decode((string) $t->qualifications, true) ?: null,
                'photo' => $photo,
                'is_featured' => in_array($t->position_level, ['founder', 'senior_advisor', 'principal_architect']),
                'is_active' => (bool) $t->is_active,
                'sort_order' => $i + 1,
            ]);
        }

        // Hero slides from the best project photos, if none exist yet.
        if (! HeroSlide::exists()) {
            $copy = [
                ['Interior design & build studio', 'Fusing creativity with design', 'Homes, offices and restaurants across Dhaka — designed in detail and built by our own team.'],
                ['Residential interiors', 'Innovate your home with intent', 'Thoughtful layouts, warm materials and lighting that make every room feel like yours.'],
                ['Commercial & office', 'Workspaces that work beautifully', 'From buying houses to aviation offices — spaces that reflect your brand and help teams thrive.'],
            ];
            $projects = Project::whereNotNull('cover_image')->orderBy('sort_order')->get()->values();
            foreach ($copy as $i => [$eyebrow, $title, $sub]) {
                $p = $projects[[2, 3, 1][$i]] ?? $projects[$i] ?? null;
                HeroSlide::create(['eyebrow' => $eyebrow, 'title' => $title, 'subtitle' => $sub, 'image' => $p?->cover_image,
                    'button_text' => 'View our work', 'button_link' => '/portfolio', 'sort_order' => $i + 1]);
            }
        }

        // Use the founder's real photo for the About section.
        $founder = TeamMember::whereNotNull('photo')->orderBy('sort_order')->first();
        if ($founder && ! SiteSettings::get('home.about_image')) {
            $p = Project::whereNotNull('cover_image')->skip(4)->first();
            SiteSettings::put('home', ['about_image' => $p?->cover_image]);
        }
    }

    private function clean(?string $v): ?string
    {
        $v = trim((string) $v);

        return in_array($v, ['', '-', '0'], true) ? null : $v;
    }

    private function title(string $name): string
    {
        return preg_replace_callback('/\b([a-z])/', fn ($m) => strtoupper($m[1]), trim($name));
    }
}

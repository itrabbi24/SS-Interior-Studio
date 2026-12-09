<?php

namespace Database\Seeders;

use App\Models\Sample;
use Illuminate\Database\Seeder;

/**
 * DEMO ONLY: fills sample rows that have no photos with the free stock interiors (public/images/stock, Unsplash)
 * so /work-samples and /materials can be previewed. Replace them with the studio's real photos in Admin → Samples
 * before going live — stock photos must not be presented as the studio's work.
 *   php artisan db:seed --class=DemoSamplesSeeder
 */
class DemoSamplesSeeder extends Seeder
{
    public function run(): void
    {
        $n = 0;
        foreach (Sample::orderBy('id')->get() as $i => $s) {
            if (! empty($s->images) || $s->cover_image) {
                continue;
            }
            $pick = fn ($k) => '/images/stock/interior-'.((($i + $k) % 7) + 1).'.webp';
            $s->update(['images' => [$pick(0), $pick(2), $pick(4)], 'description' => $s->description ?: 'Sample photos — real project photos coming soon.']);
            $n++;
        }
        $this->command?->info("$n sample rows filled with demo stock photos.");
    }
}

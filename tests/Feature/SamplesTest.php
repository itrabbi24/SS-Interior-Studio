<?php

namespace Tests\Feature;

use App\Models\Sample;
use App\Models\User;
use App\Support\SiteSettings;
use Database\Seeders\ProcessStepsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SamplesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_crud_and_public_listing_hides_items_without_photos(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/admin/samples', ['group' => 'residential', 'title' => 'Bedroom', 'images' => ['samples/a.webp', 'samples/b.webp']])->assertCreated();
        $this->postJson('/api/admin/samples', ['group' => 'office', 'title' => 'Boss Room'])->assertCreated();
        $this->postJson('/api/admin/samples', ['group' => 'material', 'title' => 'Veneer', 'cover_image' => 'samples/v.webp'])->assertCreated();
        $this->postJson('/api/admin/samples', ['group' => 'nope', 'title' => 'X'])->assertUnprocessable();

        $this->getJson('/api/samples')->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.title', 'Bedroom')->assertJsonPath('0.cover_url', '/storage/samples/a.webp');
        $this->getJson('/api/samples?group=material')->assertOk()->assertJsonCount(1)->assertJsonPath('0.title', 'Veneer');

        $this->get('/work-samples')->assertOk()->assertSee('Work Samples');
        $this->get('/materials')->assertOk();
    }

    public function test_seeder_replaces_old_process_and_creates_rows_once(): void
    {
        SiteSettings::put('home', ['process' => [['title' => 'Listen', 'text' => ''], ['title' => 'Draw', 'text' => ''], ['title' => 'Build', 'text' => ''], ['title' => 'Hand over', 'text' => '']]]);
        $this->seed(ProcessStepsSeeder::class);
        $this->seed(ProcessStepsSeeder::class);

        $this->assertCount(6, SiteSettings::all()['home']['process']);
        $this->assertSame(count(ProcessStepsSeeder::SAMPLES), Sample::count());
        $this->assertSame('প্রথম সাক্ষাৎ', SiteSettings::localized('bn')['home']['process'][0]['title']);
    }
}

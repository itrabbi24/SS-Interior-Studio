<?php

namespace Tests\Feature;

use App\Models\ErrorLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_server_error_is_logged_and_shows_branded_page_with_reference(): void
    {
        config(['app.debug' => false]);
        // /build/* is excluded from the SPA catch-all, so test routes registered here are reachable.
        Route::get('/build/__boom', fn () => throw new \RuntimeException('Kaboom test'));

        $res = $this->get('/build/__boom');

        $res->assertStatus(500)->assertSee('Something went wrong on our side')->assertSee('Error reference')->assertDontSee('Kaboom test');
        $log = ErrorLog::first();
        $this->assertNotNull($log);
        $this->assertSame('Kaboom test', $log->message);
        $res->assertSee($log->ref);
    }

    public function test_debug_mode_shows_details_below_the_page(): void
    {
        config(['app.debug' => true]);
        Route::get('/build/__boom2', fn () => throw new \RuntimeException('Visible detail'));

        $this->get('/build/__boom2')->assertStatus(500)->assertSee('DEBUG')->assertSee('Visible detail');
    }

    public function test_api_error_json_contains_reference_but_not_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/api/__boom', fn () => throw new \RuntimeException('Secret'));

        $this->getJson('/api/__boom')->assertStatus(500)->assertJsonStructure(['message', 'ref'])->assertJsonMissing(['message' => 'Secret']);
    }

    public function test_not_found_is_not_logged(): void
    {
        $this->get('/definitely-missing-page-xyz')->assertStatus(404);
        $this->assertSame(0, ErrorLog::count());
    }

    public function test_home_api_has_gallery_and_sections_defaults(): void
    {
        $this->getJson('/api/home')->assertOk()->assertJsonStructure(['gallery']);
        $this->getJson('/api/site')->assertOk()->assertJsonPath('settings.home.sections.0.key', 'about');
    }
}

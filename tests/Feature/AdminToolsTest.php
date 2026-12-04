<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminToolsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tools_require_login(): void
    {
        $this->getJson('/api/admin/badges')->assertUnauthorized();
        $this->getJson('/api/admin/search?q=ab')->assertUnauthorized();
    }

    public function test_badges_search_and_export(): void
    {
        Sanctum::actingAs(User::factory()->create());
        ContactMessage::create(['name' => 'Karim Uddin', 'phone' => '01700000000', 'message' => 'Need an office fit-out']);

        $this->getJson('/api/admin/badges')->assertOk()->assertJson(['messages' => 1, 'errors' => 0]);
        $this->getJson('/api/admin/search?q=Karim')->assertOk()->assertJsonPath('results.0.type', 'Message');

        $csv = $this->get('/api/admin/messages/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('Karim Uddin', $csv);
        $this->assertStringContainsString('Need an office fit-out', $csv);
    }

    public function test_clear_cache(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/admin/tools/clear-cache')->assertOk()->assertJsonStructure(['message']);
    }
}

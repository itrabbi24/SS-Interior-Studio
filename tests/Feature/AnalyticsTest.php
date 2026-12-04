<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const UA = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 Chrome/126.0 Mobile Safari/537.36';

    public function test_tracks_visits_counts_unique_visitors_and_ignores_bots_and_admin(): void
    {
        $h = ['User-Agent' => self::UA];
        $this->withHeaders($h)->postJson('/api/track', ['path' => '/portfolio', 'title' => 'Portfolio', 'referrer' => 'https://www.facebook.com/x'])->assertNoContent();
        $this->withHeaders($h)->postJson('/api/track', ['path' => '/team'])->assertNoContent();
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->postJson('/api/track', ['path' => '/'])->assertNoContent();
        $this->withHeaders($h)->postJson('/api/track', ['path' => '/admin/projects'])->assertNoContent();

        $this->assertSame(2, PageView::count());
        $v = PageView::where('path', '/portfolio')->first();
        $this->assertSame('facebook.com', $v->referrer);
        $this->assertSame('mobile', $v->device);
        $this->assertSame('Chrome', $v->browser);

        Sanctum::actingAs(User::factory()->create());
        $r = $this->getJson('/api/admin/analytics?days=7')->assertOk();
        $r->assertJsonPath('totals.visitors', 1)->assertJsonPath('totals.views', 2)->assertJsonPath('sources.0.label', 'facebook.com');
        $this->assertCount(7, $r->json('series'));
    }

    public function test_report_requires_login(): void
    {
        $this->getJson('/api/admin/analytics')->assertUnauthorized();
    }
}

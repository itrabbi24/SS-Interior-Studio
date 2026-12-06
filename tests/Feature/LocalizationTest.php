<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    private function service(): Service
    {
        return Service::create(['title' => 'Office Interior', 'excerpt' => 'Work spaces', 'is_active' => true,
            'translations' => ['bn' => ['title' => 'অফিস ইন্টেরিয়র', 'excerpt' => '']]]);
    }

    public function test_english_always_when_bangla_disabled(): void
    {
        $this->service();
        $res = $this->withHeader('X-Locale', 'bn')->getJson('/api/services')->assertOk();
        $this->assertSame('Office Interior', $res->json('0.title'));
        $this->assertArrayNotHasKey('translations', $res->json('0'));
        $this->get('/')->assertSee('<html lang="en"', false);
    }

    public function test_bangla_content_with_english_fallback_when_enabled(): void
    {
        SiteSettings::put('general', ['enable_bangla' => true]);
        SiteSettings::putTranslations('bn', ['home' => ['hero_title' => 'চরিত্রময় ঘর'], 'contact' => ['hours' => [['day' => 'সোম – শুক্র']]]]);
        $this->service();

        $res = $this->withHeader('X-Locale', 'bn')->getJson('/api/services')->assertOk();
        $this->assertSame('অফিস ইন্টেরিয়র', $res->json('0.title'));
        $this->assertSame('Work spaces', $res->json('0.excerpt')); // blank Bangla → English

        $site = $this->withHeader('X-Locale', 'bn')->getJson('/api/site')->json('settings');
        $this->assertSame('চরিত্রময় ঘর', $site['home']['hero_title']);
        $this->assertSame('সোম – শুক্র', $site['contact']['hours'][0]['day']);
        $this->assertSame('9:00 AM – 5:00 PM', $site['contact']['hours'][0]['time']); // untranslated item field keeps English

        $this->withHeader('X-Locale', 'en')->getJson('/api/services')->assertJsonPath('0.title', 'Office Interior');
        $this->flushHeaders()->withUnencryptedCookie('locale', 'bn')->get('/services/office-interior')
            ->assertSee('<html lang="bn"', false)->assertSee('অফিস ইন্টেরিয়র');
    }

    public function test_admin_gets_raw_translations_and_can_save_them(): void
    {
        SiteSettings::put('general', ['enable_bangla' => true]);
        Sanctum::actingAs(User::factory()->create());
        $s = $this->service();

        $this->withHeader('X-Locale', 'bn')->getJson("/api/admin/services/{$s->id}")
            ->assertJsonPath('title', 'Office Interior')->assertJsonPath('translations.bn.title', 'অফিস ইন্টেরিয়র');
        $this->putJson("/api/admin/services/{$s->id}", ['title' => 'Office Interior', 'translations' => ['bn' => ['title' => 'অফিস']]])->assertOk();
        $this->assertSame('অফিস', $s->fresh()->translations['bn']['title']);

        $this->putJson('/api/admin/settings/translations/bn', ['values' => ['footer' => ['about' => 'ফুটার', 'credit_url' => 'x']]])->assertOk()
            ->assertJsonPath('values.bn.footer.about', 'ফুটার')->assertJsonMissingPath('values.bn.footer.credit_url');
        $this->putJson('/api/admin/settings/translations/en', ['values' => []])->assertNotFound();
    }
}

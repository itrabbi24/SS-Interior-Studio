<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    private function admin(): static
    {
        return $this->actingAs(User::first(), 'sanctum');
    }

    public function test_public_pages_render_with_seo_meta(): void
    {
        foreach (['/', '/services', '/portfolio', '/team', '/blog', '/contact-us'] as $url) {
            $this->get($url)->assertOk()->assertSee('<meta name="description"', false)->assertSee('rel="canonical"', false);
        }
        $this->get('/does-not-exist')->assertNotFound();
        $this->get('/service-details')->assertRedirect('/services');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
    }

    public function test_public_api_endpoints(): void
    {
        $this->getJson('/api/site')->assertOk()->assertJsonStructure(['settings' => ['general', 'contact', 'appearance'], 'services']);
        $this->getJson('/api/home')->assertOk()->assertJsonStructure(['slides', 'services', 'projects', 'team', 'posts']);
        $this->getJson('/api/services/residential-interior')->assertOk();
        $this->getJson('/api/services/nope')->assertNotFound();
        $this->getJson('/api/posts')->assertOk();
    }

    public function test_admin_requires_login_and_login_works(): void
    {
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
        $this->postJson('/api/admin/login', ['email' => 'admin@ssinteriorstudio.com', 'password' => 'wrong'])->assertUnprocessable();
        $token = $this->postJson('/api/admin/login', ['email' => 'admin@ssinteriorstudio.com', 'password' => 'secret-pass-123'])->assertOk()->json('token');
        $this->withToken($token)->getJson('/api/admin/dashboard')->assertOk()->assertJsonPath('stats.services', 6);
    }

    public function test_project_gallery_crud(): void
    {
        $id = $this->admin()->postJson('/api/admin/projects', ['title' => 'Test Villa', 'gallery_layout' => 'grid'])->assertCreated()->json('id');
        $this->admin()->post("/api/admin/projects/$id/images", ['images' => [UploadedFile::fake()->image('a.jpg', 2400, 1600), UploadedFile::fake()->image('b.jpg')]], ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonCount(2);
        $project = Project::find($id);
        $this->assertNotNull($project->cover_image, 'first photo becomes cover');
        $this->assertSame(2000, $project->images()->first()->width, 'large photos are resized');
        $this->getJson('/api/projects/test-villa')->assertOk()->assertJsonCount(2, 'project.images');

        $this->admin()->putJson("/api/admin/projects/$id", ['title' => 'Test Villa', 'is_published' => false])->assertOk();
        $this->getJson('/api/projects/test-villa')->assertNotFound();
        $this->admin()->deleteJson("/api/admin/projects/$id")->assertNoContent();
        $this->assertDatabaseCount('project_images', 0);
    }

    public function test_settings_update_and_unknown_keys_ignored(): void
    {
        $this->admin()->putJson('/api/admin/settings/appearance', ['values' => ['primary_color' => '#112233', 'evil' => 'x']])
            ->assertOk()->assertJsonPath('appearance.primary_color', '#112233')->assertJsonMissingPath('appearance.evil');
        $this->get('/')->assertSee('--brand-base:#112233', false);
        $this->admin()->putJson('/api/admin/settings/nope', ['values' => ['a' => 1]])->assertNotFound();
    }

    public function test_contact_form_validation_and_honeypot(): void
    {
        $this->postJson('/api/contact', ['name' => 'A', 'message' => 'Hi'])->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone']);
        $this->postJson('/api/contact', ['name' => 'Bot', 'phone' => '1', 'message' => 'x', 'website' => 'spam'])->assertUnprocessable();
        $this->postJson('/api/contact', ['name' => 'Rahim', 'phone' => '01700000000', 'message' => 'Need office interior'])->assertCreated();
        $this->assertSame(1, ContactMessage::count());
    }
}

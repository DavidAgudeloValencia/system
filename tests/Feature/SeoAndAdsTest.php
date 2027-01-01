<?php

namespace Tests\Feature;

use App\Models\SurveyForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndAdsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_exposes_seo_metadata_and_adsense_code(): void
    {
        $base = rtrim((string) config('app.url'), '/');
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<meta name="keywords"', false);
        $response->assertSee('<link rel="canonical" href="' . $base . '/"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('type="application/ld+json"', false);
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7366381665411002', false);
        $response->assertSee('name="google-adsense-account" content="ca-pub-7366381665411002"', false);
    }

    public function test_legal_pages_have_their_own_title_and_canonical(): void
    {
        $base = rtrim((string) config('app.url'), '/');
        $response = $this->get('/privacidad');

        $response->assertOk();
        $response->assertSee('<title inertia>PRIVACIDAD — SystemForms</title>', false);
        $response->assertSee('<link rel="canonical" href="' . $base . '/privacidad"', false);
        $response->assertSee('name="robots" content="index, follow"', false);
    }

    public function test_public_survey_is_noindex_and_includes_adsense(): void
    {
        $owner = User::create([
            'name' => 'Usuario Test',
            'email' => 'seo_' . uniqid() . '@example.com',
            'password' => 'password123',
        ]);

        $survey = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => str_repeat('b', 24),
            'title' => 'Encuesta de prueba',
            'status' => SurveyForm::STATUS_PUBLISHED,
            'questions_json' => [
                ['id' => 'q1', 'type' => 'short_text', 'label' => 'Comentario', 'required' => false],
            ],
            'expires_at' => now()->addDays(10),
            'delete_at' => now()->addDays(17),
        ]);

        $response = $this->get('/f/' . $survey->public_token);

        $response->assertOk();
        $response->assertSee('<title inertia>Encuesta anónima — SystemForms</title>', false);
        $response->assertSee('name="robots" content="noindex, nofollow, noarchive"', false);
        $response->assertSee('pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7366381665411002', false);
    }

    public function test_sitemap_lists_public_pages(): void
    {
        $base = rtrim((string) config('app.url'), '/');
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<loc>' . $base . '/</loc>', false);
        $response->assertSee('<loc>' . $base . '/terminos</loc>', false);
        $response->assertSee('<loc>' . $base . '/privacidad</loc>', false);
        $response->assertSee('<loc>' . $base . '/cookies</loc>', false);
        $response->assertSee('<loc>' . $base . '/aviso-legal</loc>', false);
    }

    public function test_private_pages_are_noindex(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('name="robots" content="noindex, nofollow"', false);
    }
}

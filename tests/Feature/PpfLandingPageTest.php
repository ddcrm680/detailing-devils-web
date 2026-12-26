<?php

namespace Tests\Feature;

use App\Contracts\Seo\MetadataRepository;
use App\Http\Controllers\PpfEnquiryController;
use App\Services\Seo\EmptyMetadataRepository;
use App\Services\Seo\SeoResolver;
use App\Services\Seo\SeoSitemap;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PpfLandingPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.ppf_gtm_id', null);
    }

    public function test_ppf_routes_are_registered_once_with_existing_methods_and_middleware(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes());
        foreach ([
            'landing.ppf' => ['paint-protection-film', ['GET', 'HEAD']],
            'landing.ppf.thank-you' => ['paint-protection-film/thank-you', ['GET', 'HEAD']],
            'landing.ppf.store' => ['paint-protection-film/enquiry', ['POST']],
        ] as $name => [$uri, $methods]) {
            $matches = $routes->filter(fn ($route) => $route->getName() === $name);
            $this->assertCount(1, $matches);
            $route = $matches->first();
            $this->assertSame($uri, $route->uri());
            $this->assertSame($methods, $route->methods());
            $this->assertContains('web', $route->gatherMiddleware());
            $this->assertCount(1, $routes->filter(fn ($candidate) => $candidate->uri() === $uri));
        }
        $store = Route::getRoutes()->getByName('landing.ppf.store');
        $this->assertContains('throttle:10,1', $store->gatherMiddleware());
        $this->assertSame(PpfEnquiryController::class.'@store', $store->getActionName());
        $this->assertSame(['public' => false, 'robots' => 'noindex, nofollow', 'sitemap' => false], Route::getRoutes()->getByName('landing.ppf.thank-you')->defaults['_seo']);
    }

    public function test_standalone_ads_pages_preserve_robots_policies_and_stay_out_of_seo_inventory_and_sitemap(): void
    {
        DB::shouldReceive('connection')->never();
        $this->app->instance(MetadataRepository::class, new EmptyMetadataRepository);
        $this->app->forgetInstance(SeoResolver::class);
        $ids = array_map(fn ($page) => $page->id, app(SeoResolver::class)->inventory());
        $sitemap = app(SeoSitemap::class);
        $urls = $sitemap->urls($sitemap->xml());
        foreach ([
            'landing.ppf' => null,
            'landing.ppf.thank-you' => 'noindex, nofollow',
        ] as $name => $robots) {
            $this->assertNotContains($name, $ids);
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotContains(config('seo.origin').'/'.$route->uri(), $urls);
            $policy = $route->defaults['_seo'];
            $this->assertFalse($policy['public']);
            $this->assertFalse($policy['sitemap']);
            if ($robots === null) {
                $this->assertArrayNotHasKey('robots', $policy);
            } else {
                $this->assertSame($robots, $policy['robots']);
            }
            $html = $this->get('/'.$route->uri())->assertOk()->getContent();
            $document = new \DOMDocument;
            @$document->loadHTML($html);
            $xpath = new \DOMXPath($document);
            $this->assertSame($robots === null ? 0 : 1, $xpath->query('//meta[@name="robots"]')->length);
            if ($robots !== null) {
                $this->assertSame($robots, $xpath->evaluate('string(/html/head/meta[@name="robots"]/@content)'));
            }
        }
    }

    public function test_valid_gtm_renders_once_in_both_pages_without_conversion_tags(): void
    {
        config()->set('services.ppf_gtm_id', 'GTM-K3BTQPM9');
        foreach (['/paint-protection-film', '/paint-protection-film/thank-you'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'https://www.googletagmanager.com/gtm.js?id='));
            $this->assertSame(1, substr_count($html, 'https://www.googletagmanager.com/ns.html?id=GTM-K3BTQPM9'));
            $this->assertLessThan(strpos($html, '<meta charset'), strpos($html, '<!-- Google Tag Manager -->'));
            $this->assertMatchesRegularExpression('/<body>\s*<!-- Google Tag Manager \(noscript\) -->/', $html);
            $this->assertStringNotContainsString('gtag(', $html);
            $this->assertStringNotContainsString('fbq(', $html);
        }
    }

    public function test_ppf_reuses_the_existing_international_phone_assets_once(): void
    {
        $html = $this->get('/paint-protection-film')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'intl-tel-input@29.1.2/dist/css/intlTelInput.css'));
        $this->assertSame(1, substr_count($html, 'intl-tel-input@29.1.2/dist/js/intlTelInput.min.js'));
        $this->assertStringContainsString('id="ppf-phone" name="phone" required autocomplete="tel"', $html);
        $this->assertStringContainsString('data.phone = phoneIti.getNumber();', $html);
        $this->assertStringNotContainsString('pattern="[0-9+ ]{10,15}"', $html);
    }

    public function test_invalid_or_empty_gtm_configuration_emits_no_tags(): void
    {
        foreach ([null, '', 'GTM-', 'gtm-K3BTQPM9', 'GTM-ABC<script>', [], 'GTM-ABC'."\n"] as $id) {
            config()->set('services.ppf_gtm_id', $id);
            foreach (['/paint-protection-film', '/paint-protection-film/thank-you'] as $path) {
                $this->get($path)->assertOk()->assertDontSee('googletagmanager.com', false);
            }
        }
    }

    public function test_standalone_campaign_routes_render_without_the_shared_layout(): void
    {
        $this->assertDirectoryDoesNotExist(public_path('paint-protection-film'));

        $this->get('/paint-protection-film')->assertOk()
            ->assertSee('Paint Protection Film')
            ->assertSee('ppf-assets/videos/hilux.mp4', false)
            ->assertSee(route('legal.privacy'), false)
            ->assertSee('method="POST"', false)
            ->assertSee('id="submitBtn" disabled', false)
            ->assertDontSee('csrf-token', false);

        $this->get('/paint-protection-film/thank-you')->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee(route('landing.ppf'), false)
            ->assertDontSee('googletagmanager.com', false)
            ->assertDontSee('connect.facebook.net', false)
            ->assertDontSee('has reached our team', false);
    }

    public function test_asset_bytes_and_google_sheets_destination_are_preserved(): void
    {
        $source = base_path('docs/Detailing_Devils_PPF_Website (1)');
        if (! is_dir($source)) {
            $this->markTestSkipped('Owner reference package is not distributed with the application.');
        }
        $original = file_get_contents($source.'/index.html');
        preg_match('/var SHEET_ENDPOINT = "([^"]+)"/', $original, $match);
        $this->get('/paint-protection-film')->assertSee($match[1], false);
        foreach (['hilux', 'lexus', 'defender', 'kushaq', 'fortuner', 'dragon-ppf'] as $video) {
            $this->assertSame(hash_file('sha256', $source.'/videos/'.$video.'.mp4'),
                hash_file('sha256', public_path('ppf-assets/videos/'.$video.'.mp4')));
        }
    }

    public function test_all_campaign_videos_remain_available_with_deferred_work_grid_loading(): void
    {
        $html = $this->get('/paint-protection-film')->assertOk()->getContent();
        preg_match_all('/<video\b[^>]*>/', $html, $matches);
        $this->assertCount(8, $matches[0]);
        $this->assertCount(2, array_filter($matches[0], fn ($video) => str_contains($video, 'autoplay muted loop playsinline preload="metadata"')));
        $this->assertCount(6, array_filter($matches[0], fn ($video) => str_contains($video, 'controls playsinline preload="none"')));
        preg_match_all('/<video\b[^>]*src="([^"]+)"/', $html, $sources);
        $this->assertCount(6, array_unique($sources[1]));
    }

    public function test_form_preserves_agency_redirect_and_keeps_tracking_inactive(): void
    {
        $html = $this->get('/paint-protection-film')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<form\b[^>]*id="leadForm"[\s\S]*id="submissionStatus"[\s\S]*<\/form>/', $html);

        $this->get('/paint-protection-film')->assertOk()
            ->assertSee('whatsapp.searchParams.set', false)
            ->assertSee('window.location.href', false)
            ->assertSee(json_encode(route('landing.ppf.thank-you')), false)
            ->assertSee('await sheetRequest', false)
            ->assertSee(json_encode(route('landing.ppf.store')), false)
            ->assertSee("mode:'no-cors'", false)
            ->assertDontSee('gtag(', false)
            ->assertDontSee('fbq(', false);
    }
}

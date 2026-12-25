<?php

namespace Tests\Feature;

use Tests\TestCase;

class PpfLandingPageTest extends TestCase
{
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

    public function test_form_preserves_agency_redirect_and_keeps_tracking_inactive(): void
    {
        $this->get('/paint-protection-film')->assertOk()
            ->assertSee('whatsapp.searchParams.set', false)
            ->assertSee('window.location.href', false)
            ->assertSee(json_encode(route('landing.ppf.thank-you')), false)
            ->assertSee('.then(go).catch(go)', false)
            ->assertSee("mode:'no-cors'", false)
            ->assertDontSee('gtag(', false)
            ->assertDontSee('fbq(', false);
    }
}

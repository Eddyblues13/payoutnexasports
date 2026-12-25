<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_member_reviews_and_payout_testimonies(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('href="#testimonies"', false);
        $response->assertSee('data-ticker-root', false);
        $response->assertSee('+$1,420.00 received');
        $response->assertSee('Member testimonies');
        $response->assertSee('Trusted for fast, verified payouts');
        $response->assertSee('PayoutNexaSports');
        $response->assertSee('Brian Sibisi');
        $response->assertSee('+$2,350.00');
        $response->assertSee('Mira Michael');
        $response->assertSee('+$1,420.00');
        $response->assertSee('Hannah Lindqvist');
        $response->assertSee('+$2,790.00');
        $response->assertSee('Kofi Mensah');
        $response->assertSee('+$2,840.00');
        $response->assertSee('Camila Ortiz');
        $response->assertSee('+$1,540.00');
        $response->assertSee('data-review-filter="cash_app"', false);
        $response->assertSee('data-review-filter="paypal"', false);
        $response->assertSee('Supported sports &amp; fantasy payout partners', false);
        $response->assertSee('images/supported-platforms.jpg', false);
        $response->assertDontSee('id="chat-widget"', false);
    }

    public function test_admin_pages_display_payoutnexasports_branding_without_arvovault(): void
    {
        $guest = $this->get(route('admin.login'));
        $guest->assertOk();
        $guest->assertSee('PayoutNexaSports');
        $guest->assertDontSee('ArvoVault');

        $admin = Admin::factory()->create();
        $dashboard = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('PayoutNexaSports');
        $dashboard->assertDontSee('ArvoVault');
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageReviewsTest extends TestCase
{
    public function test_homepage_displays_member_reviews_and_payout_testimonies(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Trusted for fast, verified payouts');
        $response->assertSee('PayoutNexaSports');
        $response->assertSee('Brian Sibisi');
        $response->assertSee('+$2,350.00');
        $response->assertSee('Mira Michael');
        $response->assertSee('+$1,420.00');
        $response->assertSee('data-review-filter="cash_app"', false);
        $response->assertSee('data-review-filter="paypal"', false);
        $response->assertDontSee('id="chat-widget"', false);
    }
}

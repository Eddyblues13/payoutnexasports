<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_payout_landing_sections_live_charts_and_testimonies(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('PayoutNexaSports');
        $response->assertSee('instant');
        $response->assertSee('payout.');
        $response->assertSee('data-live-chart="hero"', false);
        $response->assertSee('data-live-chart="terminal"', false);
        $response->assertSee('Every payout, double-checked');
        $response->assertSee('Thank you PayoutNexaSports for my fast USDT payout!');
        $response->assertSee('+$1,420.00 received');
        $response->assertSee("Receipts don't lie.", false);
        $response->assertSee('@miramichaeltra');
        $response->assertSee('Brian Sibisi');
        $response->assertSee(route('register'));
        $response->assertSee(route('login'));
        $response->assertDontSee('id="chat-widget"', false);
    }

    public function test_authenticated_user_sees_dashboard_and_withdraw_actions_on_home_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('dashboard'));
        $response->assertSee(route('withdraw'));
    }
}

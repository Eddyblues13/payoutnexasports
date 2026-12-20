<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartsuppWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_renders_smartsupp_widget(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('e414532c3bdd3c25f08e8ca011c1ba5c883888c6', false);
        $response->assertSee('https://www.smartsuppchat.com/loader.js?', false);
        $response->assertDontSee("smartsupp('name'", false);
    }

    public function test_guest_auth_pages_render_smartsupp_widget(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('e414532c3bdd3c25f08e8ca011c1ba5c883888c6', false);
        $response->assertSee('https://www.smartsuppchat.com/loader.js?', false);
    }

    public function test_member_dashboard_renders_smartsupp_with_member_identity(): void
    {
        $user = User::factory()->create([
            'name' => 'Jane Member',
            'email' => 'jane@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('e414532c3bdd3c25f08e8ca011c1ba5c883888c6', false);
        $response->assertSee("smartsupp('name', \"Jane Member\");", false);
        $response->assertSee("smartsupp('email', \"jane@example.com\");", false);
    }

    public function test_admin_pages_do_not_render_customer_smartsupp_widget(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertDontSee('e414532c3bdd3c25f08e8ca011c1ba5c883888c6', false);
    }
}

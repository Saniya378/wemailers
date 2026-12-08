<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_renders_successfully_with_expected_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('WeMailers Pvt. Ltd.');
        $response->assertSee('About WeMailers');
        $response->assertSee('Our Services');
        $response->assertSee('Why Choose WeMailers');
        $response->assertSee('Our Process');
        $response->assertSee('Meet Our Team');
        $response->assertSee('Our Team');
        $response->assertSee('href="'.route('team').'"', false);
        $response->assertSee('id="team"', false);
        $response->assertDontSee('Case Studies');
        $response->assertDontSee('Portfolio');
        $response->assertDontSee('Testimonials');
    }
}

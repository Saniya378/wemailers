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
        $response->assertSee('Our Services');
        $response->assertSee('Email Marketing');
        $response->assertSee('Marketing Automation');
        $response->assertSee('Social Media Management');
        $response->assertSee('SEO &amp; Content Marketing', false);
        $response->assertSee('Paid Advertising');
        $response->assertSee('Email Deliverability');
        $response->assertSee('About WeMailers');
        $response->assertSee('Our Team');
        $response->assertSee('Babar Faqir');
        $response->assertSee('Marifat Karim');
        $response->assertSee('Muzaffar Faqir');
        $response->assertSee('images/wemailers-logo-official.jpg');
        $response->assertSee('images/hero-agency.jpg');
        $response->assertSee('images/about-collaboration.jpg');
        $response->assertSee('href="'.route('team').'"', false);
        $response->assertSee('id="team"', false);
        $response->assertDontSee('Case Studies');
        $response->assertSee('href="'.route('portfolio').'"', false);
        $response->assertDontSee('Testimonials');
    }
}

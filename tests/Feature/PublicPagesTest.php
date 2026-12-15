<?php

namespace Tests\Feature;

use App\Mail\ContactConfirmationMail;
use App\Mail\ContactInquiryMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_successfully_with_required_sections(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('About WeMailers');
        $response->assertSee('Our Mission');
        $response->assertSee('Our Vision');
        $response->assertSee('Our Core Values');
        $response->assertSee('Our Expertise');
        $response->assertSee('Meet Our Team');
        $response->assertSee(route('contact'), false);
    }

    public function test_services_page_renders_all_five_services_and_contact_ctas(): void
    {
        $response = $this->get(route('services'));

        $response->assertStatus(200);
        $response->assertSee('Email Marketing');
        $response->assertSee('Marketing Automation');
        $response->assertSee('Social Media Management');
        $response->assertSee('SEO &amp; Content Marketing', false);
        $response->assertSee('Paid Advertising');
        $response->assertSee('Email Deliverability');
        $response->assertSee('What It Includes');
        $response->assertSee('Key Benefits');
        $response->assertSee(route('contact'), false);
    }

    public function test_contact_page_renders_form_and_preselects_valid_service_query(): void
    {
        $response = $this->get(route('contact', ['service' => 'Email Marketing']));

        $response->assertStatus(200);
        $response->assertSee('Send Us an Inquiry');
        $response->assertSee('Business Information');
        $response->assertSee('Ready to Discuss Your Project?');
        $response->assertSee('value="Email Marketing" selected', false);
    }

    public function test_team_page_renders_successfully_with_required_sections(): void
    {
        $response = $this->get(route('team'));

        $response->assertStatus(200);
        $response->assertSee('Meet the People Behind WeMailers');
        $response->assertSee('Babar Faqir');
        $response->assertSee('Lead Generation Expert');
        $response->assertSee('Marifat Karim');
        $response->assertSee('Automation Expert');
        $response->assertSee('Muzaffar Faqir');
        $response->assertSee('Email Marketing Expert');
        $response->assertSee('images/team-babar.jpg');
        $response->assertSee('images/team-marifat.jpg');
        $response->assertSee('images/team-muzaffar.jpg');
        $response->assertSee('Join Our Team');
        $response->assertSee(route('contact'), false);
    }

    public function test_navigation_links_are_present_on_public_pages(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('href="'.route('home').'"', false);
        $response->assertSee('href="'.route('services').'"', false);
        $response->assertSee('href="'.route('portfolio').'"', false);
        $response->assertSee('href="'.route('about').'"', false);
        $response->assertSee('href="'.route('team').'"', false);
        $response->assertSee('href="'.route('reviews').'"', false);
        $response->assertSee('href="'.route('contact').'"', false);
    }

    public function test_reviews_page_renders_successfully(): void
    {
        $this->get(route('reviews'))
            ->assertStatus(200)
            ->assertSee('What Our Clients Say');
    }

    public function test_portfolio_page_renders_successfully(): void
    {
        $this->get(route('portfolio'))
            ->assertStatus(200)
            ->assertSee('Selected Client Portfolio');
    }

    public function test_contact_form_rejects_invalid_submission(): void
    {
        Mail::fake();

        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'service_interest' => 'Invalid Service',
            'message' => 'short',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHasErrors(['name', 'email', 'service_interest', 'message']);
        $response->assertSessionMissing('contact_success');
        Mail::assertNothingSent();
    }

    public function test_contact_form_sends_mail_and_reports_success_when_processed(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'phone' => '+92 300 000 0000',
            'company' => 'Example Corp',
            'service_interest' => 'Email Marketing',
            'message' => 'We would like to discuss our international email marketing roadmap.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_success');
        $response->assertSessionMissing('contact_error');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->inquiry['email'] === 'alex@example.com'
                && $mail->inquiry['service_interest'] === 'Email Marketing';
        });

        Mail::assertSent(ContactConfirmationMail::class, function (ContactConfirmationMail $mail) {
            return $mail->hasTo('alex@example.com')
                && $mail->inquiry['service_interest'] === 'Email Marketing';
        });

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'service_interest' => 'Email Marketing',
        ]);
    }

    public function test_contact_form_honeypot_ignores_bot_submissions(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'phone' => '+92 300 000 0000',
            'service_interest' => 'General Inquiry',
            'message' => 'Automated spam payload that should not be saved.',
            'company_fax_hp' => 'http://spam.example.com',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseMissing('contact_inquiries', [
            'email' => 'bot@example.com',
        ]);
        Mail::assertNothingSent();
    }

    public function test_contact_form_does_not_report_success_when_mail_recipient_is_missing(): void
    {
        config(['mail.from.address' => null]);

        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'phone' => '+92 300 000 0000',
            'company' => 'Example Corp',
            'service_interest' => 'Email Marketing',
            'message' => 'We would like to discuss our international email marketing roadmap.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_error');
        $response->assertSessionMissing('contact_success');
    }

    public function test_unknown_route_renders_branded_404_page(): void
    {
        $response = $this->get('/non-existent-page');

        $response->assertStatus(404);
        $response->assertSee('We Could Not Find That Page');
    }

    public function test_legal_pages_and_sitemap_render_successfully(): void
    {
        $this->get(route('privacy'))
            ->assertStatus(200)
            ->assertSee('Privacy Policy');

        $this->get(route('terms'))
            ->assertStatus(200)
            ->assertSee('Terms of Service');

        $this->get(route('sitemap'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('home'), false)
            ->assertSee(route('privacy'), false);
    }
}

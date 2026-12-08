<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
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

    public function test_services_page_renders_all_six_services_and_contact_ctas(): void
    {
        $response = $this->get(route('services'));

        $response->assertStatus(200);
        $response->assertSee('Email Marketing Strategy');
        $response->assertSee('Lifecycle &amp; CRM Automation', false);
        $response->assertSee('Deliverability &amp; Infrastructure', false);
        $response->assertSee('Audience Segmentation');
        $response->assertSee('Conversion Copy &amp; Email Design', false);
        $response->assertSee('Analytics &amp; Retention Optimization', false);
        $response->assertSee('What It Includes');
        $response->assertSee('Key Benefits');
        $response->assertSee(route('contact'), false);
    }

    public function test_contact_page_renders_form_and_preselects_valid_service_query(): void
    {
        $response = $this->get(route('contact', ['service' => 'Email Marketing Strategy']));

        $response->assertStatus(200);
        $response->assertSee('Send Us an Inquiry');
        $response->assertSee('Business Information');
        $response->assertSee('Looking to Schedule a Discovery Call?');
        $response->assertSee('value="Email Marketing Strategy" selected', false);
    }

    public function test_team_page_renders_successfully_with_required_sections(): void
    {
        $response = $this->get(route('team'));

        $response->assertStatus(200);
        $response->assertSee('Meet the People Behind WeMailers');
        $response->assertSee('How We Collaborate');
        $response->assertSee('Our Core Practice Teams');
        $response->assertSee('Strategy &amp; Growth Practice', false);
        $response->assertSee('Join Our Team');
        $response->assertSee(route('contact'), false);
    }

    public function test_navigation_links_are_present_on_public_pages(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('href="'.route('home').'"', false);
        $response->assertSee('href="'.route('services').'"', false);
        $response->assertSee('href="'.route('about').'"', false);
        $response->assertSee('href="'.route('team').'"', false);
        $response->assertSee('href="'.route('contact').'"', false);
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
            'company' => 'Example Corp',
            'service_interest' => 'Email Marketing Strategy',
            'message' => 'We would like to discuss our international email marketing roadmap.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_success');
        $response->assertSessionMissing('contact_error');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->inquiry['email'] === 'alex@example.com'
                && $mail->inquiry['service_interest'] === 'Email Marketing Strategy';
        });
    }

    public function test_contact_form_does_not_report_success_when_mail_recipient_is_missing(): void
    {
        config(['mail.from.address' => null]);

        $response = $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'company' => 'Example Corp',
            'service_interest' => 'Email Marketing Strategy',
            'message' => 'We would like to discuss our international email marketing roadmap.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_error');
        $response->assertSessionMissing('contact_success');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientReview;
use App\Models\ContactInquiry;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Role;
use App\Models\ServiceItem;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.inquiries.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard_analytics(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@wemailers.com',
            'password' => 'secret123',
        ]);

        ContactInquiry::query()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'company' => 'Acme',
            'service_interest' => 'Email Marketing',
            'message' => 'Looking for deliverability consulting.',
            'status' => ContactInquiry::STATUS_NEW,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@wemailers.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Business overview')
            ->assertSee('Website visitors')
            ->assertSee('Traffic &amp; inquiries trend', false)
            ->assertSee('Traffic sources')
            ->assertDontSee('Leads Pipeline')
            ->assertDontSee('Open tasks');
    }

    public function test_rbac_blocks_unauthorized_roles_and_allows_super_admin(): void
    {
        $superAdminRole = Role::query()->create(['name' => 'Super Admin', 'slug' => Role::SUPER_ADMIN]);
        $memberRole = Role::query()->create(['name' => 'Team Member', 'slug' => Role::TEAM_MEMBER]);
        $dashPerm = Permission::query()->create(['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'Dashboard']);
        Permission::query()->create(['name' => 'Manage RBAC', 'slug' => 'rbac.manage', 'module' => 'Security']);
        $memberRole->permissions()->attach($dashPerm->id);

        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $member = User::factory()->create(['role_id' => $memberRole->id]);

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertStatus(200);

        $this->actingAs($member)
            ->get(route('admin.settings.index'))
            ->assertStatus(403);

        $this->actingAs($superAdmin)
            ->get(route('admin.settings.index'))
            ->assertStatus(200)
            ->assertSee('Analytics &amp; General Settings', false);
    }

    public function test_dashboard_computes_real_db_kpis_and_supports_date_filters(): void
    {
        $admin = User::factory()->create();
        $client = Client::query()->create([
            'company_name' => 'Test Client',
            'contact_name' => 'John',
            'email' => 'john@client.test',
            'status' => 'active',
        ]);
        Lead::query()->create([
            'name' => 'Lead One',
            'email' => 'lead@test.com',
            'status' => 'new',
            'estimated_value' => 2500,
        ]);
        Project::query()->create([
            'client_id' => $client->id,
            'title' => 'Deliverability Audit',
            'status' => 'in_progress',
            'deadline' => now()->addDays(5),
        ]);
        Invoice::query()->create([
            'invoice_number' => 'INV-900',
            'client_id' => $client->id,
            'total_amount' => 1500,
            'paid_amount' => 1000,
            'status' => 'partial',
            'issued_at' => now(),
        ]);
        Expense::query()->create([
            'title' => 'ESP Tooling',
            'category' => 'Software',
            'amount' => 250,
            'expense_date' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['range' => '7d']))
            ->assertStatus(200)
            ->assertSee('Deliverability Audit')
            ->assertSee('Business overview')
            ->assertDontSee('$1,000');

        $this->actingAs($admin)
            ->get(route('admin.analytics', ['range' => '7d']))
            ->assertStatus(200)
            ->assertSee('Clients, Projects &amp; Reviews Summary', false)
            ->assertDontSee('$1,000.00');
    }

    public function test_admin_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@wemailers.com',
            'password' => 'secret123',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@wemailers.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_filter_update_and_delete_inquiries(): void
    {
        $admin = User::factory()->create();

        $inquiry = ContactInquiry::query()->create([
            'name' => 'Samir Khan',
            'email' => 'samir@example.com',
            'company' => 'GlobalCo',
            'service_interest' => 'SEO',
            'message' => 'Interested in technical SEO audit.',
            'status' => ContactInquiry::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index', ['status' => 'new', 'search' => 'Samir']))
            ->assertStatus(200)
            ->assertSee('Samir Khan');

        $this->actingAs($admin)
            ->patch(route('admin.inquiries.update', $inquiry), [
                'status' => ContactInquiry::STATUS_REPLIED,
                'admin_notes' => 'Sent initial proposal.',
            ])
            ->assertRedirect(route('admin.inquiries.show', $inquiry));

        $this->assertDatabaseHas('contact_inquiries', [
            'id' => $inquiry->id,
            'status' => ContactInquiry::STATUS_REPLIED,
            'admin_notes' => 'Sent initial proposal.',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'));

        $this->assertDatabaseMissing('contact_inquiries', ['id' => $inquiry->id]);
    }

    public function test_admin_can_manage_team_members_and_public_page_reflects_changes(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.team.store'), [
                'name' => 'Ayesha Tariq',
                'designation' => 'Deliverability Architect',
                'monogram' => 'AT',
                'linkedin_url' => 'https://linkedin.com/in/ayesha-tariq',
                'figma_url' => 'https://figma.com/@ayesha',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.team.index'));

        $member = TeamMember::query()->where('name', 'Ayesha Tariq')->firstOrFail();

        $this->get(route('team'))
            ->assertStatus(200)
            ->assertSee('Ayesha Tariq')
            ->assertSee('Deliverability Architect')
            ->assertSee('https://linkedin.com/in/ayesha-tariq')
            ->assertSee('https://figma.com/@ayesha');

        $this->actingAs($admin)
            ->patch(route('admin.team.update', $member), [
                'name' => 'Ayesha Tariq',
                'designation' => 'Senior Deliverability Lead',
                'monogram' => 'AT',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.team.index'));

        $this->assertDatabaseHas('team_members', [
            'id' => $member->id,
            'designation' => 'Senior Deliverability Lead',
        ]);
    }

    public function test_admin_can_manage_services_and_public_page_reflects_changes(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'CRM Consulting',
                'slug' => 'crm-consulting',
                'tag' => 'Lifecycle Architecture',
                'short_description' => 'Clean CRM data modeling and lifecycle orchestration.',
                'description' => 'Full CRM setup and segmentation consulting for B2B teams.',
                'includes_text' => "CRM audit\nData hygiene",
                'benefits_text' => "Cleaner pipelines\nHigher retention",
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = ServiceItem::query()->where('slug', 'crm-consulting')->firstOrFail();

        $this->get(route('services'))
            ->assertStatus(200)
            ->assertSee('CRM Consulting')
            ->assertSee('CRM audit');

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_manage_clients(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.clients.store'), [
                'company_name' => 'Brooks Media',
                'contact_name' => 'Liam Brooks',
                'email' => 'liam@brooks.test',
                'status' => 'active',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('clients', ['company_name' => 'Brooks Media', 'email' => 'liam@brooks.test']);
    }

    public function test_admin_can_manage_projects_and_view_analytics(): void
    {
        $admin = User::factory()->create();
        $client = Client::query()->create([
            'company_name' => 'Summit Brands',
            'contact_name' => 'Nora',
            'email' => 'nora@summit.test',
            'status' => 'active',
        ]);
        $member = TeamMember::query()->create([
            'name' => 'Babar Faqir',
            'designation' => 'Lead Generation Expert',
            'monogram' => 'BF',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'client_id' => $client->id,
                'team_member_id' => $member->id,
                'title' => 'Q4 Retention Automation',
                'status' => 'in_progress',
                'priority' => 'high',
                'budget' => 5000,
                'progress' => 30,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'title' => 'Q4 Retention Automation',
            'team_member_id' => $member->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.projects.index', ['view' => 'kanban']))
            ->assertStatus(200)
            ->assertSee('Q4 Retention Automation');

        $this->actingAs($admin)
            ->get(route('admin.analytics', ['range' => '30d']))
            ->assertStatus(200)
            ->assertSee('Analytics &amp; Reports', false)
            ->assertSee('Website &amp; Traffic Analytics', false)
            ->assertSee('Monthly website inquiries');
    }

    public function test_public_page_views_settings_and_csv_exports_work(): void
    {
        $admin = User::factory()->create();

        $this->get(route('home'))->assertStatus(200);
        $this->assertDatabaseHas('page_views', ['path' => '/']);

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'ga4_measurement_id' => 'G-TEST123456',
                'default_currency' => 'USD',
                'linkedin_url' => 'https://www.linkedin.com/company/wemailer-pvt-limited/',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertDatabaseHas('settings', ['key' => 'ga4_measurement_id', 'value' => 'G-TEST123456']);

        $this->actingAs($admin)
            ->get(route('admin.exports.download', 'clients'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.exports.download', 'overview'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_manage_client_reviews_and_only_published_show_on_homepage(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.reviews.store'), [
                'client_name' => 'Elena Vance',
                'role_or_company' => 'VP Growth, Northstar SaaS',
                'quote' => 'WeMailers improved our inbox placement and onboarding flows within weeks.',
                'rating' => 5,
                'sort_order' => 1,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.reviews.index'));

        $this->actingAs($admin)
            ->post(route('admin.reviews.store'), [
                'client_name' => 'Hidden Reviewer',
                'quote' => 'This draft review should not appear publicly.',
                'rating' => 4,
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.reviews.index'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Elena Vance')
            ->assertSee('WeMailers improved our inbox placement')
            ->assertDontSee('Hidden Reviewer');
    }

    public function test_only_verified_clients_can_submit_public_reviews_and_require_admin_approval(): void
    {
        $client = Client::query()->create([
            'company_name' => 'Verified Corp',
            'contact_name' => 'Jane Doe',
            'email' => 'jane@verifiedcorp.com',
            'status' => 'active',
        ]);

        // Unregistered email must be rejected
        $this->from(route('reviews'))
            ->post(route('reviews.store'), [
                'email' => 'stranger@unknown.com',
                'client_name' => 'Random Visitor',
                'rating' => 5,
                'quote' => 'Trying to post a fake review without being a client.',
            ])
            ->assertRedirect(route('reviews'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('client_reviews', ['client_name' => 'Random Visitor']);

        // Registered active client email is accepted as Pending (is_published = false)
        $this->from(route('reviews'))
            ->post(route('reviews.store'), [
                'email' => 'JANE@VERIFIEDCORP.COM',
                'client_name' => 'Jane Doe',
                'role_or_company' => 'CMO, Verified Corp',
                'rating' => 5,
                'quote' => 'WeMailers transformed our lifecycle automation and deliverability metrics.',
            ])
            ->assertRedirect(route('reviews'))
            ->assertSessionHas('review_success');

        $this->assertDatabaseHas('client_reviews', [
            'client_id' => $client->id,
            'client_name' => 'Jane Doe',
            'is_published' => false,
            'submission_source' => 'public_email',
        ]);

        // Pending review must not appear publicly until published
        $this->get(route('reviews'))
            ->assertStatus(200)
            ->assertDontSee('WeMailers transformed our lifecycle automation');

        // Duplicate submission from the same client is blocked
        $this->from(route('reviews'))
            ->post(route('reviews.store'), [
                'email' => 'jane@verifiedcorp.com',
                'client_name' => 'Jane Doe',
                'rating' => 5,
                'quote' => 'Submitting a second duplicate review for the same client.',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_generate_client_review_invite_link_and_publish_submitted_review(): void
    {
        $admin = User::factory()->create();
        $client = Client::query()->create([
            'company_name' => 'Invite Client LLC',
            'contact_name' => 'Alex Rivera',
            'email' => 'alex@inviteclient.com',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.clients.review-link', $client))
            ->assertRedirect(route('admin.clients.show', $client));

        $client->refresh();
        $this->assertNotNull($client->review_token);

        $this->get(route('reviews.invite', ['token' => $client->review_token]))
            ->assertStatus(200)
            ->assertSee('Invite Client LLC');

        $this->post(route('reviews.invite.store', ['token' => $client->review_token]), [
            'client_name' => 'Alex Rivera',
            'role_or_company' => 'Founder, Invite Client LLC',
            'rating' => 5,
            'quote' => 'Outstanding email deliverability results and responsive account support.',
        ])->assertRedirect(route('reviews.invite', ['token' => $client->review_token]));

        $review = ClientReview::query()
            ->where('client_id', $client->id)
            ->firstOrFail();

        $this->assertFalse($review->is_published);
        $this->assertSame('invite_link', $review->submission_source);

        // Admin publishes with 1-click toggle
        $this->actingAs($admin)
            ->post(route('admin.reviews.toggle', $review))
            ->assertRedirect(route('admin.reviews.index'));

        $this->get(route('reviews'))
            ->assertStatus(200)
            ->assertSee('Alex Rivera')
            ->assertSee('Outstanding email deliverability results');
    }

    public function test_admin_can_manage_portfolio_and_only_published_show_on_public_page(): void
    {
        $admin = User::factory()->create();
        $member = TeamMember::query()->create([
            'name' => 'Muzaffar Faqir',
            'designation' => 'Email Marketing Expert',
            'monogram' => 'MF',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.portfolio.store'), [
                'title' => 'SaaS Welcome Flow Redesign',
                'category' => 'Email Marketing',
                'platform' => 'Fiverr',
                'business_name' => 'Northstar SaaS',
                'team_member_id' => $member->id,
                'summary' => 'Rebuilt onboarding sequences and SPF/DKIM authentication.',
                'sort_order' => 1,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.portfolio.index'));

        $this->actingAs($admin)
            ->post(route('admin.portfolio.store'), [
                'title' => 'Internal Draft Case',
                'category' => 'Automation',
                'platform' => 'Upwork',
                'summary' => 'This draft portfolio item should stay hidden.',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.portfolio.index'));

        $this->get(route('portfolio'))
            ->assertStatus(200)
            ->assertSee('Completed Projects')
            ->assertSee('SaaS Welcome Flow Redesign')
            ->assertSee('Northstar SaaS')
            ->assertSee('Muzaffar Faqir')
            ->assertDontSee('Internal Draft Case');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Client;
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
            ->assertSee('Traffic &amp; leads trend', false)
            ->assertSee('Lead sources');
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
            ->get(route('admin.roles.index'))
            ->assertStatus(403);

        $this->actingAs($superAdmin)
            ->get(route('admin.roles.index'))
            ->assertStatus(200)
            ->assertSee('Roles &amp; Permissions', false);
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
            ->assertSee('$1,000')
            ->assertSee('Business overview');

        $this->actingAs($admin)
            ->get(route('admin.analytics', ['range' => '7d']))
            ->assertStatus(200)
            ->assertSee('$1,000.00')
            ->assertSee('$250.00')
            ->assertSee('$750.00');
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
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.team.index'));

        $member = TeamMember::query()->where('name', 'Ayesha Tariq')->firstOrFail();

        $this->get(route('team'))
            ->assertStatus(200)
            ->assertSee('Ayesha Tariq')
            ->assertSee('Deliverability Architect');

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

    public function test_admin_can_manage_clients_and_convert_leads(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.leads.store'), [
                'name' => 'Liam Brooks',
                'email' => 'liam@brooks.test',
                'company' => 'Brooks Media',
                'source' => 'Website Form',
                'status' => 'proposal_sent',
                'estimated_value' => 4500,
            ])
            ->assertRedirect(route('admin.leads.index'));

        $lead = Lead::query()->where('email', 'liam@brooks.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.leads.convert', $lead))
            ->assertRedirect();

        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'status' => 'converted']);
        $this->assertDatabaseHas('clients', ['company_name' => 'Brooks Media', 'email' => 'liam@brooks.test']);
    }

    public function test_admin_can_manage_projects_tasks_invoices_and_expenses(): void
    {
        $admin = User::factory()->create();
        $client = Client::query()->create([
            'company_name' => 'Summit Brands',
            'contact_name' => 'Nora',
            'email' => 'nora@summit.test',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'client_id' => $client->id,
                'title' => 'Q4 Retention Automation',
                'status' => 'in_progress',
                'priority' => 'high',
                'budget' => 5000,
                'progress' => 30,
            ])
            ->assertRedirect();

        $project = Project::query()->where('title', 'Q4 Retention Automation')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.projects.index', ['view' => 'kanban']))
            ->assertStatus(200)
            ->assertSee('Q4 Retention Automation');

        $this->actingAs($admin)
            ->post(route('admin.tasks.store'), [
                'project_id' => $project->id,
                'title' => 'Configure DKIM records',
                'status' => 'pending',
                'priority' => 'high',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', ['project_id' => $project->id, 'title' => 'Configure DKIM records']);

        $this->actingAs($admin)
            ->post(route('admin.invoices.store'), [
                'invoice_number' => 'WM-2026-777',
                'client_id' => $client->id,
                'currency' => 'USD',
                'subtotal' => 2000,
                'tax_amount' => 200,
                'discount_amount' => 100,
                'paid_amount' => 500,
                'status' => 'partial',
                'issued_at' => now()->toDateString(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('invoices', [
            'invoice_number' => 'WM-2026-777',
            'total_amount' => 2100,
            'paid_amount' => 500,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.expenses.store'), [
                'title' => 'Cloud ESP Subscription',
                'category' => 'Software & Tools',
                'amount' => 150,
                'currency' => 'USD',
                'expense_date' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.expenses.index'));

        $this->assertDatabaseHas('expenses', ['title' => 'Cloud ESP Subscription']);

        $this->actingAs($admin)
            ->get(route('admin.analytics', ['range' => '30d']))
            ->assertStatus(200)
            ->assertSee('Analytics &amp; Reports', false)
            ->assertSee('Website &amp; Traffic Analytics', false)
            ->assertSee('Lead conversion funnel');
    }

    public function test_public_page_views_campaigns_settings_and_csv_exports_work(): void
    {
        $admin = User::factory()->create();

        $this->get(route('home'))->assertStatus(200);
        $this->assertDatabaseHas('page_views', ['path' => '/']);

        $this->actingAs($admin)
            ->post(route('admin.campaigns.store'), [
                'name' => 'Q4 Welcome Series',
                'platform' => 'Klaviyo',
                'sent_count' => 5000,
                'delivered_count' => 4950,
                'open_rate' => 41.5,
                'click_rate' => 5.8,
                'bounce_rate' => 1.0,
                'unsubscribe_rate' => 0.2,
                'status' => 'completed',
            ])
            ->assertRedirect(route('admin.campaigns.index'));

        $this->assertDatabaseHas('campaigns', ['name' => 'Q4 Welcome Series', 'platform' => 'Klaviyo']);

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'ga4_measurement_id' => 'G-TEST123456',
                'default_currency' => 'USD',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertDatabaseHas('settings', ['key' => 'ga4_measurement_id', 'value' => 'G-TEST123456']);

        $this->actingAs($admin)
            ->get(route('admin.exports.download', 'campaigns'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('admin.exports.download', 'overview'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_super_admin_can_manage_users_and_roles(): void
    {
        $superRole = Role::query()->create(['name' => 'Super Admin', 'slug' => Role::SUPER_ADMIN]);
        $pmRole = Role::query()->create(['name' => 'Project Manager', 'slug' => Role::PROJECT_MANAGER]);
        $admin = User::factory()->create(['role_id' => $superRole->id]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Sara Ali',
                'email' => 'sara@wemailers.com',
                'role_id' => $pmRole->id,
                'password' => 'Password123!',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'sara@wemailers.com')->firstOrFail();
        $this->assertSame($pmRole->id, $created->role_id);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}

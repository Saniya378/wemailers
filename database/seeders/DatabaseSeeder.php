<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Client;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Permission;
use App\Models\Project;
use App\Models\Role;
use App\Models\ServiceItem;
use App\Models\Task;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rolesData = [
            ['name' => 'Super Admin', 'slug' => Role::SUPER_ADMIN, 'description' => 'Full unrestricted access to all system modules and settings.'],
            ['name' => 'Admin', 'slug' => Role::ADMIN, 'description' => 'Manage operations, CRM, projects, team, and website content.'],
            ['name' => 'Project Manager', 'slug' => Role::PROJECT_MANAGER, 'description' => 'Manage projects, timelines, deliverables, and team tasks.'],
            ['name' => 'Account Manager', 'slug' => Role::ACCOUNT_MANAGER, 'description' => 'Manage clients, leads, inquiries, and proposals.'],
            ['name' => 'Finance Manager', 'slug' => Role::FINANCE_MANAGER, 'description' => 'Manage invoices, payments, expenses, and financial reports.'],
            ['name' => 'Team Member', 'slug' => Role::TEAM_MEMBER, 'description' => 'View assigned projects, tasks, and attendance records.'],
            ['name' => 'Client', 'slug' => Role::CLIENT, 'description' => 'Restricted portal access to own projects, deliverables, and invoices.'],
        ];

        $roles = [];
        foreach ($rolesData as $role) {
            $roles[$role['slug']] = Role::query()->updateOrCreate(['slug' => $role['slug']], $role);
        }

        $permissionsData = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'Dashboard'],
            ['name' => 'Manage Inquiries', 'slug' => 'inquiries.manage', 'module' => 'CRM'],
            ['name' => 'Manage Clients', 'slug' => 'clients.manage', 'module' => 'CRM'],
            ['name' => 'Manage Leads', 'slug' => 'leads.manage', 'module' => 'Sales'],
            ['name' => 'Manage Projects', 'slug' => 'projects.manage', 'module' => 'Operations'],
            ['name' => 'Manage Tasks', 'slug' => 'tasks.manage', 'module' => 'Operations'],
            ['name' => 'Manage Team', 'slug' => 'team.manage', 'module' => 'HR & Team'],
            ['name' => 'Manage Services', 'slug' => 'services.manage', 'module' => 'CMS'],
            ['name' => 'Manage Finance', 'slug' => 'finance.manage', 'module' => 'Finance'],
            ['name' => 'Manage Roles & Permissions', 'slug' => 'rbac.manage', 'module' => 'Security'],
            ['name' => 'View Audit Logs', 'slug' => 'audit.view', 'module' => 'Security'],
        ];

        $permissions = [];
        foreach ($permissionsData as $perm) {
            $permissions[$perm['slug']] = Permission::query()->updateOrCreate(['slug' => $perm['slug']], $perm);
        }

        $roles[Role::ADMIN]->permissions()->sync(collect($permissions)->except(['rbac.manage'])->pluck('id'));
        $roles[Role::PROJECT_MANAGER]->permissions()->sync([
            $permissions['dashboard.view']->id,
            $permissions['projects.manage']->id,
            $permissions['tasks.manage']->id,
        ]);
        $roles[Role::ACCOUNT_MANAGER]->permissions()->sync([
            $permissions['dashboard.view']->id,
            $permissions['inquiries.manage']->id,
            $permissions['clients.manage']->id,
            $permissions['leads.manage']->id,
        ]);
        $roles[Role::FINANCE_MANAGER]->permissions()->sync([
            $permissions['dashboard.view']->id,
            $permissions['finance.manage']->id,
        ]);
        $roles[Role::TEAM_MEMBER]->permissions()->sync([
            $permissions['dashboard.view']->id,
            $permissions['tasks.manage']->id,
        ]);

        $admin = User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@wemailers.com')],
            [
                'role_id' => $roles[Role::SUPER_ADMIN]->id,
                'name' => 'WeMailers Admin',
                'password' => env('ADMIN_PASSWORD', 'WeMailers@2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        foreach (TeamMember::defaultMembers() as $member) {
            TeamMember::query()->updateOrCreate(['name' => $member['name']], $member);
        }

        foreach (ServiceItem::defaultServices() as $service) {
            ServiceItem::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        $this->seedDemoData($admin);
    }

    private function seedDemoData(User $admin): void
    {
        if (Client::query()->exists()) {
            return;
        }

        $northstar = Client::query()->create([
            'company_name' => 'Northstar SaaS Inc.',
            'contact_name' => 'Elena Vance',
            'email' => 'elena@northstar-demo.test',
            'country' => 'United States',
            'status' => 'active',
            'account_manager_id' => $admin->id,
            'is_demo' => true,
        ]);

        $nordic = Client::query()->create([
            'company_name' => 'Nordic Commerce Group',
            'contact_name' => 'Henrik Lind',
            'email' => 'henrik@nordic-demo.test',
            'country' => 'Sweden',
            'status' => 'active',
            'account_manager_id' => $admin->id,
            'is_demo' => true,
        ]);

        Lead::query()->insert([
            [
                'name' => 'Marcus Sterling',
                'email' => 'marcus@sterling-demo.test',
                'company' => 'Sterling Logistics',
                'source' => 'Website Form',
                'status' => 'new',
                'estimated_value' => 3200,
                'assigned_to' => $admin->id,
                'is_demo' => true,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Clara Chen',
                'email' => 'clara@verve-demo.test',
                'company' => 'Verve Retail',
                'source' => 'LinkedIn',
                'status' => 'proposal_sent',
                'estimated_value' => 5400,
                'assigned_to' => $admin->id,
                'is_demo' => true,
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(1),
            ],
            [
                'name' => 'David Miller',
                'email' => 'david@apex-demo.test',
                'company' => 'Apex FinTech',
                'source' => 'Referral',
                'status' => 'converted',
                'estimated_value' => 7500,
                'assigned_to' => $admin->id,
                'is_demo' => true,
                'created_at' => now()->subDays(14),
                'updated_at' => now()->subDays(3),
            ],
        ]);

        $projectOne = Project::query()->create([
            'client_id' => $northstar->id,
            'manager_id' => $admin->id,
            'title' => 'Lifecycle Email & Deliverability Overhaul',
            'status' => 'in_progress',
            'priority' => 'high',
            'budget' => 4800,
            'progress' => 65,
            'start_date' => now()->subDays(15),
            'deadline' => now()->addDays(12),
            'is_demo' => true,
        ]);

        $projectTwo = Project::query()->create([
            'client_id' => $nordic->id,
            'manager_id' => $admin->id,
            'title' => 'Klaviyo Retention Flows Setup',
            'status' => 'completed',
            'priority' => 'medium',
            'budget' => 3600,
            'progress' => 100,
            'start_date' => now()->subDays(35),
            'deadline' => now()->subDays(5),
            'is_demo' => true,
        ]);

        Task::query()->insert([
            [
                'project_id' => $projectOne->id,
                'assigned_to' => $admin->id,
                'title' => 'Verify DMARC & DKIM alignment across sending subdomains',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(3),
                'is_demo' => true,
                'created_at' => now()->subDays(4),
                'updated_at' => now(),
            ],
            [
                'project_id' => $projectOne->id,
                'assigned_to' => $admin->id,
                'title' => 'QA welcome & onboarding sequence in staging',
                'status' => 'pending',
                'priority' => 'medium',
                'due_date' => now()->addDays(7),
                'is_demo' => true,
                'created_at' => now()->subDays(2),
                'updated_at' => now(),
            ],
        ]);

        Invoice::query()->insert([
            [
                'invoice_number' => 'WM-2026-001',
                'client_id' => $nordic->id,
                'currency' => 'USD',
                'subtotal' => 3600,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => 3600,
                'paid_amount' => 3600,
                'status' => 'paid',
                'issued_at' => now()->subDays(18),
                'due_at' => now()->subDays(4),
                'is_demo' => true,
                'created_at' => now()->subDays(18),
                'updated_at' => now()->subDays(4),
            ],
            [
                'invoice_number' => 'WM-2026-002',
                'client_id' => $northstar->id,
                'currency' => 'USD',
                'subtotal' => 2400,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => 2400,
                'paid_amount' => 0,
                'status' => 'sent',
                'issued_at' => now()->subDays(5),
                'due_at' => now()->addDays(10),
                'is_demo' => true,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
        ]);

        Expense::query()->create([
            'title' => 'ESP & Deliverability Testing Infrastructure',
            'category' => 'Software & Tools',
            'amount' => 420,
            'currency' => 'USD',
            'expense_date' => now()->subDays(7),
            'recorded_by' => $admin->id,
            'is_demo' => true,
        ]);

        if (Campaign::query()->doesntExist()) {
            Campaign::query()->insert([
                [
                    'client_id' => $northstar->id,
                    'name' => 'Welcome Series',
                    'platform' => 'Klaviyo',
                    'sent_count' => 8400,
                    'delivered_count' => 8316,
                    'open_rate' => 42.80,
                    'click_rate' => 6.40,
                    'bounce_rate' => 1.00,
                    'unsubscribe_rate' => 0.20,
                    'status' => 'completed',
                    'sent_at' => now()->subDays(10),
                    'is_demo' => true,
                    'created_at' => now()->subDays(10),
                    'updated_at' => now()->subDays(10),
                ],
                [
                    'client_id' => $nordic->id,
                    'name' => 'Spring Promotion',
                    'platform' => 'Mailchimp',
                    'sent_count' => 12100,
                    'delivered_count' => 11950,
                    'open_rate' => 36.20,
                    'click_rate' => 4.90,
                    'bounce_rate' => 1.24,
                    'unsubscribe_rate' => 0.31,
                    'status' => 'completed',
                    'sent_at' => now()->subDays(5),
                    'is_demo' => true,
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subDays(5),
                ],
                [
                    'client_id' => $northstar->id,
                    'name' => 'Monthly Newsletter',
                    'platform' => 'Brevo',
                    'sent_count' => 6750,
                    'delivered_count' => 6680,
                    'open_rate' => 39.10,
                    'click_rate' => 5.20,
                    'bounce_rate' => 1.04,
                    'unsubscribe_rate' => 0.18,
                    'status' => 'scheduled',
                    'sent_at' => now()->addDays(2),
                    'is_demo' => true,
                    'created_at' => now()->subDays(1),
                    'updated_at' => now()->subDays(1),
                ],
            ]);
        }
    }
}

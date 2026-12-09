<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\PageView;
use App\Models\Project;
use App\Models\ServiceItem;
use App\Models\Setting;
use App\Models\Task;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $range = (string) $request->query('range', '30d');
        $startDate = $this->resolveStartDate($range);

        $visitors = PageView::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $newLeads = Lead::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $unreadInquiries = ContactInquiry::query()
            ->where('status', ContactInquiry::STATUS_NEW)
            ->count();

        $activeClients = Client::query()->where('status', 'active')->count();

        $revenue = (float) Invoice::query()
            ->when($startDate, fn ($q) => $q->where('issued_at', '>=', $startDate->toDateString()))
            ->sum('paid_amount');

        $totalLeadsAll = Lead::query()->count();
        $wonLeadsAll = Lead::query()->where('status', 'converted')->count();
        $conversionRate = $totalLeadsAll > 0 ? round(($wonLeadsAll / $totalLeadsAll) * 100, 1) : 0;

        $openTasks = Task::query()->where('status', '!=', 'completed')->count();
        $overdueTasks = Task::query()
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->count();

        $overdueInvoices = Invoice::query()
            ->where('status', 'overdue')
            ->orWhere(function ($q): void {
                $q->whereIn('status', ['sent', 'partial'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now()->toDateString());
            })
            ->count();

        // 4-week Traffic & Leads trend points
        $trendPoints = collect(range(3, 0))->map(function (int $weeksAgo): array {
            $from = now()->subWeeks($weeksAgo + 1)->startOfDay();
            $to = now()->subWeeks($weeksAgo)->endOfDay();

            return [
                'label' => 'W'.(4 - $weeksAgo),
                'visits' => PageView::query()->whereBetween('created_at', [$from, $to])->count(),
                'leads' => Lead::query()->whereBetween('created_at', [$from, $to])->count(),
            ];
        })->values();

        // Lead sources breakdown
        $leadSources = Lead::query()
            ->select(DB::raw("COALESCE(NULLIF(source, ''), 'Direct') as source_name"), DB::raw('COUNT(*) as total'))
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->groupBy('source_name')
            ->orderByDesc('total')
            ->get();

        $leadSourcesTotal = max(1, (int) $leadSources->sum('total'));

        // Suggested Alerts (Page 3 & 9)
        $alerts = [];
        if ($unreadInquiries > 0) {
            $alerts[] = ['text' => "{$unreadInquiries} new website inquiry awaiting review.", 'href' => route('admin.inquiries.index', ['status' => 'new'])];
        }
        if ($overdueTasks > 0) {
            $alerts[] = ['text' => "{$overdueTasks} task(s) are past their due date.", 'href' => route('admin.tasks.index')];
        }
        if ($overdueInvoices > 0) {
            $alerts[] = ['text' => "{$overdueInvoices} invoice(s) are overdue.", 'href' => route('admin.invoices.index', ['status' => 'overdue'])];
        }
        if (empty(Setting::getValue('ga4_measurement_id'))) {
            $alerts[] = ['text' => 'Google Analytics 4 is not configured yet (using first-party tracking).', 'href' => route('admin.settings.index')];
        }

        return view('admin.dashboard', [
            'range' => $range,
            'rangeOptions' => [
                'today' => 'Today',
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                'year' => 'This year',
                'all' => 'All time',
            ],
            'kpis' => [
                'visitors' => $visitors,
                'new_leads' => $newLeads,
                'unread_inquiries' => $unreadInquiries,
                'active_clients' => $activeClients,
                'revenue' => $revenue,
                'conversion_rate' => $conversionRate,
                'open_tasks' => $openTasks,
            ],
            'trendPoints' => $trendPoints,
            'leadSources' => $leadSources,
            'leadSourcesTotal' => $leadSourcesTotal,
            'alerts' => $alerts,
            'activeProjects' => Project::query()->with('client')->where('status', '!=', 'completed')->orderBy('deadline')->limit(4)->get(),
            'recentClients' => Client::query()->latest()->limit(4)->get(),
            'recentLeads' => Lead::query()->latest()->limit(3)->get(),
            'recentInquiries' => ContactInquiry::query()->latest()->limit(3)->get(),
            'recentInvoices' => Invoice::query()->with('client')->latest('issued_at')->limit(3)->get(),
            'recentCampaigns' => Campaign::query()->latest('sent_at')->limit(3)->get(),
            'teamMembers' => TeamMember::query()->active()->ordered()->limit(4)->get(),
            'services' => ServiceItem::query()->active()->ordered()->limit(6)->get(),
        ]);
    }

    private function resolveStartDate(string $range): ?Carbon
    {
        return match ($range) {
            'today' => now()->startOfDay(),
            '7d' => now()->subDays(7),
            '30d' => now()->subDays(30),
            'year' => now()->startOfYear(),
            default => null,
        };
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\PageView;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $range = (string) $request->query('range', '30d');
        $startDate = $this->resolveStartDate($range);

        // 1. Website & Traffic Analytics (Page 3)
        $totalPageViews = PageView::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $uniqueSessions = PageView::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->whereNotNull('session_id')
            ->distinct('session_id')
            ->count('session_id');

        $topPages = PageView::query()
            ->select('path', DB::raw('COUNT(*) as visits'))
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit(6)
            ->get();

        $trafficSources = PageView::query()
            ->select('source', DB::raw('COUNT(*) as visits'))
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->groupBy('source')
            ->orderByDesc('visits')
            ->get();

        // Monthly lead generation (last 6 months)
        $monthlyLeads = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $month = now()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'count' => Lead::query()
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
                    + ContactInquiry::query()
                        ->whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->count(),
            ];
        })->values();

        // 2. Lead Conversion Funnel (Page 4)
        $funnel = [
            ['label' => 'Website Visitors', 'count' => $totalPageViews],
            ['label' => 'Inquiries & New Leads', 'count' => Lead::query()->count() + ContactInquiry::query()->count()],
            ['label' => 'Qualified / Contacted', 'count' => Lead::query()->whereIn('status', ['contacted', 'meeting_scheduled', 'proposal_sent', 'negotiation', 'converted'])->count()],
            ['label' => 'Proposal Sent', 'count' => Lead::query()->whereIn('status', ['proposal_sent', 'negotiation', 'converted'])->count()],
            ['label' => 'Won / Converted', 'count' => Lead::query()->where('status', 'converted')->count()],
        ];

        // 3. Campaign Summary (Page 5)
        $campaignSummary = [
            'count' => Campaign::query()->count(),
            'sent' => (int) Campaign::query()->sum('sent_count'),
            'avg_open' => round((float) (Campaign::query()->avg('open_rate') ?? 0), 1),
            'avg_click' => round((float) (Campaign::query()->avg('click_rate') ?? 0), 1),
        ];

        // 4. Financial Analytics (Page 6, permission-gated in view)
        $revenue = (float) Invoice::query()
            ->when($startDate, fn ($q) => $q->where('issued_at', '>=', $startDate->toDateString()))
            ->sum('paid_amount');
        $expenses = (float) Expense::query()
            ->when($startDate, fn ($q) => $q->where('expense_date', '>=', $startDate->toDateString()))
            ->sum('amount');
        $outstanding = (float) Invoice::query()
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as balance')
            ->value('balance');

        return view('admin.analytics.index', [
            'range' => $range,
            'rangeOptions' => [
                'today' => 'Today',
                '7d' => 'Last 7 days',
                '30d' => 'Last 30 days',
                'year' => 'This year',
                'all' => 'All time',
            ],
            'traffic' => [
                'page_views' => $totalPageViews,
                'unique_sessions' => $uniqueSessions,
                'top_pages' => $topPages,
                'sources' => $trafficSources,
            ],
            'monthlyLeads' => $monthlyLeads,
            'funnel' => $funnel,
            'campaignSummary' => $campaignSummary,
            'finance' => [
                'revenue' => $revenue,
                'expenses' => $expenses,
                'net_profit' => $revenue - $expenses,
                'outstanding' => $outstanding,
                'active_clients' => Client::query()->where('status', 'active')->count(),
            ],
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

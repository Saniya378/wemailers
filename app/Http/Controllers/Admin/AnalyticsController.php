<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientReview;
use App\Models\ContactInquiry;
use App\Models\PageView;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $range = (string) $request->query('range', '30d');
        $startDate = $this->resolveStartDate($range);

        $totalPageViews = PageView::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $uniqueSessions = PageView::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->whereNotNull('session_id')
            ->distinct('session_id')
            ->count('session_id');

        $monthlyInquiries = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $month = now()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'count' => ContactInquiry::query()
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        })->values();

        $agencySummary = [
            'active_clients' => Client::query()->where('status', 'active')->count(),
            'active_projects' => Project::query()->where('status', '!=', 'completed')->count(),
            'completed_projects' => Project::query()->where('status', 'completed')->count(),
            'published_reviews' => ClientReview::query()->published()->count(),
        ];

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
            ],
            'monthlyInquiries' => $monthlyInquiries,
            'agencySummary' => $agencySummary,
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

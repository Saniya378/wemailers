<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientReview;
use App\Models\ContactInquiry;
use App\Models\PageView;
use App\Models\Project;
use App\Models\ServiceItem;
use App\Models\Setting;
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

        $totalInquiries = ContactInquiry::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->count();

        $unreadInquiries = ContactInquiry::query()
            ->where('status', ContactInquiry::STATUS_NEW)
            ->count();

        $activeClients = Client::query()->where('status', 'active')->count();
        $pendingReviewsCount = ClientReview::query()->where('is_published', false)->count();

        // 4-week Traffic & Inquiries trend points
        $trendPoints = collect(range(3, 0))->map(function (int $weeksAgo): array {
            $from = now()->subWeeks($weeksAgo + 1)->startOfDay();
            $to = now()->subWeeks($weeksAgo)->endOfDay();

            return [
                'label' => 'W'.(4 - $weeksAgo),
                'visits' => PageView::query()->whereBetween('created_at', [$from, $to])->count(),
                'inquiries' => ContactInquiry::query()->whereBetween('created_at', [$from, $to])->count(),
            ];
        })->values();

        // Traffic sources breakdown
        $trafficSources = PageView::query()
            ->select(DB::raw("COALESCE(NULLIF(source, ''), 'Direct') as source_name"), DB::raw('COUNT(*) as total'))
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->groupBy('source_name')
            ->orderByDesc('total')
            ->get();

        $trafficSourcesTotal = max(1, (int) $trafficSources->sum('total'));

        $alerts = [];
        if ($unreadInquiries > 0) {
            $alerts[] = ['text' => "{$unreadInquiries} new website inquiry awaiting review.", 'href' => route('admin.inquiries.index', ['status' => 'new'])];
        }
        if ($pendingReviewsCount > 0) {
            $alerts[] = ['text' => "{$pendingReviewsCount} client review(s) pending approval.", 'href' => route('admin.reviews.index')];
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
                'active_clients' => $activeClients,
                'inquiries' => $totalInquiries,
                'unread_inquiries' => $unreadInquiries,
            ],
            'trendPoints' => $trendPoints,
            'trafficSources' => $trafficSources,
            'trafficSourcesTotal' => $trafficSourcesTotal,
            'alerts' => $alerts,
            'activeProjects' => Project::query()->with('client')->where('status', '!=', 'completed')->orderBy('deadline')->limit(4)->get(),
            'recentInquiries' => ContactInquiry::query()->latest()->limit(4)->get(),
            'recentReviews' => ClientReview::query()->latest()->limit(4)->get(),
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

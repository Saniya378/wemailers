<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignRequest;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $platform = (string) $request->query('platform', '');
        $status = (string) $request->query('status', '');

        $campaigns = Campaign::query()
            ->with('client')
            ->when($platform !== '', fn ($q) => $q->where('platform', $platform))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('sent_at')
            ->paginate(15)
            ->withQueryString();

        $integrations = [
            ['name' => 'Mailchimp', 'key' => 'esp_mailchimp_connected'],
            ['name' => 'Klaviyo', 'key' => 'esp_klaviyo_connected'],
            ['name' => 'Brevo', 'key' => 'esp_brevo_connected'],
            ['name' => 'HubSpot', 'key' => 'esp_hubspot_connected'],
            ['name' => 'SendChill', 'key' => 'esp_sendchill_connected'],
        ];

        return view('admin.campaigns.index', [
            'campaigns' => $campaigns,
            'clients' => Client::query()->orderBy('company_name')->get(),
            'integrations' => collect($integrations)->map(fn (array $item): array => [
                'name' => $item['name'],
                'connected' => Setting::getValue($item['key']) === '1',
            ]),
            'filters' => ['platform' => $platform, 'status' => $status],
        ]);
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $campaign = Campaign::query()->create($request->validated());
        AuditLog::record('campaign.created', $campaign, ['name' => $campaign->name]);

        return redirect()
            ->route('admin.campaigns.index')
            ->with('admin_success', 'Campaign record added.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        AuditLog::record('campaign.deleted', $campaign, ['name' => $campaign->name]);
        $campaign->delete();

        return redirect()
            ->route('admin.campaigns.index')
            ->with('admin_success', 'Campaign record deleted.');
    }
}

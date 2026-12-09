<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'ga4Id' => Setting::getValue('ga4_measurement_id', ''),
            'gscProperty' => Setting::getValue('gsc_property_url', ''),
            'defaultCurrency' => Setting::getValue('default_currency', 'USD'),
            'integrations' => [
                'esp_mailchimp_connected' => ['label' => 'Mailchimp API', 'connected' => Setting::getValue('esp_mailchimp_connected') === '1'],
                'esp_klaviyo_connected' => ['label' => 'Klaviyo API', 'connected' => Setting::getValue('esp_klaviyo_connected') === '1'],
                'esp_brevo_connected' => ['label' => 'Brevo API', 'connected' => Setting::getValue('esp_brevo_connected') === '1'],
                'esp_hubspot_connected' => ['label' => 'HubSpot API', 'connected' => Setting::getValue('esp_hubspot_connected') === '1'],
                'esp_sendchill_connected' => ['label' => 'SendChill API', 'connected' => Setting::getValue('esp_sendchill_connected') === '1'],
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ga4_measurement_id' => ['nullable', 'string', 'max:40'],
            'gsc_property_url' => ['nullable', 'url', 'max:255'],
            'default_currency' => ['required', 'in:USD,EUR,GBP,PKR,AED'],
        ]);

        Setting::setValue('ga4_measurement_id', $validated['ga4_measurement_id'] ?? '');
        Setting::setValue('gsc_property_url', $validated['gsc_property_url'] ?? '');
        Setting::setValue('default_currency', $validated['default_currency']);

        AuditLog::record('settings.updated');

        return redirect()
            ->route('admin.settings.index')
            ->with('admin_success', 'Settings saved.');
    }
}

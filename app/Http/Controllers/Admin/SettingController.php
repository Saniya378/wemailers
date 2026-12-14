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
            'linkedinUrl' => Setting::getValue('linkedin_url', ''),
            'facebookUrl' => Setting::getValue('facebook_url', ''),
            'whatsappUrl' => Setting::getValue('whatsapp_url', ''),
            'contactEmail' => Setting::getValue('contact_email', ''),
            'contactPhone' => Setting::getValue('contact_phone', ''),
            'contactAddress' => Setting::getValue('contact_address', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ga4_measurement_id' => ['nullable', 'string', 'max:40'],
            'gsc_property_url' => ['nullable', 'url', 'max:255'],
            'default_currency' => ['required', 'in:USD,EUR,GBP,PKR,AED'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_url' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_address' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::setValue('ga4_measurement_id', $validated['ga4_measurement_id'] ?? '');
        Setting::setValue('gsc_property_url', $validated['gsc_property_url'] ?? '');
        Setting::setValue('default_currency', $validated['default_currency']);
        Setting::setValue('linkedin_url', $validated['linkedin_url'] ?? '');
        Setting::setValue('facebook_url', $validated['facebook_url'] ?? '');
        Setting::setValue('whatsapp_url', $validated['whatsapp_url'] ?? '');
        Setting::setValue('contact_email', $validated['contact_email'] ?? '');
        Setting::setValue('contact_phone', $validated['contact_phone'] ?? '');
        Setting::setValue('contact_address', $validated['contact_address'] ?? '');

        AuditLog::record('settings.updated');

        return redirect()
            ->route('admin.settings.index')
            ->with('admin_success', 'Settings saved.');
    }
}

@extends('layouts.admin')

@section('title', 'Settings — WeMailers Admin')
@section('heading', 'Settings')

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
            @csrf

            <h2 class="font-display text-base font-bold text-brand-navy">Analytics &amp; General Settings</h2>

            <div>
                <label for="ga4_measurement_id" class="block text-sm font-semibold text-brand-navy">Google Analytics 4 Measurement ID</label>
                <input id="ga4_measurement_id" name="ga4_measurement_id" type="text" value="{{ old('ga4_measurement_id', $ga4Id) }}" placeholder="G-XXXXXXXXXX" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 font-mono text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <p class="mt-1 text-xs text-gray-500">Injected automatically on public pages in production.</p>
            </div>

            <div>
                <label for="gsc_property_url" class="block text-sm font-semibold text-brand-navy">Google Search Console Property URL</label>
                <input id="gsc_property_url" name="gsc_property_url" type="url" value="{{ old('gsc_property_url', $gscProperty) }}" placeholder="https://wemailers.com" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>

            <div>
                <label for="default_currency" class="block text-sm font-semibold text-brand-navy">Default Currency</label>
                <select id="default_currency" name="default_currency" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['USD', 'EUR', 'GBP', 'PKR', 'AED'] as $curr)
                        <option value="{{ $curr }}" @selected(old('default_currency', $defaultCurrency) === $curr)>{{ $curr }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-5 border-t border-surface-border pt-5 sm:grid-cols-2">
                <div>
                    <label for="linkedin_url" class="block text-sm font-semibold text-brand-navy">Company LinkedIn URL</label>
                    <input id="linkedin_url" name="linkedin_url" type="url" value="{{ old('linkedin_url', $linkedinUrl) }}" placeholder="https://www.linkedin.com/company/wemailer-pvt-limited/" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                </div>
                <div>
                    <label for="facebook_url" class="block text-sm font-semibold text-brand-navy">Company Facebook URL</label>
                    <input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $facebookUrl) }}" placeholder="https://www.facebook.com/wemailers" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label for="whatsapp_url" class="block text-sm font-semibold text-brand-navy">Company WhatsApp Number or URL</label>
                    <input id="whatsapp_url" name="whatsapp_url" type="text" value="{{ old('whatsapp_url', $whatsappUrl) }}" placeholder="03001234567 or https://wa.me/923001234567" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <p class="mt-1 text-xs text-gray-500">Enter a direct WhatsApp number (e.g. 03001234567 or +923001234567) or a full wa.me link.</p>
                </div>
            </div>

            <div class="grid gap-5 border-t border-surface-border pt-5 sm:grid-cols-2">
                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-brand-navy">Footer Contact Email</label>
                    <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $contactEmail) }}" placeholder="hello@wemailers.com" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                </div>
                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-brand-navy">Footer Contact Phone</label>
                    <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $contactPhone) }}" placeholder="+92 300 000 0000" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label for="contact_address" class="block text-sm font-semibold text-brand-navy">Footer Address / Location</label>
                    <input id="contact_address" name="contact_address" type="text" value="{{ old('contact_address', $contactAddress) }}" placeholder="Lahore, Pakistan · Serving Global Clients" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                </div>
            </div>

            <div class="grid gap-5 border-t border-surface-border pt-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <h3 class="font-display text-sm font-bold text-brand-navy">API Configuration (Optional)</h3>
                    <p class="mt-0.5 text-xs text-gray-500">Optional API key and webhook/endpoint URL for external integrations.</p>
                </div>
                <div>
                    <label for="api_key" class="block text-sm font-semibold text-brand-navy">API Key (Optional)</label>
                    <input id="api_key" name="api_key" type="text" value="{{ old('api_key', $apiKey) }}" placeholder="wm_live_xxxxxxxxxxxx" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 font-mono text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @error('api_key') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="api_endpoint_url" class="block text-sm font-semibold text-brand-navy">API / Webhook URL (Optional)</label>
                    <input id="api_endpoint_url" name="api_endpoint_url" type="url" value="{{ old('api_endpoint_url', $apiEndpointUrl) }}" placeholder="https://api.example.com/v1" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @error('api_endpoint_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="rounded-full bg-brand-primary px-7 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                Save Settings
            </button>
        </form>
    </div>
@endsection

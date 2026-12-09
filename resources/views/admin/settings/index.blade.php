@extends('layouts.admin')

@section('title', 'Settings — WeMailers Admin')
@section('heading', 'Settings & Integrations')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8 lg:col-span-7">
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

            <button type="submit" class="rounded-full bg-brand-primary px-7 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                Save Settings
            </button>
        </form>

        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-5">
            <h2 class="font-display text-base font-bold text-brand-navy">ESP &amp; CRM Integrations</h2>
            <p class="mt-1 text-xs text-gray-500">Credentials are stored securely via environment configuration; never exposed to the browser.</p>

            <ul class="mt-5 divide-y divide-surface-border">
                @foreach ($integrations as $item)
                    <li class="flex items-center justify-between py-3 text-sm">
                        <span class="font-medium text-brand-navy">{{ $item['label'] }}</span>
                        <span @class([
                            'rounded-full px-2.5 py-1 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-700' => $item['connected'],
                            'bg-gray-100 text-gray-500' => ! $item['connected'],
                        ])>
                            {{ $item['connected'] ? 'Connected' : 'Not Connected' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection

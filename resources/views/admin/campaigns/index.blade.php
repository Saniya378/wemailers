@extends('layouts.admin')

@section('title', 'Campaigns — WeMailers Admin')
@section('heading', 'Email & Marketing Campaigns')

@section('content')
    {{-- Add Campaign Record + Export --}}
    <div class="mb-6 rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-sm font-bold text-brand-navy">Add Campaign Record</h2>
            <a href="{{ route('admin.exports.download', 'campaigns') }}" class="rounded-full border border-surface-border px-3.5 py-1.5 text-xs font-semibold text-brand-navy hover:border-brand-primary">Export CSV</a>
        </div>

        <form method="POST" action="{{ route('admin.campaigns.store') }}" class="mt-4 grid gap-3 sm:grid-cols-12">
            @csrf
            <div class="sm:col-span-3">
                <input type="text" name="name" required placeholder="Campaign name..." class="w-full rounded-xl border border-surface-border px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <select name="platform" required class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['WeMailers', 'Mailchimp', 'Klaviyo', 'Brevo', 'HubSpot', 'SendChill'] as $plat)
                        <option value="{{ $plat }}">{{ $plat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <input type="number" name="sent_count" min="0" value="0" required placeholder="Sent" class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <input type="hidden" name="delivered_count" value="0">
            </div>
            <div class="sm:col-span-1">
                <input type="number" step="0.1" name="open_rate" min="0" max="100" value="0" required placeholder="Open %" class="w-full rounded-xl border border-surface-border px-2.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div class="sm:col-span-1">
                <input type="number" step="0.1" name="click_rate" min="0" max="100" value="0" required placeholder="Click %" class="w-full rounded-xl border border-surface-border px-2.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <input type="hidden" name="bounce_rate" value="0">
                <input type="hidden" name="unsubscribe_rate" value="0">
            </div>
            <div class="sm:col-span-2">
                <select name="status" class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="completed">Completed</option>
                    <option value="scheduled">Scheduled</option>
                    <option value="active">Active</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="w-full rounded-xl bg-brand-primary px-3 py-2 text-sm font-semibold text-white hover:bg-brand-primary-hover">Add</button>
            </div>
        </form>
    </div>

    {{-- Campaign Overview Table (PDF Page 5) --}}
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Campaign</th>
                        <th class="px-5 py-3.5">Platform</th>
                        <th class="px-5 py-3.5">Sent</th>
                        <th class="px-5 py-3.5">Open rate</th>
                        <th class="px-5 py-3.5">Click rate</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($campaigns as $campaign)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-navy">{{ $campaign->name }}</p>
                                @if ($campaign->client)
                                    <p class="text-xs text-gray-500">{{ $campaign->client->company_name }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-gray-600">{{ $campaign->platform }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-brand-navy">{{ number_format($campaign->sent_count) }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-brand-navy">{{ $campaign->open_rate }}%</td>
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-brand-primary">{{ $campaign->click_rate }}%</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                                    'bg-emerald-50 text-emerald-700' => $campaign->status === 'completed',
                                    'bg-amber-50 text-amber-700' => $campaign->status === 'scheduled',
                                    'bg-blue-50 text-blue-700' => $campaign->status === 'active',
                                    'bg-gray-100 text-gray-600' => $campaign->status === 'draft',
                                ])>{{ $campaign->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs">
                                <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-sm text-gray-500">No campaigns recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($campaigns->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $campaigns->links() }}</div>
        @endif
    </div>

    {{-- Platform Integrations Status (PDF Page 5) --}}
    <div class="mt-6 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display text-base font-bold text-brand-navy">Platform Integrations</h2>
                <p class="text-xs text-gray-500">Official API connection status. Platforms show Not Connected until authenticated.</p>
            </div>
            <a href="{{ route('admin.settings.index') }}" class="text-xs font-semibold text-brand-primary hover:underline">Configure in Settings</a>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($integrations as $item)
                <div class="rounded-xl border border-surface-border bg-surface-light/60 p-4">
                    <p class="font-display text-sm font-bold text-brand-navy">{{ $item['name'] }}</p>
                    <p @class(['mt-1 text-xs font-semibold', 'text-emerald-700' => $item['connected'], 'text-gray-500' => ! $item['connected']])>
                        {{ $item['connected'] ? 'Connected' : 'Not Connected' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
@endsection

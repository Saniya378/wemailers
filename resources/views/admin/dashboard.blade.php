@extends('layouts.admin')

@section('title', 'Business Overview — WeMailers Admin')
@section('heading', 'Business overview')

@section('content')
    {{-- Header: Date Filter + Top CSV Exports --}}
    <div class="mb-6 flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
        <div class="flex flex-wrap items-center gap-2.5">
            <p class="text-sm text-gray-500 whitespace-nowrap">
                Performance snapshot <span class="mx-1 text-gray-300">|</span>
                <strong class="text-brand-navy">{{ $rangeOptions[$range] ?? 'Last 30 days' }}</strong>
            </p>
            <div class="flex flex-wrap items-center gap-1">
                @foreach ($rangeOptions as $key => $label)
                    <a
                        href="{{ route('admin.dashboard', ['range' => $key]) }}"
                        @class([
                            'rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap transition-colors',
                            'bg-brand-primary text-white shadow-xs' => $range === $key,
                            'border border-surface-border bg-white text-gray-600 hover:border-brand-primary/40 hover:text-brand-navy' => $range !== $key,
                        ])
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex shrink-0 flex-nowrap items-center gap-2 print:hidden">
            <a
                href="{{ route('admin.exports.download', 'overview') }}"
                class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-xl bg-brand-navy px-4 py-2 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-brand-primary"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Export Overview CSV</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-xl border border-surface-border bg-white px-4 py-2 text-xs font-semibold text-brand-navy shadow-2xs transition-colors hover:border-brand-primary/40 hover:bg-surface-light"
            >
                <svg class="h-4 w-4 shrink-0 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                <span>Print Report</span>
            </button>
        </div>
    </div>

    {{-- 6 Recommended Clickable Top-Level KPI Cards (PDF Page 2) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        <a href="{{ route('admin.analytics', ['range' => $range]) }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
            <p class="text-xs font-medium text-gray-500">Website visitors</p>
            <p class="mt-2 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($kpis['visitors']) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-gray-400">Page views tracked</p>
        </a>

        <a href="{{ route('admin.leads.index') }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
            <p class="text-xs font-medium text-gray-500">New leads</p>
            <p class="mt-2 font-display text-2xl font-extrabold text-brand-primary">{{ number_format($kpis['new_leads']) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-gray-400">{{ $kpis['unread_inquiries'] }} unread inquiries</p>
        </a>

        <a href="{{ route('admin.clients.index', ['status' => 'active']) }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
            <p class="text-xs font-medium text-gray-500">Active clients</p>
            <p class="mt-2 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($kpis['active_clients']) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-emerald-700">Paying accounts</p>
        </a>

        @if (auth()->user()->role_id === null || auth()->user()->hasPermission('finance.manage'))
            <a href="{{ route('admin.invoices.index') }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
                <p class="text-xs font-medium text-gray-500">Revenue</p>
                <p class="mt-2 font-display text-2xl font-extrabold text-emerald-700">${{ number_format($kpis['revenue']) }}</p>
                <p class="mt-1 text-[11px] font-semibold text-gray-400">Collected payments</p>
            </a>
        @endif

        <a href="{{ route('admin.analytics', ['range' => $range]) }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
            <p class="text-xs font-medium text-gray-500">Conversion rate</p>
            <p class="mt-2 font-display text-2xl font-extrabold text-brand-navy">{{ $kpis['conversion_rate'] }}%</p>
            <p class="mt-1 text-[11px] font-semibold text-gray-400">Leads to clients</p>
        </a>

        <a href="{{ route('admin.tasks.index') }}" class="rounded-2xl border border-surface-border bg-white p-5 shadow-2xs transition-all hover:border-brand-primary/40 hover:shadow-md">
            <p class="text-xs font-medium text-gray-500">Open tasks</p>
            <p class="mt-2 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($kpis['open_tasks']) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-gray-400">Needing action</p>
        </a>
    </div>

    {{-- Two Visual Charts Row --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Traffic & Leads Trend (Balanced SVG Line Chart) --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-base font-bold text-brand-navy">Traffic &amp; leads trend</h2>
                    <p class="text-xs text-gray-400">Last 4 weeks &middot; Units: count &middot; Source: database</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="inline-flex items-center gap-1.5 font-medium text-brand-navy"><span class="h-2.5 w-2.5 rounded-full bg-brand-primary"></span>Visits</span>
                    <span class="inline-flex items-center gap-1.5 font-medium text-gray-600"><span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span>Leads</span>
                </div>
            </div>

            @php
                $maxVal = max(1, (int) $trendPoints->max('visits'), (int) $trendPoints->max('leads'));
                $coordsVisits = [];
                $coordsLeads = [];
                foreach ($trendPoints as $i => $pt) {
                    $x = 65 + ($i * 125);
                    $yVisit = 130 - (int) round(($pt['visits'] / $maxVal) * 100);
                    $yLead = 130 - (int) round(($pt['leads'] / $maxVal) * 100);
                    $coordsVisits[] = "{$x},{$yVisit}";
                    $coordsLeads[] = "{$x},{$yLead}";
                }
            @endphp

            <div class="mt-4">
                <svg viewBox="0 0 500 160" class="h-44 w-full" role="img" aria-label="4-week traffic and leads trend chart">
                    <line x1="30" y1="130" x2="470" y2="130" stroke="#E5E7EB" stroke-width="1" />
                    <line x1="30" y1="80" x2="470" y2="80" stroke="#F3F4F6" stroke-width="1" stroke-dasharray="4 4" />
                    <line x1="30" y1="30" x2="470" y2="30" stroke="#F3F4F6" stroke-width="1" stroke-dasharray="4 4" />

                    <text x="20" y="133" text-anchor="end" fill="#9CA3AF" font-size="10">0</text>
                    <text x="20" y="34" text-anchor="end" fill="#9CA3AF" font-size="10">{{ $maxVal }}</text>

                    <polyline fill="none" stroke="#9CA3AF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ implode(' ', $coordsLeads) }}" />
                    <polyline fill="none" stroke="#B91C1C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" points="{{ implode(' ', $coordsVisits) }}" />

                    @foreach ($trendPoints as $i => $pt)
                        @php
                            $x = 65 + ($i * 125);
                            $yVisit = 130 - (int) round(($pt['visits'] / $maxVal) * 100);
                            $yLead = 130 - (int) round(($pt['leads'] / $maxVal) * 100);
                        @endphp
                        <circle cx="{{ $x }}" cy="{{ $yVisit }}" r="4.5" fill="#B91C1C" stroke="#ffffff" stroke-width="1.5" />
                        <circle cx="{{ $x }}" cy="{{ $yLead }}" r="3.5" fill="#6B7280" stroke="#ffffff" stroke-width="1.5" />
                        <text x="{{ $x }}" y="150" text-anchor="middle" fill="#6B7280" font-size="11">{{ $pt['label'] }} ({{ $pt['visits'] }} / {{ $pt['leads'] }})</text>
                    @endforeach
                </svg>
            </div>
        </div>

        {{-- Lead Sources Donut Chart --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-5">
            <h2 class="font-display text-base font-bold text-brand-navy">Lead sources</h2>
            <p class="text-xs text-gray-400">{{ $rangeOptions[$range] ?? 'Last 30 days' }} &middot; Source: CRM leads</p>

            @if ($leadSources->isEmpty())
                <div class="mt-8 rounded-xl border border-dashed border-surface-border p-6 text-center text-xs text-gray-500">
                    No lead source records in this period.
                </div>
            @else
                @php
                    $colors = ['#B91C1C', '#111827', '#D97706', '#059669', '#6B7280'];
                    $circumference = 2 * pi() * 44;
                    $offset = 0;
                @endphp
                <div class="mt-6 flex flex-col items-center justify-center gap-6 sm:flex-row">
                    <svg viewBox="0 0 120 120" class="h-32 w-32 shrink-0 -rotate-90" role="img" aria-label="Lead sources breakdown">
                        @foreach ($leadSources as $idx => $src)
                            @php
                                $pct = $src->total / $leadSourcesTotal;
                                $dash = $pct * $circumference;
                                $color = $colors[$idx % count($colors)];
                            @endphp
                            <circle
                                cx="60"
                                cy="60"
                                r="44"
                                fill="transparent"
                                stroke="{{ $color }}"
                                stroke-width="18"
                                stroke-dasharray="{{ $dash }} {{ $circumference }}"
                                stroke-dashoffset="-{{ $offset }}"
                            />
                            @php $offset += $dash; @endphp
                        @endforeach
                    </svg>

                    <ul class="w-full max-w-xs space-y-2.5 text-xs">
                        @foreach ($leadSources as $idx => $src)
                            @php
                                $pctLabel = round(($src->total / $leadSourcesTotal) * 100);
                                $color = $colors[$idx % count($colors)];
                            @endphp
                            <li class="flex items-center justify-between gap-4">
                                <span class="inline-flex items-center gap-2 font-medium text-brand-navy">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $color }}"></span>
                                    {{ $src->source_name }}
                                </span>
                                <span class="font-mono font-bold text-gray-600">{{ $pctLabel }}% ({{ $src->total }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    {{-- Alerts Strip (only shown when alerts exist) --}}
    @if (! empty($alerts))
        <div class="mt-6 rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
            <h2 class="font-display text-sm font-bold text-brand-navy">Alerts</h2>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                @foreach ($alerts as $alert)
                    <a href="{{ $alert['href'] }}" class="flex items-center justify-between rounded-xl border border-surface-border bg-surface-light/60 px-4 py-2.5 text-xs font-medium text-brand-navy transition-colors hover:border-brand-primary/40 hover:bg-white">
                        <span>{{ $alert['text'] }}</span>
                        <span class="font-semibold text-brand-primary">Review &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Complete Overview: One Section Per Core Admin Module --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- 1. Clients & Projects --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
            <div class="flex items-center justify-between border-b border-surface-border pb-3">
                <h2 class="font-display text-base font-bold text-brand-navy">Clients &amp; Active Projects</h2>
                <div class="flex gap-3 text-xs font-semibold">
                    <a href="{{ route('admin.clients.index') }}" class="text-gray-600 hover:text-brand-primary">Clients</a>
                    <a href="{{ route('admin.projects.index') }}" class="text-brand-primary hover:underline">Projects</a>
                </div>
            </div>
            <div class="mt-4 divide-y divide-surface-border">
                @forelse ($activeProjects as $project)
                    <a href="{{ route('admin.projects.show', $project) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-surface-light/60 sm:px-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-brand-navy">{{ $project->title }}</p>
                            <p class="text-xs text-gray-500">{{ $project->client?->company_name }} &middot; {{ $project->progress }}% complete</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-surface-light px-2.5 py-1 text-xs font-semibold text-brand-navy">{{ $project->deadline?->format('M j') ?? 'Ongoing' }}</span>
                    </a>
                @empty
                    <p class="py-4 text-xs text-gray-500">No active projects right now.</p>
                @endforelse
            </div>
        </div>

        {{-- 2. Leads & Website Inquiries --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
            <div class="flex items-center justify-between border-b border-surface-border pb-3">
                <h2 class="font-display text-base font-bold text-brand-navy">Leads &amp; Website Inquiries</h2>
                <div class="flex gap-3 text-xs font-semibold">
                    <a href="{{ route('admin.leads.index') }}" class="text-gray-600 hover:text-brand-primary">Leads</a>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-brand-primary hover:underline">Inquiries</a>
                </div>
            </div>
            <div class="mt-4 divide-y divide-surface-border">
                @foreach ($recentInquiries as $inquiry)
                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-surface-light/60 sm:px-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-brand-navy">{{ $inquiry->name }}</p>
                            <p class="text-xs text-gray-500">Web Inquiry &middot; {{ $inquiry->service_interest }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-brand-primary">{{ $inquiry->statusLabel() }}</span>
                    </a>
                @endforeach
                @foreach ($recentLeads as $lead)
                    <a href="{{ route('admin.leads.edit', $lead) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-surface-light/60 sm:px-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-brand-navy">{{ $lead->name }}</p>
                            <p class="text-xs text-gray-500">Lead &middot; ${{ number_format($lead->estimated_value) }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-surface-light px-2.5 py-1 text-xs font-semibold capitalize text-brand-navy">{{ str_replace('_', ' ', $lead->status) }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- 3. Invoices & Campaigns --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
            <div class="flex items-center justify-between border-b border-surface-border pb-3">
                <h2 class="font-display text-base font-bold text-brand-navy">Invoices &amp; Campaigns</h2>
                <div class="flex gap-3 text-xs font-semibold">
                    <a href="{{ route('admin.invoices.index') }}" class="text-gray-600 hover:text-brand-primary">Invoices</a>
                    <a href="{{ route('admin.campaigns.index') }}" class="text-brand-primary hover:underline">Campaigns</a>
                </div>
            </div>
            <div class="mt-4 divide-y divide-surface-border">
                @foreach ($recentInvoices as $invoice)
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-surface-light/60 sm:px-2">
                        <div>
                            <p class="font-mono text-sm font-semibold text-brand-navy">{{ $invoice->invoice_number }}</p>
                            <p class="text-xs text-gray-500">{{ $invoice->client?->company_name }}</p>
                        </div>
                        <span class="font-mono text-xs font-bold text-brand-navy">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }} ({{ ucfirst($invoice->status) }})</span>
                    </a>
                @endforeach
                @foreach ($recentCampaigns as $campaign)
                    <a href="{{ route('admin.campaigns.index') }}" class="flex items-center justify-between gap-3 py-3 hover:bg-surface-light/60 sm:px-2">
                        <div>
                            <p class="text-sm font-semibold text-brand-navy">{{ $campaign->name }}</p>
                            <p class="text-xs text-gray-500">{{ $campaign->platform }} &middot; {{ number_format($campaign->sent_count) }} sent</p>
                        </div>
                        <span class="font-mono text-xs font-semibold text-brand-primary">{{ $campaign->open_rate }}% open</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- 4. Team & Services --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
            <div class="flex items-center justify-between border-b border-surface-border pb-3">
                <h2 class="font-display text-base font-bold text-brand-navy">Team &amp; Services</h2>
                <div class="flex gap-3 text-xs font-semibold">
                    <a href="{{ route('admin.team.index') }}" class="text-gray-600 hover:text-brand-primary">Team</a>
                    <a href="{{ route('admin.services.index') }}" class="text-brand-primary hover:underline">Services</a>
                </div>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Team</p>
                    <ul class="mt-2.5 space-y-2 text-xs">
                        @foreach ($teamMembers as $member)
                            <li class="flex justify-between gap-2">
                                <span class="font-semibold text-brand-navy">{{ $member->name }}</span>
                                <span class="text-gray-500">{{ $member->designation }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Services</p>
                    <ul class="mt-2.5 space-y-1.5 text-xs text-gray-600">
                        @foreach ($services as $service)
                            <li class="font-medium text-brand-navy">&bull; {{ $service->title }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

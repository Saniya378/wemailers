@extends('layouts.admin')

@section('title', 'Analytics — WeMailers Admin')
@section('heading', 'Analytics & Reports')

@section('content')
    {{-- Date Range Filter & Export Actions --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($rangeOptions as $key => $label)
                <a
                    href="{{ route('admin.analytics', ['range' => $key]) }}"
                    @class([
                        'rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors',
                        'bg-brand-primary text-white shadow-xs' => $range === $key,
                        'border border-surface-border bg-white text-gray-600 hover:border-brand-primary/40 hover:text-brand-navy' => $range !== $key,
                    ])
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.exports.download', 'inquiries') }}" class="rounded-full border border-surface-border bg-white px-3.5 py-1.5 text-brand-navy hover:border-brand-primary">Export Inquiries CSV</a>
            <a href="{{ route('admin.exports.download', 'campaigns') }}" class="rounded-full border border-surface-border bg-white px-3.5 py-1.5 text-brand-navy hover:border-brand-primary">Export Campaigns CSV</a>
            @if (auth()->user()->role_id === null || auth()->user()->hasPermission('finance.manage'))
                <a href="{{ route('admin.exports.download', 'invoices') }}" class="rounded-full border border-surface-border bg-white px-3.5 py-1.5 text-brand-navy hover:border-brand-primary">Export Invoices CSV</a>
            @endif
        </div>
    </div>

    {{-- Section 1: Website & Traffic Analytics + Monthly Lead Generation (PDF Page 3) --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-6">
            <h2 class="font-display text-base font-bold text-brand-navy">Website &amp; Traffic Analytics</h2>
            <p class="text-xs text-gray-400">{{ $rangeOptions[$range] ?? 'Last 30 days' }} &middot; Units: visits &middot; Source: first-party tracker</p>

            <div class="mt-4 grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-surface-light p-4">
                    <p class="text-xs text-gray-500">Total Page Views</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($traffic['page_views']) }}</p>
                </div>
                <div class="rounded-xl bg-surface-light p-4">
                    <p class="text-xs text-gray-500">Unique Sessions</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($traffic['unique_sessions']) }}</p>
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Top Landing Pages</p>
                    <ul class="mt-2.5 space-y-2 text-xs">
                        @forelse ($traffic['top_pages'] as $page)
                            <li class="flex justify-between"><span class="font-mono text-brand-navy">{{ $page->path }}</span><span class="font-bold">{{ $page->visits }}</span></li>
                        @empty
                            <li class="text-gray-500">No page views recorded yet.</li>
                        @endforelse
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Traffic Sources</p>
                    <ul class="mt-2.5 space-y-2 text-xs">
                        @forelse ($traffic['sources'] as $src)
                            <li class="flex justify-between"><span class="capitalize font-medium text-brand-navy">{{ $src->source }}</span><span class="font-bold">{{ $src->visits }}</span></li>
                        @empty
                            <li class="text-gray-500">No source data yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Monthly Lead Generation Bar Chart (PDF Page 3) --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-6">
            <h2 class="font-display text-base font-bold text-brand-navy">Monthly lead generation</h2>
            <p class="text-xs text-gray-400">Last 6 months &middot; Units: leads + web inquiries &middot; Source: database</p>

            @php
                $maxMonth = max(1, (int) $monthlyLeads->max('count'));
            @endphp

            <div class="mt-6 flex h-44 items-end justify-between gap-3 border-b border-surface-border pb-2">
                @foreach ($monthlyLeads as $m)
                    @php
                        $barHeight = $m['count'] > 0 ? max(12, (int) round(($m['count'] / $maxMonth) * 140)) : 4;
                    @endphp
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <span class="font-mono text-[11px] font-bold text-gray-600">{{ $m['count'] }}</span>
                        <div class="w-full max-w-[44px] rounded-t-lg bg-brand-primary transition-all" style="height: {{ $barHeight }}px"></div>
                        <span class="text-xs font-medium text-gray-500">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Section 2: Lead Conversion Funnel (PDF Page 4) + Campaign & Financial Summary (PDF Page 5 & 6) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-6">
            <h2 class="font-display text-base font-bold text-brand-navy">Lead conversion funnel</h2>
            <p class="text-xs text-gray-400">All-time progression &middot; Source: page views &amp; CRM leads</p>

            @php
                $maxFunnel = max(1, (int) collect($funnel)->max('count'));
            @endphp

            <div class="mt-5 space-y-3.5">
                @foreach ($funnel as $step)
                    @php
                        $width = $step['count'] > 0 ? max(8, (int) round(($step['count'] / $maxFunnel) * 100)) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs font-semibold">
                            <span class="text-brand-navy">{{ $step['label'] }}</span>
                            <span class="font-mono text-gray-600">{{ number_format($step['count']) }}</span>
                        </div>
                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-surface-light">
                            <div class="h-full rounded-full bg-brand-primary" style="width: {{ $width }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6 lg:col-span-6">
            {{-- Campaign Summary (PDF Page 5) --}}
            <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-brand-navy">Email &amp; Marketing Campaigns</h2>
                    <a href="{{ route('admin.campaigns.index') }}" class="text-xs font-semibold text-brand-primary hover:underline">Manage campaigns</a>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-surface-light p-3.5">
                        <p class="font-display text-xl font-extrabold text-brand-navy">{{ number_format($campaignSummary['sent']) }}</p>
                        <p class="text-[11px] text-gray-500">Emails Sent ({{ $campaignSummary['count'] }})</p>
                    </div>
                    <div class="rounded-xl bg-surface-light p-3.5">
                        <p class="font-display text-xl font-extrabold text-brand-navy">{{ $campaignSummary['avg_open'] }}%</p>
                        <p class="text-[11px] text-gray-500">Avg Open Rate</p>
                    </div>
                    <div class="rounded-xl bg-surface-light p-3.5">
                        <p class="font-display text-xl font-extrabold text-brand-primary">{{ $campaignSummary['avg_click'] }}%</p>
                        <p class="text-[11px] text-gray-500">Avg Click Rate</p>
                    </div>
                </div>
            </div>

            {{-- Financial Analytics (PDF Page 6 — permission-gated) --}}
            @if (auth()->user()->role_id === null || auth()->user()->hasPermission('finance.manage'))
                <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                    <h2 class="font-display text-base font-bold text-brand-navy">Revenue &amp; Financial Summary</h2>
                    <p class="text-xs text-gray-400">{{ $rangeOptions[$range] ?? 'Last 30 days' }} &middot; Permission-restricted</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-xl bg-emerald-50/70 p-3">
                            <p class="text-[11px] text-emerald-700">Collected</p>
                            <p class="font-mono text-sm font-bold text-emerald-700">${{ number_format($finance['revenue'], 2) }}</p>
                        </div>
                        <div class="rounded-xl bg-rose-50/70 p-3">
                            <p class="text-[11px] text-brand-primary">Expenses</p>
                            <p class="font-mono text-sm font-bold text-brand-primary">${{ number_format($finance['expenses'], 2) }}</p>
                        </div>
                        <div class="rounded-xl bg-surface-light p-3">
                            <p class="text-[11px] text-gray-500">Net Profit</p>
                            <p class="font-mono text-sm font-bold text-brand-navy">${{ number_format($finance['net_profit'], 2) }}</p>
                        </div>
                        <div class="rounded-xl bg-amber-50/70 p-3">
                            <p class="text-[11px] text-amber-700">Outstanding</p>
                            <p class="font-mono text-sm font-bold text-amber-700">${{ number_format($finance['outstanding'], 2) }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

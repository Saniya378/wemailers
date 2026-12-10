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
            <a href="{{ route('admin.exports.download', 'clients') }}" class="rounded-full border border-surface-border bg-white px-3.5 py-1.5 text-brand-navy hover:border-brand-primary">Export Clients CSV</a>
        </div>
    </div>

    {{-- Section 1: Website & Traffic Analytics + Monthly Website Inquiries --}}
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
        </div>

        {{-- Monthly Website Inquiries Bar Chart --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-6">
            <h2 class="font-display text-base font-bold text-brand-navy">Monthly website inquiries</h2>
            <p class="text-xs text-gray-400">Last 6 months &middot; Units: contact form submissions &middot; Source: database</p>

            @php
                $maxMonth = max(1, (int) $monthlyInquiries->max('count'));
            @endphp

            <div class="mt-6 flex h-44 items-end justify-between gap-3 border-b border-surface-border pb-2">
                @foreach ($monthlyInquiries as $m)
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

    {{-- Section 2: Clients, Projects & Reviews Summary --}}
    <div class="mt-6 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
        <h2 class="font-display text-base font-bold text-brand-navy">Clients, Projects &amp; Reviews Summary</h2>
        <p class="text-xs text-gray-400">Live agency operations &middot; Source: database</p>
        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-xl bg-surface-light p-4">
                <p class="text-xs text-gray-500">Active Clients</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($agencySummary['active_clients']) }}</p>
            </div>
            <div class="rounded-xl bg-surface-light p-4">
                <p class="text-xs text-gray-500">Active Projects</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-brand-navy">{{ number_format($agencySummary['active_projects']) }}</p>
            </div>
            <div class="rounded-xl bg-surface-light p-4">
                <p class="text-xs text-gray-500">Completed Projects</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-emerald-700">{{ number_format($agencySummary['completed_projects']) }}</p>
            </div>
            <div class="rounded-xl bg-surface-light p-4">
                <p class="text-xs text-gray-500">Published Reviews</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-brand-primary">{{ number_format($agencySummary['published_reviews']) }}</p>
            </div>
        </div>
    </div>
@endsection

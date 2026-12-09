@extends('layouts.admin')

@section('title', 'Leads Pipeline — WeMailers AMS')
@section('heading', 'Leads & Sales Pipeline')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-1 flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search lead, company, email..." class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none sm:w-64">
            <select name="status" class="rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Pipeline Stages</option>
                @foreach ($stages as $key => $label)
                    <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-brand-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand-primary">Filter</button>
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center rounded-xl border border-surface-border bg-white px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-surface-light">Reset</a>
        </form>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.exports.download', 'leads') }}" class="inline-flex shrink-0 items-center justify-center rounded-full border border-surface-border bg-white px-4 py-2.5 text-xs font-semibold text-brand-navy hover:border-brand-primary">Export CSV</a>
            <a href="{{ route('admin.leads.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
                + Add Lead
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Lead</th>
                        <th class="px-5 py-3.5">Source</th>
                        <th class="px-5 py-3.5">Stage</th>
                        <th class="px-5 py-3.5">Est. Value</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-navy">{{ $lead->name }}</p>
                                <p class="text-xs text-gray-500">{{ $lead->email }} @if ($lead->company) &middot; {{ $lead->company }} @endif</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">{{ $lead->source ?: 'Direct' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-surface-light px-2.5 py-1 text-xs font-semibold text-brand-navy">
                                    {{ $stages[$lead->status] ?? $lead->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-brand-navy">${{ number_format($lead->estimated_value) }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3 text-xs font-semibold">
                                    @if ($lead->status !== 'converted')
                                        <form method="POST" action="{{ route('admin.leads.convert', $lead) }}">
                                            @csrf
                                            <button type="submit" class="text-emerald-700 hover:underline">Convert to Client</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.leads.edit', $lead) }}" class="text-brand-primary hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Delete this lead?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">No leads found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leads->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $leads->links() }}</div>
        @endif
    </div>
@endsection

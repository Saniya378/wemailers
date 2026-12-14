@extends('layouts.admin')

@section('title', 'Clients — WeMailers AMS')
@section('heading', 'Clients & CRM')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex flex-1 flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search company, contact, email..." class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none sm:w-64">
            <select name="status" class="rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Statuses</option>
                @foreach (['active' => 'Active', 'onboarding' => 'Onboarding', 'paused' => 'Paused', 'archived' => 'Archived'] as $val => $label)
                    <option value="{{ $val }}" @selected($filters['status'] === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-brand-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand-primary">Filter</button>
            <a href="{{ route('admin.clients.index') }}" class="inline-flex items-center rounded-xl border border-surface-border bg-white px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-surface-light">Reset</a>
        </form>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.exports.download', 'clients') }}" class="inline-flex shrink-0 items-center justify-center rounded-full border border-surface-border bg-white px-4 py-2.5 text-xs font-semibold text-brand-navy hover:border-brand-primary">Export CSV</a>
            <a href="{{ route('admin.clients.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
                + Add Client
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Company &amp; Contact</th>
                        <th class="px-5 py-3.5">Country</th>
                        <th class="px-5 py-3.5">Account Manager</th>
                        <th class="px-5 py-3.5">Projects / Invoices</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($clients as $client)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.clients.show', $client) }}" class="font-semibold text-brand-navy hover:text-brand-primary">
                                    {{ $client->company_name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $client->contact_name }} &middot; {{ $client->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">{{ $client->country ?: '—' }}</td>
                            <td class="px-5 py-4 text-xs text-gray-600 whitespace-nowrap">{{ $client->managerName() }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-gray-600 whitespace-nowrap">{{ $client->projects_count }} / {{ $client->invoices_count }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                                    'bg-emerald-50 text-emerald-700' => $client->status === 'active',
                                    'bg-blue-50 text-blue-700' => $client->status === 'onboarding',
                                    'bg-amber-50 text-amber-700' => $client->status === 'paused',
                                    'bg-gray-100 text-gray-500' => $client->status === 'archived',
                                ])>
                                    {{ $client->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs font-semibold whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2.5">
                                    <a href="{{ route('admin.clients.show', $client) }}" class="text-brand-navy hover:text-brand-primary">View</a>
                                    <span class="text-gray-300" aria-hidden="true">|</span>
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="text-brand-primary hover:underline">Edit</a>
                                    <span class="text-gray-300" aria-hidden="true">|</span>
                                    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Delete this client?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-500 transition-colors hover:text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">No clients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clients->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection

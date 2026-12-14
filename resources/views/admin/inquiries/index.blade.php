@extends('layouts.admin')

@section('title', 'Inquiries — WeMailers Admin')
@section('heading', 'Contact Inquiries')

@section('content')
    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.inquiries.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-surface-border bg-white p-4 shadow-2xs sm:grid-cols-12">
        <div class="sm:col-span-5">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Search name, email, or company..."
                class="w-full rounded-xl border border-surface-border px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
            >
        </div>

        <div class="sm:col-span-3">
            <select name="status" class="w-full rounded-xl border border-surface-border px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Statuses</option>
                @foreach ($statusOptions as $key => $label)
                    <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <select name="service" class="w-full rounded-xl border border-surface-border px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Services</option>
                @foreach ($serviceOptions as $option)
                    <option value="{{ $option }}" @selected($filters['service'] === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="flex-1 rounded-xl bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                Filter
            </button>
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center justify-center rounded-xl border border-surface-border px-3 py-2.5 text-xs font-semibold text-gray-600 hover:bg-surface-light">
                Reset
            </a>
        </div>
    </form>

    {{-- Inquiries Table --}}
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Contact</th>
                        <th class="px-5 py-3.5">Service</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Received</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($inquiries as $inquiry)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-brand-navy">{{ $inquiry->name }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $inquiry->email }}
                                    @if ($inquiry->company)
                                        &middot; {{ $inquiry->company }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-4 text-gray-700">{{ $inquiry->service_interest }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-rose-50 text-brand-primary' => $inquiry->status === 'new',
                                    'bg-amber-50 text-amber-700' => in_array($inquiry->status, ['in_review', 'pending'], true),
                                    'bg-sky-50 text-sky-700' => in_array($inquiry->status, ['project_started', 'in_progress'], true),
                                    'bg-emerald-50 text-emerald-700' => in_array($inquiry->status, ['replied', 'completed'], true),
                                    'bg-rose-100 text-rose-700' => $inquiry->status === 'rejected',
                                    'bg-gray-100 text-gray-600' => $inquiry->status === 'archived',
                                ])>
                                    {{ $inquiry->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500">{{ $inquiry->created_at->format('M j, Y · H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-semibold text-brand-primary hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                                No inquiries match your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($inquiries->hasPages())
            <div class="border-t border-surface-border px-5 py-4">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>
@endsection

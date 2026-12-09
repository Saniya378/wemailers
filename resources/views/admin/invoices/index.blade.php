@extends('layouts.admin')

@section('title', 'Invoices — WeMailers AMS')
@section('heading', 'Invoices & Billing')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="flex flex-1 flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search invoice # or client..." class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none sm:w-64">
            <select name="status" class="rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Statuses</option>
                @foreach (['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'] as $val => $label)
                    <option value="{{ $val }}" @selected($filters['status'] === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-brand-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand-primary">Filter</button>
        </form>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.exports.download', 'invoices') }}" class="inline-flex shrink-0 items-center justify-center rounded-full border border-surface-border bg-white px-4 py-2.5 text-xs font-semibold text-brand-navy hover:border-brand-primary">Export CSV</a>
            <a href="{{ route('admin.invoices.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
                + Create Invoice
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Invoice #</th>
                        <th class="px-5 py-3.5">Client</th>
                        <th class="px-5 py-3.5">Total / Paid</th>
                        <th class="px-5 py-3.5">Due Date</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($invoices as $invoice)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-brand-navy">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="hover:text-brand-primary">{{ $invoice->invoice_number }}</a>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-700">{{ $invoice->client?->company_name }}</td>
                            <td class="px-5 py-4 font-mono text-xs">
                                <span class="font-bold text-brand-navy">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}</span>
                                <span class="block text-gray-500">Paid: {{ number_format($invoice->paid_amount, 2) }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500">{{ $invoice->due_at?->format('M j, Y') ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                                    'bg-emerald-50 text-emerald-700' => $invoice->status === 'paid',
                                    'bg-amber-50 text-amber-700' => in_array($invoice->status, ['sent', 'partial'], true),
                                    'bg-rose-50 text-rose-700' => $invoice->status === 'overdue',
                                    'bg-gray-100 text-gray-600' => in_array($invoice->status, ['draft', 'cancelled'], true),
                                ])>
                                    {{ $invoice->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-xs font-semibold">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-brand-navy hover:text-brand-primary">View</a>
                                <span class="mx-1.5 text-gray-300">|</span>
                                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="text-brand-primary hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $invoices->links() }}</div>
        @endif
    </div>
@endsection

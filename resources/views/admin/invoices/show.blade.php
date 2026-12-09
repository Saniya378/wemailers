@extends('layouts.admin')

@section('title', $invoice->invoice_number . ' — Invoice')
@section('heading', 'Invoice ' . $invoice->invoice_number)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('admin.invoices.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Invoices</a>
        <div class="flex items-center gap-3">
            <button type="button" onclick="window.print()" class="rounded-full border border-surface-border bg-white px-5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-primary">Print / Save PDF</button>
            <a href="{{ route('admin.invoices.edit', $invoice) }}" class="rounded-full bg-brand-primary px-5 py-2 text-xs font-semibold text-white hover:bg-brand-primary-hover">Edit Invoice</a>
            <form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?');">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-full border border-rose-200 bg-white px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
            </form>
        </div>
    </div>

    <div class="max-w-3xl rounded-2xl border border-surface-border bg-white p-8 shadow-2xs">
        <div class="flex flex-wrap items-start justify-between gap-6 border-b border-surface-border pb-6">
            <div>
                <x-brand-logo variant="dark" size="lg" />
                <p class="mt-2 text-xs text-gray-500">WeMailers Pvt. Ltd. &middot; https://wemailers.com</p>
            </div>
            <div class="text-right">
                <p class="font-mono text-xl font-extrabold text-brand-navy">{{ $invoice->invoice_number }}</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-brand-primary font-semibold">{{ $invoice->status }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 text-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Billed To</p>
                <p class="mt-1 font-bold text-brand-navy">{{ $invoice->client?->company_name }}</p>
                <p class="text-gray-600">{{ $invoice->client?->contact_name }}</p>
                <p class="text-gray-500">{{ $invoice->client?->email }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-xs text-gray-500">Issued: <strong class="text-brand-navy">{{ $invoice->issued_at?->format('M j, Y') }}</strong></p>
                <p class="mt-1 text-xs text-gray-500">Due: <strong class="text-brand-navy">{{ $invoice->due_at?->format('M j, Y') ?? 'On receipt' }}</strong></p>
            </div>
        </div>

        <dl class="mt-8 space-y-3 border-t border-surface-border pt-6 text-sm">
            <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd class="font-mono">{{ $invoice->currency }} {{ number_format($invoice->subtotal, 2) }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-600">Tax</dt><dd class="font-mono">{{ $invoice->currency }} {{ number_format($invoice->tax_amount, 2) }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-600">Discount</dt><dd class="font-mono">-{{ $invoice->currency }} {{ number_format($invoice->discount_amount, 2) }}</dd></div>
            <div class="flex justify-between border-t border-surface-border pt-3 text-base font-bold text-brand-navy"><dt>Total</dt><dd class="font-mono">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}</dd></div>
            <div class="flex justify-between text-emerald-700"><dt>Paid</dt><dd class="font-mono">{{ $invoice->currency }} {{ number_format($invoice->paid_amount, 2) }}</dd></div>
            <div class="flex justify-between text-brand-primary font-bold"><dt>Balance Due</dt><dd class="font-mono">{{ $invoice->currency }} {{ number_format($invoice->balanceDue(), 2) }}</dd></div>
        </dl>
    </div>
@endsection

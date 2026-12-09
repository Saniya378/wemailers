@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Create') . ' Invoice — WeMailers AMS')
@section('heading', ($isEdit ? 'Edit' : 'Create') . ' Invoice')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.invoices.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Invoices</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.invoices.update', $invoice) : route('admin.invoices.store') }}" class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="invoice_number" class="block text-sm font-semibold text-brand-navy">Invoice Number *</label>
                <input id="invoice_number" name="invoice_number" type="text" value="{{ old('invoice_number', $invoice->invoice_number) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 font-mono text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('invoice_number') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="client_id" class="block text-sm font-semibold text-brand-navy">Client *</label>
                <select id="client_id" name="client_id" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Select client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id', $invoice->client_id) === (string) $client->id)>{{ $client->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="currency" class="block text-sm font-semibold text-brand-navy">Currency *</label>
                <select id="currency" name="currency" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['USD', 'EUR', 'GBP', 'PKR', 'AED'] as $curr)
                        <option value="{{ $curr }}" @selected(old('currency', $invoice->currency) === $curr)>{{ $curr }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-4">
            <div>
                <label for="subtotal" class="block text-sm font-semibold text-brand-navy">Subtotal *</label>
                <input id="subtotal" name="subtotal" type="number" step="0.01" min="0" value="{{ old('subtotal', $invoice->subtotal) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="tax_amount" class="block text-sm font-semibold text-brand-navy">Tax</label>
                <input id="tax_amount" name="tax_amount" type="number" step="0.01" min="0" value="{{ old('tax_amount', $invoice->tax_amount) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="discount_amount" class="block text-sm font-semibold text-brand-navy">Discount</label>
                <input id="discount_amount" name="discount_amount" type="number" step="0.01" min="0" value="{{ old('discount_amount', $invoice->discount_amount) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="paid_amount" class="block text-sm font-semibold text-brand-navy">Paid Amount</label>
                <input id="paid_amount" name="paid_amount" type="number" step="0.01" min="0" value="{{ old('paid_amount', $invoice->paid_amount) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="status" class="block text-sm font-semibold text-brand-navy">Status *</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $invoice->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="issued_at" class="block text-sm font-semibold text-brand-navy">Issue Date *</label>
                <input id="issued_at" name="issued_at" type="date" value="{{ old('issued_at', $invoice->issued_at?->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="due_at" class="block text-sm font-semibold text-brand-navy">Due Date</label>
                <input id="due_at" name="due_at" type="date" value="{{ old('due_at', $invoice->due_at?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update Invoice' : 'Save Invoice' }}
        </button>
    </form>
@endsection

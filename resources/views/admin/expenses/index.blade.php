@extends('layouts.admin')

@section('title', 'Expenses — WeMailers AMS')
@section('heading', 'Expenses Management')

@section('content')
    <div class="mb-6 rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
        <h2 class="font-display text-sm font-bold text-brand-navy">Record Expense</h2>
        <form method="POST" action="{{ route('admin.expenses.store') }}" class="mt-3 grid gap-3 sm:grid-cols-12">
            @csrf
            <div class="sm:col-span-4">
                <input type="text" name="title" required placeholder="Expense description..." class="w-full rounded-xl border border-surface-border px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div class="sm:col-span-3">
                <select name="category" required class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <input type="number" step="0.01" min="0.01" name="amount" required placeholder="Amount" class="w-full rounded-xl border border-surface-border px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <input type="hidden" name="currency" value="USD">
            </div>
            <div class="sm:col-span-2">
                <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div class="sm:col-span-1">
                <button type="submit" class="w-full rounded-xl bg-brand-primary px-3 py-2 text-sm font-semibold text-white hover:bg-brand-primary-hover">Add</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Description</th>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-5 py-3.5">Date</th>
                        <th class="px-5 py-3.5">Amount</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($expenses as $expense)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4 font-semibold text-brand-navy">{{ $expense->title }}</td>
                            <td class="px-5 py-4 text-xs text-gray-600">{{ $expense->category }}</td>
                            <td class="px-5 py-4 text-xs text-gray-500">{{ $expense->expense_date?->format('M j, Y') }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-brand-navy">{{ $expense->currency }} {{ number_format($expense->amount, 2) }}</td>
                            <td class="px-5 py-4 text-right text-xs">
                                <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">No expenses recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($expenses->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $expenses->links() }}</div>
        @endif
    </div>
@endsection

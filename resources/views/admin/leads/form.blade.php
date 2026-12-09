@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' Lead — WeMailers AMS')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' Lead')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.leads.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Leads</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.leads.update', $lead) : route('admin.leads.store') }}" class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-semibold text-brand-navy">Contact Name *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $lead->name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-brand-navy">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $lead->email) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="company" class="block text-sm font-semibold text-brand-navy">Company</label>
                <input id="company" name="company" type="text" value="{{ old('company', $lead->company) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="source" class="block text-sm font-semibold text-brand-navy">Lead Source</label>
                <input id="source" name="source" type="text" value="{{ old('source', $lead->source) }}" placeholder="Website Form, LinkedIn..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="estimated_value" class="block text-sm font-semibold text-brand-navy">Estimated Value ($) *</label>
                <input id="estimated_value" name="estimated_value" type="number" step="0.01" min="0" value="{{ old('estimated_value', $lead->estimated_value) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="status" class="block text-sm font-semibold text-brand-navy">Pipeline Stage *</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach ($stages as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $lead->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="assigned_to" class="block text-sm font-semibold text-brand-navy">Assigned Owner</label>
                <select id="assigned_to" name="assigned_to" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Unassigned</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) old('assigned_to', $lead->assigned_to) === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-brand-navy">Notes</label>
            <textarea id="notes" name="notes" rows="4" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('notes', $lead->notes) }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update Lead' : 'Create Lead' }}
        </button>
    </form>
@endsection

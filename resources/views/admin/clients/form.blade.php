@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Add') . ' Client — WeMailers AMS')
@section('heading', ($isEdit ? 'Edit' : 'Add') . ' Client')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.clients.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Clients</a>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.clients.update', $client) : route('admin.clients.store') }}" class="max-w-3xl space-y-5 rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="company_name" class="block text-sm font-semibold text-brand-navy">Company Name *</label>
                <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $client->company_name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('company_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="contact_name" class="block text-sm font-semibold text-brand-navy">Primary Contact *</label>
                <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name', $client->contact_name) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('contact_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="email" class="block text-sm font-semibold text-brand-navy">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}" required class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-semibold text-brand-navy">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $client->phone) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="country" class="block text-sm font-semibold text-brand-navy">Country</label>
                <input id="country" name="country" type="text" value="{{ old('country', $client->country) }}" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="website" class="block text-sm font-semibold text-brand-navy">Website</label>
                <input id="website" name="website" type="url" value="{{ old('website', $client->website) }}" placeholder="https://..." class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="status" class="block text-sm font-semibold text-brand-navy">Status *</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    @foreach (['active' => 'Active', 'onboarding' => 'Onboarding', 'paused' => 'Paused', 'archived' => 'Archived'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $client->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="team_member_id" class="block text-sm font-semibold text-brand-navy">Account Manager</label>
                <select id="team_member_id" name="team_member_id" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Unassigned</option>
                    @foreach ($teamMembers as $member)
                        <option value="{{ $member->id }}" @selected((string) old('team_member_id', $client->team_member_id) === (string) $member->id)>
                            {{ $member->name }} ({{ $member->designation }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-brand-navy">Internal Notes</label>
            <textarea id="notes" name="notes" rows="4" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">{{ old('notes', $client->notes) }}</textarea>
        </div>

        <button type="submit" class="rounded-full bg-brand-primary px-7 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
            {{ $isEdit ? 'Update Client' : 'Create Client' }}
        </button>
    </form>
@endsection

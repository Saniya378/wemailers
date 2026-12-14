@extends('layouts.admin')

@section('title', 'Inquiry Details — WeMailers Admin')
@section('heading', 'Inquiry Details')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.inquiries.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">
            &larr; Back to Inquiries
        </a>
    </div>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left: Full Inquiry --}}
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs sm:p-8 lg:col-span-7">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-surface-border pb-5">
                <div>
                    <h2 class="font-display text-2xl font-extrabold text-brand-navy">{{ $inquiry->name }}</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        <a href="mailto:{{ $inquiry->email }}" class="font-medium text-brand-primary hover:underline">{{ $inquiry->email }}</a>
                        @if ($inquiry->phone)
                            &middot; <a href="tel:{{ preg_replace('/[^+\d]/', '', $inquiry->phone) }}" class="font-medium text-brand-navy hover:underline">{{ $inquiry->phone }}</a>
                        @endif
                        @if ($inquiry->company)
                            &middot; {{ $inquiry->company }}
                        @endif
                    </p>
                </div>
                <span class="rounded-full bg-surface-light px-3 py-1 text-xs font-semibold text-brand-navy">
                    {{ $inquiry->service_interest }}
                </span>
            </div>

            <div class="mt-6">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Message</h3>
                <div class="mt-2 whitespace-pre-line rounded-xl bg-surface-light p-5 text-sm leading-relaxed text-gray-800">
                    {{ $inquiry->message }}
                </div>
            </div>

            <dl class="mt-6 grid gap-4 border-t border-surface-border pt-5 text-xs text-gray-500 sm:grid-cols-2">
                <div>
                    <dt class="font-semibold text-gray-700">Submitted At</dt>
                    <dd class="mt-0.5">{{ $inquiry->created_at->format('M j, Y g:i A') }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-gray-700">IP Address</dt>
                    <dd class="mt-0.5">{{ $inquiry->ip_address ?: 'Unavailable' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Right: Status & Notes --}}
        <div class="space-y-6 lg:col-span-5">
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                @csrf
                @method('PATCH')

                <h3 class="font-display text-lg font-bold text-brand-navy">Manage Inquiry</h3>

                <div class="mt-5">
                    <label for="status" class="block text-sm font-semibold text-brand-navy">Status</label>
                    <select id="status" name="status" class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-2.5 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $inquiry->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-5">
                    <label for="admin_notes" class="block text-sm font-semibold text-brand-navy">Internal Notes</label>
                    <textarea
                        id="admin_notes"
                        name="admin_notes"
                        rows="5"
                        class="mt-2 block w-full rounded-xl border border-surface-border px-4 py-3 text-sm text-brand-navy focus:border-brand-primary focus:outline-none"
                        placeholder="Add follow-up notes or call summary..."
                    >{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="mt-5 w-full rounded-full bg-brand-primary px-6 py-3 text-sm font-semibold text-white hover:bg-brand-primary-hover">
                    Save Changes
                </button>
            </form>

            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Delete this inquiry permanently?');" class="rounded-2xl border border-rose-200 bg-white p-5">
                @csrf
                @method('DELETE')
                <p class="text-xs text-gray-600">Remove this inquiry permanently from the database.</p>
                <button type="submit" class="mt-3 text-xs font-semibold text-rose-600 hover:underline">
                    Delete Inquiry
                </button>
            </form>
        </div>
    </div>
@endsection

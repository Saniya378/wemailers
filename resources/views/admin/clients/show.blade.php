@extends('layouts.admin')

@section('title', $client->company_name . ' — Client Profile')
@section('heading', $client->company_name)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.clients.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Clients</a>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.clients.edit', $client) }}" class="rounded-full border border-surface-border bg-white px-5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-primary">Edit Client</a>
            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" onsubmit="return confirm('Delete this client and linked records?');">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-full border border-rose-200 bg-white px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-4">
            <h2 class="font-display text-base font-bold text-brand-navy">Client Details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="text-xs text-gray-500">Contact</dt><dd class="font-semibold text-brand-navy">{{ $client->contact_name }}</dd></div>
                <div><dt class="text-xs text-gray-500">Email</dt><dd class="text-brand-primary">{{ $client->email }}</dd></div>
                <div><dt class="text-xs text-gray-500">Country</dt><dd>{{ $client->country ?: '—' }}</dd></div>
                <div><dt class="text-xs text-gray-500">Account Manager</dt><dd>{{ $client->accountManager?->name ?? 'Unassigned' }}</dd></div>
                <div><dt class="text-xs text-gray-500">Status</dt><dd class="capitalize font-semibold">{{ $client->status }}</dd></div>
                @if ($client->notes)
                    <div class="border-t border-surface-border pt-3"><dt class="text-xs text-gray-500">Notes</dt><dd class="mt-1 text-xs leading-relaxed text-gray-600">{{ $client->notes }}</dd></div>
                @endif
            </dl>

            <div class="mt-6 border-t border-surface-border pt-5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Client Review Link</h3>
                <p class="mt-1 text-xs text-gray-500">Send this private link to {{ $client->contact_name }} to collect a verified review.</p>

                @if ($client->review_token)
                    @php
                        $inviteUrl = route('reviews.invite', ['token' => $client->review_token]);
                    @endphp
                    <div class="mt-3 space-y-2.5" x-data="{ copied: false, url: '{{ $inviteUrl }}' }">
                        <input
                            type="text"
                            readonly
                            value="{{ $inviteUrl }}"
                            class="w-full rounded-xl border border-surface-border bg-surface-light px-3 py-2 font-mono text-xs text-brand-navy focus:outline-none"
                        >
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText(url); copied = true; setTimeout(() => copied = false, 2000)"
                                class="rounded-full bg-brand-navy px-4 py-1.5 text-xs font-semibold text-white hover:bg-brand-primary"
                            >
                                <span x-show="!copied">Copy Review Link</span>
                                <span x-show="copied" x-cloak>Copied!</span>
                            </button>
                            <a
                                href="{{ $inviteUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-xs font-semibold text-brand-primary hover:underline"
                            >
                                Open &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.clients.review-link', $client) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="rounded-full bg-brand-primary px-4 py-2 text-xs font-semibold text-white hover:bg-brand-primary-hover">
                            Generate Review Link
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="space-y-6 lg:col-span-8">
            <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-brand-navy">Projects ({{ $client->projects->count() }})</h2>
                    <a href="{{ route('admin.projects.create') }}" class="text-xs font-semibold text-brand-primary hover:underline">+ New Project</a>
                </div>
                <div class="mt-4 divide-y divide-surface-border">
                    @forelse ($client->projects as $project)
                        <a href="{{ route('admin.projects.show', $project) }}" class="flex items-center justify-between py-3 hover:bg-surface-light/60 sm:px-2">
                            <div>
                                <p class="text-sm font-semibold text-brand-navy">{{ $project->title }}</p>
                                <p class="text-xs text-gray-500">{{ $project->progress }}% &middot; {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
                            </div>
                            <span class="font-mono text-xs text-gray-600">${{ number_format($project->budget) }}</span>
                        </a>
                    @empty
                        <p class="py-4 text-xs text-gray-500">No projects assigned yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

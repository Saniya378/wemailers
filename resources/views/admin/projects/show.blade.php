@extends('layouts.admin')

@section('title', $project->title . ' — Project Details')
@section('heading', $project->title)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-primary">&larr; Back to Projects</a>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.projects.edit', $project) }}" class="rounded-full border border-surface-border bg-white px-5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-primary">Edit Project</a>
            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project and all its tasks?');">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-full border border-rose-200 bg-white px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs lg:col-span-4">
            <h2 class="font-display text-base font-bold text-brand-navy">Overview</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="text-xs text-gray-500">Client</dt><dd class="font-semibold text-brand-navy">{{ $project->client?->company_name }}</dd></div>
                <div><dt class="text-xs text-gray-500">Manager</dt><dd>{{ $project->managerDisplayName() }}</dd></div>
                <div><dt class="text-xs text-gray-500">Status &amp; Priority</dt><dd class="capitalize">{{ str_replace('_', ' ', $project->status) }} &middot; {{ $project->priority }}</dd></div>
                <div><dt class="text-xs text-gray-500">Budget</dt><dd class="font-mono font-semibold">${{ number_format($project->budget, 2) }}</dd></div>
                <div><dt class="text-xs text-gray-500">Deadline</dt><dd>{{ $project->deadline?->format('M j, Y') ?? 'Not set' }}</dd></div>
                @if ($project->description)
                    <div class="border-t border-surface-border pt-3"><dt class="text-xs text-gray-500">Scope</dt><dd class="mt-1 text-xs leading-relaxed text-gray-600">{{ $project->description }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="space-y-6 lg:col-span-8">
            <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                <h2 class="font-display text-base font-bold text-brand-navy">Delivery Progress &amp; Timeline</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-gray-500">Completion</span>
                            <span class="font-mono text-brand-navy">{{ $project->progress }}%</span>
                        </div>
                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-surface-light">
                            <div class="h-full rounded-full bg-brand-primary" style="width: {{ min(100, max(0, $project->progress)) }}%"></div>
                        </div>
                    </div>

                    <div class="grid gap-4 border-t border-surface-border pt-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-gray-500">Start Date</p>
                            <p class="mt-1 text-sm font-semibold text-brand-navy">{{ $project->start_date?->format('M j, Y') ?? 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Deadline</p>
                            <p class="mt-1 text-sm font-semibold text-brand-navy">{{ $project->deadline?->format('M j, Y') ?? 'Not set' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

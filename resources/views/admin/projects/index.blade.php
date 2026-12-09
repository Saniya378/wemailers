@extends('layouts.admin')

@section('title', 'Projects — WeMailers AMS')
@section('heading', 'Projects Management')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="flex flex-1 flex-wrap gap-2.5">
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search project or client..." class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none sm:w-64">
            <select name="status" class="rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                <option value="">All Statuses</option>
                @foreach ($statuses as $val => $label)
                    <option value="{{ $val }}" @selected($filters['status'] === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-brand-navy px-4 py-2 text-sm font-semibold text-white hover:bg-brand-primary">Filter</button>
        </form>

        <div class="flex items-center gap-2.5">
            <div class="inline-flex rounded-xl border border-surface-border bg-white p-1 text-xs font-semibold">
                <a href="{{ route('admin.projects.index', array_merge(request()->query(), ['view' => 'table'])) }}" @class(['rounded-lg px-3 py-1.5', 'bg-brand-navy text-white' => $viewMode === 'table', 'text-gray-600' => $viewMode !== 'table'])>Table</a>
                <a href="{{ route('admin.projects.index', array_merge(request()->query(), ['view' => 'kanban'])) }}" @class(['rounded-lg px-3 py-1.5', 'bg-brand-navy text-white' => $viewMode === 'kanban', 'text-gray-600' => $viewMode !== 'kanban'])>Kanban</a>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-full bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-primary-hover">
                + New Project
            </a>
        </div>
    </div>

    @if ($viewMode === 'kanban')
        <div class="grid gap-4 overflow-x-auto pb-4 md:grid-cols-3 xl:grid-cols-6">
            @foreach ($statuses as $slug => $label)
                @php
                    $colProjects = $projects->where('status', $slug);
                @endphp
                <div class="rounded-2xl border border-surface-border bg-white p-4 shadow-2xs">
                    <div class="flex items-center justify-between border-b border-surface-border pb-3">
                        <h2 class="font-display text-xs font-bold uppercase tracking-wider text-brand-navy">{{ $label }}</h2>
                        <span class="rounded-full bg-surface-light px-2 py-0.5 font-mono text-[11px] font-bold text-gray-600">{{ $colProjects->count() }}</span>
                    </div>
                    <div class="mt-3 space-y-3">
                        @forelse ($colProjects as $project)
                            <a href="{{ route('admin.projects.show', $project) }}" class="block rounded-xl border border-surface-border bg-surface-light/60 p-3.5 transition-colors hover:border-brand-primary/40 hover:bg-white">
                                <p class="text-xs font-semibold text-brand-primary">{{ $project->client?->company_name }}</p>
                                <p class="mt-1 text-sm font-bold text-brand-navy">{{ $project->title }}</p>
                                <div class="mt-3 flex items-center justify-between text-[11px] text-gray-500">
                                    <span>{{ $project->progress }}%</span>
                                    <span>{{ $project->deadline?->format('M j') ?? 'No deadline' }}</span>
                                </div>
                            </a>
                        @empty
                            <p class="py-4 text-center text-xs text-gray-400">Empty</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                    <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3.5">Project</th>
                            <th class="px-5 py-3.5">Client</th>
                            <th class="px-5 py-3.5">Progress</th>
                            <th class="px-5 py-3.5">Deadline</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse ($projects as $project)
                            <tr class="hover:bg-surface-light/50">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="font-semibold text-brand-navy hover:text-brand-primary">{{ $project->title }}</a>
                                    <p class="text-xs text-gray-500">{{ $project->tasks_count }} tasks &middot; Priority: {{ ucfirst($project->priority) }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-gray-600">{{ $project->client?->company_name }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-20 overflow-hidden rounded-full bg-surface-light">
                                            <div class="h-full rounded-full bg-brand-primary" style="width: {{ $project->progress }}%"></div>
                                        </div>
                                        <span class="font-mono text-xs text-gray-600">{{ $project->progress }}%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-xs text-gray-500">{{ $project->deadline?->format('M j, Y') ?? '—' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-surface-light px-2.5 py-1 text-xs font-semibold text-brand-navy">
                                        {{ $statuses[$project->status] ?? $project->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right text-xs font-semibold">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="text-brand-navy hover:text-brand-primary">View</a>
                                    <span class="mx-1.5 text-gray-300">|</span>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="text-brand-primary hover:underline">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">No projects found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($projects->hasPages())
                <div class="border-t border-surface-border px-5 py-4">{{ $projects->links() }}</div>
            @endif
        </div>
    @endif
@endsection

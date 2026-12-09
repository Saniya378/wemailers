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
                <div><dt class="text-xs text-gray-500">Manager</dt><dd>{{ $project->manager?->name ?? 'Unassigned' }}</dd></div>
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
                <h2 class="font-display text-base font-bold text-brand-navy">Add Task to Project</h2>
                <form method="POST" action="{{ route('admin.tasks.store') }}" class="mt-4 grid gap-3 sm:grid-cols-12">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <input type="hidden" name="status" value="pending">
                    <div class="sm:col-span-5">
                        <input type="text" name="title" required placeholder="Task title..." class="w-full rounded-xl border border-surface-border px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="priority" class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                            <option value="medium">Medium Priority</option>
                            <option value="high">High Priority</option>
                            <option value="urgent">Urgent</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <input type="date" name="due_date" class="w-full rounded-xl border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="w-full rounded-xl bg-brand-primary px-4 py-2 text-sm font-semibold text-white hover:bg-brand-primary-hover">Add</button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-surface-border bg-white p-6 shadow-2xs">
                <h2 class="font-display text-base font-bold text-brand-navy">Tasks ({{ $project->tasks->count() }})</h2>
                <div class="mt-4 divide-y divide-surface-border">
                    @forelse ($project->tasks as $task)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                            <div>
                                <p @class(['text-sm font-semibold', 'line-through text-gray-400' => $task->status === 'completed', 'text-brand-navy' => $task->status !== 'completed'])>
                                    {{ $task->title }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Priority: {{ ucfirst($task->priority) }}
                                    @if ($task->due_date) &middot; Due {{ $task->due_date->format('M j, Y') }} @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.tasks.status', $task) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-surface-border px-2.5 py-1 text-xs font-semibold text-brand-navy">
                                        @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'review' => 'Review', 'completed' => 'Completed'] as $val => $label)
                                            <option value="{{ $val }}" @selected($task->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-gray-500">No tasks in this project yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

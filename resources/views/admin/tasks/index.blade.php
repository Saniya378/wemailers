@extends('layouts.admin')

@section('title', 'Tasks — WeMailers AMS')
@section('heading', 'Task Management')

@section('content')
    <div class="mb-6 rounded-2xl border border-surface-border bg-white p-5 shadow-2xs">
        <h2 class="font-display text-sm font-bold text-brand-navy">Quick Add Task</h2>
        <form method="POST" action="{{ route('admin.tasks.store') }}" class="mt-3 grid gap-3 sm:grid-cols-12">
            @csrf
            <input type="hidden" name="status" value="pending">
            <div class="sm:col-span-3">
                <select name="project_id" required class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="">Select Project *</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-4">
                <input type="text" name="title" required placeholder="Task title..." class="w-full rounded-xl border border-surface-border px-3.5 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <select name="priority" class="w-full rounded-xl border border-surface-border px-3 py-2 text-sm text-brand-navy focus:border-brand-primary focus:outline-none">
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                    <option value="low">Low</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <input type="date" name="due_date" class="w-full rounded-xl border border-surface-border px-3 py-2 text-xs text-brand-navy focus:border-brand-primary focus:outline-none">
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
                        <th class="px-5 py-3.5">Task</th>
                        <th class="px-5 py-3.5">Project</th>
                        <th class="px-5 py-3.5">Due Date</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($tasks as $task)
                        @php
                            $isOverdue = $task->due_date && $task->status !== 'completed' && $task->due_date->isPast();
                        @endphp
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-4">
                                <p @class(['font-semibold', 'line-through text-gray-400' => $task->status === 'completed', 'text-brand-navy' => $task->status !== 'completed'])>{{ $task->title }}</p>
                                <p class="text-xs text-gray-500">Priority: {{ ucfirst($task->priority) }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-600">{{ $task->project?->title }}</td>
                            <td @class(['px-5 py-4 text-xs font-medium', 'text-rose-600 font-bold' => $isOverdue, 'text-gray-500' => ! $isOverdue])>
                                {{ $task->due_date?->format('M j, Y') ?? '—' }}
                                @if ($isOverdue) (Overdue) @endif
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.tasks.status', $task) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-surface-border px-2.5 py-1 text-xs font-semibold text-brand-navy">
                                        @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'review' => 'Review', 'completed' => 'Completed'] as $val => $label)
                                            <option value="{{ $val }}" @selected($task->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right text-xs">
                                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-gray-400 hover:text-rose-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">No tasks found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tasks->hasPages())
            <div class="border-t border-surface-border px-5 py-4">{{ $tasks->links() }}</div>
        @endif
    </div>
@endsection

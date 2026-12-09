<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTaskRequest;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $tasks = Task::query()
            ->with(['project.client', 'assignee'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.tasks.index', [
            'tasks' => $tasks,
            'projects' => Project::query()->orderBy('title')->get(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($data['status'] === 'completed') {
            $data['completed_at'] = now();
        }

        $task = Task::query()->create($data);
        AuditLog::record('task.created', $task, ['title' => $task->title]);

        return back()->with('admin_success', 'Task added.');
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,review,completed'],
        ]);

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        AuditLog::record('task.status_updated', $task, ['status' => $task->status]);

        return back()->with('admin_success', 'Task status updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        AuditLog::record('task.deleted', $task, ['title' => $task->title]);
        $task->delete();

        return back()->with('admin_success', 'Task deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));
        $viewMode = $request->query('view') === 'kanban' ? 'kanban' : 'table';

        $projectsQuery = Project::query()
            ->with(['client', 'manager', 'teamMember'])
            ->withCount('tasks')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"));
                });
            })
            ->latest();

        $statuses = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'review' => 'Review',
            'revision' => 'Revision',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
        ];

        $projects = $viewMode === 'kanban'
            ? $projectsQuery->get()
            : $projectsQuery->paginate(15)->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'statuses' => $statuses,
            'viewMode' => $viewMode,
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['status' => 'pending', 'priority' => 'medium', 'progress' => 0, 'budget' => 0]),
            'clients' => Client::query()->orderBy('company_name')->get(),
            'teamMembers' => TeamMember::query()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create($request->validated());
        AuditLog::record('project.created', $project, ['title' => $project->title]);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('admin_success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $project->load(['client', 'manager', 'teamMember', 'tasks.assignee']);

        return view('admin.projects.show', [
            'project' => $project,
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'clients' => Client::query()->orderBy('company_name')->get(),
            'teamMembers' => TeamMember::query()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());
        AuditLog::record('project.updated', $project, ['status' => $project->status]);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('admin_success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        AuditLog::record('project.deleted', $project, ['title' => $project->title]);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('admin_success', 'Project deleted.');
    }
}

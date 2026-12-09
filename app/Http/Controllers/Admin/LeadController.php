<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeadRequest;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $leads = Lead::query()
            ->with('assignee')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'stages' => Lead::pipelineStages(),
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function create(): View
    {
        return view('admin.leads.form', [
            'lead' => new Lead(['status' => 'new', 'estimated_value' => 0]),
            'stages' => Lead::pipelineStages(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $lead = Lead::query()->create($request->validated());
        AuditLog::record('lead.created', $lead, ['name' => $lead->name]);

        return redirect()
            ->route('admin.leads.index')
            ->with('admin_success', 'Lead created.');
    }

    public function edit(Lead $lead): View
    {
        return view('admin.leads.form', [
            'lead' => $lead,
            'stages' => Lead::pipelineStages(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validated());
        AuditLog::record('lead.updated', $lead, ['status' => $lead->status]);

        return redirect()
            ->route('admin.leads.index')
            ->with('admin_success', 'Lead updated.');
    }

    public function convert(Lead $lead): RedirectResponse
    {
        $client = Client::query()->create([
            'company_name' => $lead->company ?: $lead->name,
            'contact_name' => $lead->name,
            'email' => $lead->email,
            'status' => 'active',
            'account_manager_id' => $lead->assigned_to,
            'notes' => $lead->notes,
        ]);

        $lead->update(['status' => 'converted']);
        AuditLog::record('lead.converted', $lead, ['client_id' => $client->id]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('admin_success', 'Lead converted into an active Client.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        AuditLog::record('lead.deleted', $lead, ['name' => $lead->name]);
        $lead->delete();

        return redirect()
            ->route('admin.leads.index')
            ->with('admin_success', 'Lead deleted.');
    }
}

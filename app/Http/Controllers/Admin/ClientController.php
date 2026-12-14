<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreClientRequest;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $clients = Client::query()
            ->with(['accountManager', 'teamMember'])
            ->withCount(['projects', 'invoices'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('company_name', 'like', "%{$search}%")
                        ->orWhere('contact_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('country', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.clients.index', [
            'clients' => $clients,
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.form', [
            'client' => new Client(['status' => 'active']),
            'teamMembers' => TeamMember::query()->active()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $client = Client::query()->create($request->validated());
        AuditLog::record('client.created', $client, ['company' => $client->company_name]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('admin_success', 'Client added successfully.');
    }

    public function show(Client $client): View
    {
        $client->load(['accountManager', 'teamMember', 'projects.manager', 'invoices']);

        return view('admin.clients.show', [
            'client' => $client,
        ]);
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', [
            'client' => $client,
            'teamMembers' => TeamMember::query()->active()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());
        AuditLog::record('client.updated', $client, ['company' => $client->company_name]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('admin_success', 'Client updated successfully.');
    }

    public function generateReviewLink(Client $client): RedirectResponse
    {
        $url = $client->reviewInviteUrl();

        AuditLog::record('client.review_link_generated', $client, ['company' => $client->company_name]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('admin_success', 'Private review link generated for '.$client->company_name.'.')
            ->with('review_invite_url', $url);
    }

    public function destroy(Client $client): RedirectResponse
    {
        AuditLog::record('client.deleted', $client, ['company' => $client->company_name]);
        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('admin_success', 'Client deleted.');
    }
}

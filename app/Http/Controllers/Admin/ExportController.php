<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\PageView;
use App\Models\Task;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request, string $type): StreamedResponse
    {
        $permission = match ($type) {
            'overview' => 'dashboard.view',
            'inquiries' => 'inquiries.manage',
            'leads' => 'leads.manage',
            'clients' => 'clients.manage',
            'invoices' => 'finance.manage',
            'campaigns' => 'dashboard.view',
            default => abort(404),
        };

        $user = $request->user();
        if ($user && $user->role_id !== null && ! $user->hasPermission($permission)) {
            abort(403, 'You do not have permission to export this report.');
        }

        AuditLog::record('report.exported', null, ['type' => $type]);

        return response()->streamDownload(function () use ($type): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            match ($type) {
                'overview' => $this->exportOverview($out),
                'inquiries' => $this->exportInquiries($out),
                'leads' => $this->exportLeads($out),
                'clients' => $this->exportClients($out),
                'invoices' => $this->exportInvoices($out),
                'campaigns' => $this->exportCampaigns($out),
            };

            fclose($out);
        }, "wemailers-{$type}-".date('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** @param resource $out */
    private function exportOverview($out): void
    {
        fputcsv($out, ['Metric', 'Value']);
        fputcsv($out, ['Website Visitors (Page Views)', PageView::query()->count()]);
        fputcsv($out, ['Total Leads', Lead::query()->count()]);
        fputcsv($out, ['Converted Leads', Lead::query()->where('status', 'converted')->count()]);
        fputcsv($out, ['Active Clients', Client::query()->where('status', 'active')->count()]);
        fputcsv($out, ['Total Inquiries', ContactInquiry::query()->count()]);
        fputcsv($out, ['Open Tasks', Task::query()->where('status', '!=', 'completed')->count()]);
        fputcsv($out, ['Revenue Collected', Invoice::query()->sum('paid_amount')]);
        fputcsv($out, ['Total Campaigns', Campaign::query()->count()]);
    }

    /** @param resource $out */
    private function exportInquiries($out): void
    {
        fputcsv($out, ['ID', 'Name', 'Email', 'Company', 'Service Interest', 'Status', 'Created At']);
        foreach (ContactInquiry::query()->latest()->cursor() as $row) {
            fputcsv($out, [$row->id, $row->name, $row->email, $row->company, $row->service_interest, $row->status, $row->created_at?->toDateTimeString()]);
        }
    }

    /** @param resource $out */
    private function exportLeads($out): void
    {
        fputcsv($out, ['ID', 'Name', 'Email', 'Company', 'Source', 'Status', 'Estimated Value', 'Created At']);
        foreach (Lead::query()->latest()->cursor() as $row) {
            fputcsv($out, [$row->id, $row->name, $row->email, $row->company, $row->source, $row->status, $row->estimated_value, $row->created_at?->toDateTimeString()]);
        }
    }

    /** @param resource $out */
    private function exportClients($out): void
    {
        fputcsv($out, ['ID', 'Company', 'Contact', 'Email', 'Country', 'Status', 'Created At']);
        foreach (Client::query()->latest()->cursor() as $row) {
            fputcsv($out, [$row->id, $row->company_name, $row->contact_name, $row->email, $row->country, $row->status, $row->created_at?->toDateTimeString()]);
        }
    }

    /** @param resource $out */
    private function exportInvoices($out): void
    {
        fputcsv($out, ['Invoice #', 'Client', 'Currency', 'Total', 'Paid', 'Status', 'Issued At', 'Due At']);
        foreach (Invoice::query()->with('client')->latest('issued_at')->cursor() as $row) {
            fputcsv($out, [$row->invoice_number, $row->client?->company_name, $row->currency, $row->total_amount, $row->paid_amount, $row->status, $row->issued_at?->toDateString(), $row->due_at?->toDateString()]);
        }
    }

    /** @param resource $out */
    private function exportCampaigns($out): void
    {
        fputcsv($out, ['ID', 'Campaign', 'Client', 'Platform', 'Sent', 'Delivered', 'Open Rate %', 'Click Rate %', 'Status']);
        foreach (Campaign::query()->with('client')->latest('sent_at')->cursor() as $row) {
            fputcsv($out, [$row->id, $row->name, $row->client?->company_name, $row->platform, $row->sent_count, $row->delivered_count, $row->open_rate, $row->click_rate, $row->status]);
        }
    }
}

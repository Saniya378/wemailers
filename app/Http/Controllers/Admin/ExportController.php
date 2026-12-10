<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\ClientReview;
use App\Models\ContactInquiry;
use App\Models\PageView;
use App\Models\PortfolioItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request, string $type): StreamedResponse
    {
        $permission = match ($type) {
            'overview' => 'dashboard.view',
            'inquiries' => 'inquiries.manage',
            'clients' => 'clients.manage',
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
                'clients' => $this->exportClients($out),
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
        fputcsv($out, ['Active Clients', Client::query()->where('status', 'active')->count()]);
        fputcsv($out, ['Active Projects', Project::query()->where('status', '!=', 'completed')->count()]);
        fputcsv($out, ['Total Inquiries', ContactInquiry::query()->count()]);
        fputcsv($out, ['Published Reviews', ClientReview::query()->published()->count()]);
        fputcsv($out, ['Published Portfolio Projects', PortfolioItem::query()->published()->count()]);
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
    private function exportClients($out): void
    {
        fputcsv($out, ['ID', 'Company', 'Contact', 'Email', 'Country', 'Status', 'Created At']);
        foreach (Client::query()->latest()->cursor() as $row) {
            fputcsv($out, [$row->id, $row->company_name, $row->contact_name, $row->email, $row->country, $row->status, $row->created_at?->toDateTimeString()]);
        }
    }
}

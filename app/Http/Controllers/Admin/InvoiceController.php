<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInvoiceRequest;
use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $invoices = Invoice::query()
            ->with('client')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$search}%"));
                });
            })
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'filters' => ['status' => $status, 'search' => $search],
        ]);
    }

    public function create(): View
    {
        $nextNumber = sprintf('WM-%s-%03d', date('Y'), Invoice::query()->count() + 1);

        return view('admin.invoices.form', [
            'invoice' => new Invoice([
                'invoice_number' => $nextNumber,
                'currency' => 'USD',
                'status' => 'draft',
                'subtotal' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'paid_amount' => 0,
                'issued_at' => now(),
                'due_at' => now()->addDays(14),
            ]),
            'clients' => Client::query()->orderBy('company_name')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = Invoice::query()->create($this->prepareData($request));
        AuditLog::record('invoice.created', $invoice, ['invoice_number' => $invoice->invoice_number]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('admin_success', 'Invoice created.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('client');

        return view('admin.invoices.show', [
            'invoice' => $invoice,
        ]);
    }

    public function edit(Invoice $invoice): View
    {
        return view('admin.invoices.form', [
            'invoice' => $invoice,
            'clients' => Client::query()->orderBy('company_name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(StoreInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update($this->prepareData($request));
        AuditLog::record('invoice.updated', $invoice, ['status' => $invoice->status]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('admin_success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        AuditLog::record('invoice.deleted', $invoice, ['invoice_number' => $invoice->invoice_number]);
        $invoice->delete();

        return redirect()
            ->route('admin.invoices.index')
            ->with('admin_success', 'Invoice deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(StoreInvoiceRequest $request): array
    {
        $validated = $request->validated();
        $subtotal = (float) $validated['subtotal'];
        $tax = (float) ($validated['tax_amount'] ?? 0);
        $discount = (float) ($validated['discount_amount'] ?? 0);
        $total = max(0, $subtotal + $tax - $discount);

        return [
            'invoice_number' => $validated['invoice_number'],
            'client_id' => $validated['client_id'],
            'currency' => $validated['currency'],
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'discount_amount' => $discount,
            'total_amount' => $total,
            'paid_amount' => (float) ($validated['paid_amount'] ?? 0),
            'status' => $validated['status'],
            'issued_at' => $validated['issued_at'],
            'due_at' => $validated['due_at'] ?? null,
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\Invoice;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Invoice|null $invoice */
        $invoice = $this->route('invoice');

        return [
            'invoice_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('invoices', 'invoice_number')->ignore($invoice?->id),
            ],
            'client_id' => ['required', 'exists:clients,id'],
            'currency' => ['required', 'string', Rule::in(['USD', 'EUR', 'GBP', 'PKR', 'AED'])],
            'subtotal' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'tax_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'discount_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'status' => ['required', 'string', Rule::in(['draft', 'sent', 'partial', 'paid', 'overdue', 'cancelled'])],
            'issued_at' => ['required', 'date'],
            'due_at' => ['nullable', 'date'],
        ];
    }
}

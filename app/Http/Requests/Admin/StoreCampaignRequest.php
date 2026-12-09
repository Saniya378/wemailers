<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampaignRequest extends FormRequest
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
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:160'],
            'platform' => ['required', 'string', Rule::in(['WeMailers', 'Mailchimp', 'Klaviyo', 'Brevo', 'HubSpot', 'SendChill'])],
            'sent_count' => ['required', 'integer', 'min:0'],
            'delivered_count' => ['required', 'integer', 'min:0'],
            'open_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'click_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'bounce_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'unsubscribe_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'string', Rule::in(['draft', 'scheduled', 'active', 'completed'])],
            'sent_at' => ['nullable', 'date'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\ContactInquiry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInquiryRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(array_keys(ContactInquiry::statusOptions()))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

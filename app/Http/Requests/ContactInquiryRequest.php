<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactInquiryRequest extends FormRequest
{
    /**
     * Service options available on the Contact Us form.
     *
     * @return array<int, string>
     */
    public static function serviceOptions(): array
    {
        return [
            'Email Marketing',
            'Marketing Automation',
            'Social Media Management',
            'SEO & Content Marketing',
            'Paid Advertising',
            'Email Deliverability',
            'General Inquiry',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'service_interest' => ['required', 'string', Rule::in(self::serviceOptions())],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }
}

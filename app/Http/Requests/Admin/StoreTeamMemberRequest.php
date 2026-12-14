<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeamMemberRequest extends FormRequest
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
        $teamMember = $this->route('team');

        return [
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:120'],
            'profile_title' => ['nullable', 'string', 'max:200'],
            'profile_description' => ['nullable', 'string', 'max:5000'],
            'intro_video_url' => ['nullable', 'url', 'max:500'],
            'intro_video' => ['nullable', 'file', 'mimes:mp4,webm,mov', 'max:20480'],
            'remove_intro_video' => ['nullable', 'boolean'],
            'review_ids' => ['nullable', 'array'],
            'review_ids.*' => ['integer', 'exists:client_reviews,id'],
            'monogram' => ['required', 'string', 'max:4'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'figma_url' => ['nullable', 'url', 'max:255'],
            'upwork_url' => ['nullable', 'url', 'max:255'],
            'fiverr_url' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,svg', 'max:4096'],
            'photo_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:999',
                Rule::unique('team_members', 'sort_order')->ignore($teamMember),
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sort_order.unique' => 'This sort order is already assigned to another team member. Please choose a different number.',
        ];
    }
}

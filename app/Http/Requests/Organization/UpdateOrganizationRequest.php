<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('organization.update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'vision' => ['required', 'string', 'min:20'],
            'mission' => ['required', 'string', 'min:20'],
            'about' => ['nullable', 'string'],
            'address_line' => ['nullable', 'string', 'max:200'],
            'district' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'whatsapp_link' => ['nullable', 'url'],
            'website_url' => ['nullable', 'url'],
            'social_links' => ['nullable', 'array'],
            'social_links.instagram' => ['nullable', 'string', 'max:200'],
            'social_links.facebook' => ['nullable', 'string', 'max:200'],
            'locale_default' => ['nullable', 'in:id,en'],
            'meta' => ['nullable', 'array'],
        ];
    }
}

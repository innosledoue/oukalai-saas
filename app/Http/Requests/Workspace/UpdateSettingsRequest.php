<?php

namespace App\Http\Requests\Workspace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:150'],
            'region'            => ['nullable', 'string', 'max:100'],
            'city'              => ['nullable', 'string', 'max:100'],
            'phone'             => ['nullable', 'string', 'max:20'],
            'email'             => ['nullable', 'email', 'max:150'],
            'primary_color'     => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color'   => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'default_contribution_amount' => ['nullable', 'numeric', 'min:0'],
            'default_frequency' => ['required', Rule::in(['monthly', 'quarterly', 'yearly', 'punctual'])],
            'logo'              => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }
}

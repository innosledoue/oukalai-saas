<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssociationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            'name'              => ['sometimes', 'required', 'string', 'max:150'],
            'type'              => ['sometimes', 'required', 'in:mudev,club,association,autre'],
            'region'            => ['nullable', 'string', 'max:100'],
            'city'              => ['nullable', 'string', 'max:100'],
            'phone'             => ['nullable', 'string', 'max:20'],
            'email'             => ['nullable', 'email', 'max:150'],
            'primary_color'     => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'subscription_plan' => ['nullable', 'in:free,starter,pro'],
            'is_active'         => ['nullable', 'boolean'],
            'suspension_reason' => ['nullable', 'string', 'max:500'],
            'default_contribution_amount' => ['nullable', 'numeric', 'min:0'],
            'default_frequency' => ['nullable', 'in:monthly,quarterly,yearly,punctual'],
        ];
    }
}

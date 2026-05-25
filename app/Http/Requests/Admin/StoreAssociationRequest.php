<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssociationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isSuperAdmin();
    }

    public function rules(): array
    {
        return [
            // Association
            'name'             => ['required', 'string', 'max:150'],
            'type'             => ['required', 'in:mudev,club,association,autre'],
            'region'           => ['nullable', 'string', 'max:100'],
            'city'             => ['nullable', 'string', 'max:100'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'email'            => ['nullable', 'email', 'max:150'],
            'primary_color'    => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'subscription_plan'=> ['nullable', 'in:free,starter,pro'],

            // Admin (président / trésorier) à créer en même temps
            'admin_first_name' => ['required', 'string', 'max:100'],
            'admin_last_name'  => ['required', 'string', 'max:100'],
            'admin_phone'      => ['required', 'string', 'max:20', 'unique:users,phone'],
            'admin_email'      => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'admin_password'   => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}

<?php

namespace App\Http\Requests\Workspace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isModerator());
    }

    public function rules(): array
    {
        return [
            'first_name'  => ['required', 'string', 'max:100'],
            'last_name'   => ['required', 'string', 'max:100'],
            'phone'       => ['required', 'string', 'max:20', 'unique:users,phone'],
            'email'       => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'commission_id' => ['nullable', 'integer', Rule::exists('commissions', 'id')->where('association_id', $this->user()->association_id)],
            'role'        => ['required', Rule::in(['member', 'moderator'])],
            'membership_status' => ['nullable', Rule::in(['active', 'late', 'suspended'])],
        ];
    }
}

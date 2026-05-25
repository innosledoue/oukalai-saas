<?php

namespace App\Http\Requests\Workspace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isModerator());
    }

    public function rules(): array
    {
        $memberId = $this->route('member')?->id;

        return [
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name'  => ['sometimes', 'required', 'string', 'max:100'],
            'phone'      => ['sometimes', 'required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($memberId)],
            'email'      => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($memberId)],
            'commission_id' => ['nullable', 'integer', Rule::exists('commissions', 'id')->where('association_id', $this->user()->association_id)],
            'membership_status' => ['nullable', Rule::in(['active', 'late', 'suspended'])],
            'is_active'  => ['nullable', 'boolean'],
        ];
    }
}

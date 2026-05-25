<?php

namespace App\Http\Requests\Workspace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('campaigns.manage');
    }

    public function rules(): array
    {
        return [
            'name'              => ['sometimes', 'required', 'string', 'max:200'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'amount_per_member' => ['sometimes', 'required', 'numeric', 'min:0'],
            'target_amount'     => ['nullable', 'numeric', 'min:0'],
            'audience'          => ['sometimes', 'required', Rule::in(['all', 'commission'])],
            'commission_id'     => [
                'nullable',
                'integer',
                Rule::exists('commissions', 'id')->where('association_id', $this->user()->association_id),
            ],
            'start_date'        => ['sometimes', 'required', 'date'],
            'end_date'          => ['nullable', 'date', 'after_or_equal:start_date'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status'            => ['sometimes', Rule::in(['draft', 'active', 'closed', 'archived'])],
        ];
    }
}

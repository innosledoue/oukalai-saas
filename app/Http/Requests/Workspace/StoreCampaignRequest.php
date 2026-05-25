<?php

namespace App\Http\Requests\Workspace;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('campaigns.manage');
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:200'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'amount_per_member' => ['required', 'numeric', 'min:0'],
            'target_amount'     => ['nullable', 'numeric', 'min:0'],
            'audience'          => ['required', Rule::in(['all', 'commission'])],
            'commission_id'     => [
                'nullable',
                'required_if:audience,commission',
                'integer',
                Rule::exists('commissions', 'id')->where('association_id', $this->user()->association_id),
            ],
            'start_date'        => ['required', 'date'],
            'end_date'          => ['nullable', 'date', 'after_or_equal:start_date'],
            'reminders_enabled' => ['nullable', 'boolean'],
            'status'            => ['nullable', Rule::in(['draft', 'active'])],
        ];
    }
}

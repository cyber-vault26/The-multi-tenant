<?php

namespace App\Http\Requests\Modules\Accounting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $orgId = $this->user()->organization_id;

        return [
            'reference_no' => 'required|string',
            'voucher_type' => 'required|in:receipt,payment,journal,purchases,sales',
            'dr_account'   => [
                'required',
                Rule::exists('subsidiaries', 'id')
                    ->where('organization_id', $orgId)
                    ->whereNull('deleted_at'),
            ],
            'cr_account'   => [
                'required',
                Rule::exists('subsidiaries', 'id')
                    ->where('organization_id', $orgId)
                    ->whereNull('deleted_at'),
            ],
            'amount'       => 'required|numeric|min:0.01',
            'date_'        => 'required|date',
            'description'  => 'nullable|string',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->dr_account && $this->cr_account && $this->dr_account === $this->cr_account) {
                $validator->errors()->add('cr_account', 'The debit and credit account must be different.');
            }
        });
    }
}

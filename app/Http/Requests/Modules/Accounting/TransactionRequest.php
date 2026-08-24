public function rules(): array
{
    return [
        'reference_no' => 'required|string',
        'voucher_type' => 'required|in:receipt,payment,journal,purchases,sales',
        'dr_account'   => 'required|exists:subsidiaries,id',
        'cr_account'   => 'required|exists:subsidiaries,id',
        'amount'       => 'required|numeric|min:0.01',
        'date_'        => 'required|date',
        'description'  => 'nullable|string'
    ];
}

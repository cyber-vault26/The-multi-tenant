<?php

namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Transaction extends Model
{
    use SoftDeletes, HasAuditColumns;

    protected $table = 'transaction_vouchers';

    protected $fillable = [
        'organization_id',
        'reference_no',
        'voucher_type',
        'dr_account',
        'cr_account',
        'amount',
        'date_',
        'description',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new OrganizationScope);
    }

    public function debitAccount()
    {
        return $this->belongsTo(Subsidiary::class, 'dr_account');
    }

    public function creditAccount()
    {
        return $this->belongsTo(Subsidiary::class, 'cr_account');
    }
}
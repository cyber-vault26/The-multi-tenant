<?php

namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Transaction extends Model {
    use HasAuditColumns;

    protected $table = 'transaction_vouchers'; // Mapping to your SQL table

    protected static function booted() {
        static::addGlobalScope(new OrganizationScope);
    }

    // Double Entry Relationships
    public function debitAccount() {
        return $this->belongsTo(Subsidiary::class, 'dr_account');
    }

    public function creditAccount() {
        return $this->belongsTo(Subsidiary::class, 'cr_account');
    }
}

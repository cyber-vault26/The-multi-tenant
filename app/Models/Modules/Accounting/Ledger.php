<?php

namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Ledger extends Model
{
    use SoftDeletes, HasAuditColumns;

    protected $table = 'ledgers';

    protected $fillable = [
        'organization_id',
        'submain_id',
        'name',
        'status',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new OrganizationScope);
    }

    public function submain()
    {
        return $this->belongsTo(AccountingSubmain::class, 'submain_id');
    }

    public function subsidiaries()
    {
        return $this->hasMany(Subsidiary::class, 'ledger_id');
    }
}
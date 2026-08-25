<?php

namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Subsidiary extends Model
{
    use SoftDeletes, HasAuditColumns;

    protected $table = 'subsidiaries';

    protected $fillable = [
        'organization_id',
        'ledger_id',
        'name',
        'type',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new OrganizationScope);
    }

    public function ledger()
    {
        return $this->belongsTo(Ledger::class, 'ledger_id');
    }
}
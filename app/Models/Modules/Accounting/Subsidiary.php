<?php
namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Subsidiary extends Model {
    use HasAuditColumns; // Handles multi-tenancy ID & Who-did-what

    protected $fillable = ['organization_id', 'ledger_id', 'name', 'type'];

    protected static function booted() {
        static::addGlobalScope(new OrganizationScope);
    }
}

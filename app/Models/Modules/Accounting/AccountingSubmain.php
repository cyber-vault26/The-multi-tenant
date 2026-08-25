<?php
namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class AccountingSubmain extends Model {
    use HasAuditColumns;
    protected $fillable = ['organization_id', 'master_id', 'name'];
    protected static function booted() {
        static::addGlobalScope(new OrganizationScope);
    }
}

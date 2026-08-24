<?php

namespace App\Models\Modules\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;

class Ledger extends Model {
    use HasAuditColumns; // Automatic Created_by / Deleted_by

    protected $fillable = ['name', 'submain_id', 'status'];

    protected static function booted() {
        static::addGlobalScope(new OrganizationScope);
    }

    public function subsidiaries() {
        return $this->hasMany(Subsidiary::class);
    }
}

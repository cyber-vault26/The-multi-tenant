<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

trait HasAuditColumns {
    use SoftDeletes;

    protected static function bootHasAuditColumns() {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->organization_id = Auth::user()->organization_id;
                $model->created_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->save(); // Save the deleted_by user before the record disappears
            }
        });
    }
}

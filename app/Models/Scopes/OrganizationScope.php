<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class OrganizationScope implements Scope {
    public function apply(Builder $builder, Model $model) {
        if (Auth::check()) {
            // Force every query to include organization_id
            $builder->where($model->getTable().'.organization_id', Auth::user()->organization_id);
        }
    }
}

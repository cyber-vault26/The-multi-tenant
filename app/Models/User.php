<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Traits\HasAuditColumns;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements JWTSubject 
{
    use HasAuditColumns, Notifiable, Notifiable;

    protected $fillable = [
        'organization_id', 
        'name', 
        'email', 
        'password', 
        'phone', 
        'usertype', 
        'status',
        'branch_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    // JWT Required Methods
    public function getJWTIdentifier() { return $this->getKey(); }
    public function getJWTCustomClaims() { 
        return [
            'org_id' => $this->organization_id,
            'role' => $this->usertype
        ]; 
    }

    public function organization() {
        return $this->belongsTo(Organization::class);
    }
}

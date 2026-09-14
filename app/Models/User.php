<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Traits\HasAuditColumns;
use App\Models\Scopes\OrganizationScope;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements JWTSubject
{
    use HasAuditColumns, Notifiable;

    /**
     * Scope every query (User::all(), User::find(), etc.) to the
     * authenticated user's own organization. This only applies once a
     * user is authenticated, so it never interferes with login,
     * registration, or password reset, which all run as a guest.
     */
    protected static function booted()
    {
        static::addGlobalScope(new OrganizationScope);
    }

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

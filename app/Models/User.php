<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
        'timezone',
        'language',
        'settings',
        'permissions',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'settings' => 'json',
        'permissions' => 'json',
        'is_active' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_recovery_codes' => 'json',
        'password' => 'hashed',
    ];

    /**
     * User roles
     */
    const ROLES = [
        'admin' => 'System Admin',
        'tenant_admin' => 'Tenant Admin',
        'manager' => 'Manager',
        'user' => 'User',
    ];

    /**
     * Relationship: Tenant
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Check if user is system admin
     */
    public function isSystemAdmin()
    {
        return $this->role === 'admin' && is_null($this->tenant_id);
    }

    /**
     * Check if user is tenant admin
     */
    public function isTenantAdmin()
    {
        return $this->role === 'tenant_admin';
    }

    /**
     * Get the user's role name
     */
    public function getRoleNameAttribute()
    {
        return self::ROLES[$this->role] ?? 'User';
    }

    /**
     * Check if user is admin (system or tenant)
     */
    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'tenant_admin']);
    }

    /**
     * Check if user is manager
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

    /**
     * Check if user has role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user can perform action
     */
    public function can($permission)
    {
        // Simple permission system - can be expanded
        $permissions = [
            'admin' => ['*'],
            'manager' => [
                'users.view', 'users.create', 'users.edit',
                'agents.view', 'agents.create', 'agents.edit', 'agents.delete',
                'settings.view', 'settings.edit',
            ],
            'user' => [
                'agents.view', 'agents.create',
                'profile.view', 'profile.edit',
            ],
        ];

        $userPermissions = $permissions[$this->role] ?? [];
        
        return in_array('*', $userPermissions) || in_array($permission, $userPermissions);
    }

    /**
     * Get user's AI agents
     */
    public function aiAgents()
    {
        return $this->hasMany(AiAgent::class);
    }

    /**
     * Get user's notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get user's files
     */
    public function files()
    {
        return $this->hasMany(File::class);
    }

    /**
     * Get user's owned teams
     */
    public function ownedTeams()
    {
        return $this->hasMany(Team::class, 'owner_id');
    }

    /**
     * Get teams user is member of
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_members')
                    ->withPivot('role', 'permissions', 'joined_at')
                    ->withTimestamps();
    }

    /**
     * Get user's integrations
     */
    public function integrations()
    {
        return $this->hasMany(Integration::class);
    }

    /**
     * Get user's support tickets
     */
    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * Get user's reports
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get user's scheduled reports
     */
    public function scheduledReports()
    {
        return $this->hasMany(ScheduledReport::class);
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for users within a tenant
     */
    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope for system admins
     */
    public function scopeSystemAdmins($query)
    {
        return $query->where('role', 'admin')->whereNull('tenant_id');
    }

    /**
     * Scope for users with role
     */
    public function scopeWithRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Set default role if not provided
            if (!$user->role) {
                $user->role = 'user';
            }
        });

        static::created(function ($user) {
            // Additional setup can be done here
        });
    }
}

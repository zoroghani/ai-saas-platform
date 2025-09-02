<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'slug',
        'email',
        'subdomain',
        'domain',
        'status',
        'plan',
        'max_users',
        'max_storage',
        'max_ai_agents',
        'trial_ends_at',
        'subscription_ends_at',
        'suspended_at',
        'suspension_reason',
        'settings',
        'data'
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'suspended_at' => 'datetime',
        'settings' => 'json',
        'data' => 'json',
    ];

    /**
     * Available plans
     */
    const PLANS = [
        'starter' => 'Starter',
        'basic' => 'Basic',
        'pro' => 'Pro',
        'enterprise' => 'Enterprise',
    ];

    /**
     * Plan limits
     */
    const PLAN_LIMITS = [
        'starter' => [
            'max_users' => 5,
            'max_storage' => 512, // MB
            'max_ai_agents' => 2,
        ],
        'basic' => [
            'max_users' => 10,
            'max_storage' => 1024, // MB
            'max_ai_agents' => 5,
        ],
        'pro' => [
            'max_users' => 50,
            'max_storage' => 10240, // MB
            'max_ai_agents' => 20,
        ],
        'enterprise' => [
            'max_users' => 999,
            'max_storage' => 102400, // MB
            'max_ai_agents' => 100,
        ],
    ];

    /**
     * Get tenant users
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get tenant domains
     */
    public function domains()
    {
        return $this->hasMany(Domain::class);
    }

    /**
     * Get tenant AI agents
     */
    public function aiAgents()
    {
        return $this->hasMany(AiAgent::class);
    }

    /**
     * Get the tenant's primary domain
     */
    public function getPrimaryDomainAttribute()
    {
        return $this->domains()->where('is_primary', true)->first();
    }

    /**
     * Get the tenant's full URL
     */
    public function getUrlAttribute()
    {
        if ($this->primary_domain) {
            return 'https://' . $this->primary_domain->domain;
        }
        
        return 'https://' . $this->subdomain . '.' . config('app.domain');
    }

    /**
     * Check if tenant is on trial
     */
    public function isOnTrial()
    {
        return $this->status === 'trial' && $this->trial_ends_at && $this->trial_ends_at > now();
    }

    /**
     * Check if tenant is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if tenant subscription is active
     */
    public function hasActiveSubscription()
    {
        return $this->subscription_ends_at && $this->subscription_ends_at > now();
    }

    /**
     * Check if tenant is suspended
     */
    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    /**
     * Get plan limits
     */
    public function getPlanLimits()
    {
        return self::PLAN_LIMITS[$this->plan] ?? self::PLAN_LIMITS['starter'];
    }

    /**
     * Check if tenant can create more users
     */
    public function canCreateMoreUsers()
    {
        $limits = $this->getPlanLimits();
        return $this->users()->count() < $limits['max_users'];
    }

    /**
     * Check if tenant can create more AI agents
     */
    public function canCreateMoreAiAgents()
    {
        $limits = $this->getPlanLimits();
        return $this->aiAgents()->count() < $limits['max_ai_agents'];
    }

    /**
     * Get tenant's AI agents count
     */
    public function getAiAgentsCountAttribute()
    {
        return $this->aiAgents()->count();
    }

    /**
     * Get tenant's users count
     */
    public function getUsersCountAttribute()
    {
        return $this->users()->count();
    }

    /**
     * Scope for active tenants
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for trial tenants
     */
    public function scopeOnTrial($query)
    {
        return $query->where('status', 'trial')
                    ->where('trial_ends_at', '>', now());
    }

    /**
     * Scope for expired trials
     */
    public function scopeTrialExpired($query)
    {
        return $query->where('status', 'trial')
                    ->where('trial_ends_at', '<=', now());
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tenant) {
            // Generate slug if not provided
            if (!$tenant->slug) {
                $tenant->slug = \Illuminate\Support\Str::slug($tenant->name);
            }

            // Set default plan limits
            $limits = self::PLAN_LIMITS[$tenant->plan] ?? self::PLAN_LIMITS['starter'];
            $tenant->max_users = $tenant->max_users ?: $limits['max_users'];
            $tenant->max_storage = $tenant->max_storage ?: $limits['max_storage'];
            $tenant->max_ai_agents = $tenant->max_ai_agents ?: $limits['max_ai_agents'];

            // Set default trial period (14 days)
            if ($tenant->status === 'trial' && !$tenant->trial_ends_at) {
                $tenant->trial_ends_at = now()->addDays(14);
            }
            
            // Set default status
            if (!$tenant->status) {
                $tenant->status = 'trial';
            }
            
            // Set default plan
            if (!$tenant->plan) {
                $tenant->plan = 'starter';
            }
        });

        static::created(function ($tenant) {
            // Create default domain if subdomain is provided
            if ($tenant->subdomain) {
                $tenant->domains()->create([
                    'domain' => $tenant->subdomain . '.' . config('app.domain'),
                    'is_primary' => true,
                ]);
            }
        });
    }
}

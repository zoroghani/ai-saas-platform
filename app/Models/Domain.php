<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;

    protected $fillable = [
        'domain',
        'tenant_id',
        'is_primary',
        'is_verified',
        'verified_at',
        'ssl_config'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'ssl_config' => 'json'
    ];

    /**
     * Get the tenant that owns this domain
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope for primary domains
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope for verified domains
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Mark domain as verified
     */
    public function markAsVerified()
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);
    }

    /**
     * Set as primary domain
     */
    public function setAsPrimary()
    {
        // Remove primary status from other domains of this tenant
        $this->tenant->domains()->update(['is_primary' => false]);
        
        // Set this domain as primary
        $this->update(['is_primary' => true]);
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($domain) {
            // If this is the first domain for the tenant, make it primary
            if (!$domain->tenant->domains()->exists()) {
                $domain->is_primary = true;
            }
        });
    }
}

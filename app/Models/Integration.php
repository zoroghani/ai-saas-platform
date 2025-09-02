<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'type',
        'name',
        'config',
        'status',
        'last_sync',
        'error_message',
        'sync_count'
    ];

    protected $casts = [
        'config' => 'array',
        'last_sync' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function webhooks()
    {
        return $this->hasMany(Webhook::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isConnected()
    {
        return in_array($this->status, ['active', 'connected']);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}

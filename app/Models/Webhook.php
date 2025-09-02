<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'integration_id',
        'url',
        'secret',
        'events',
        'status',
        'last_triggered',
        'success_count',
        'failure_count',
        'headers'
    ];

    protected $casts = [
        'events' => 'array',
        'headers' => 'array',
        'last_triggered' => 'datetime'
    ];

    public function integration()
    {
        return $this->belongsTo(Integration::class);
    }

    public function logs()
    {
        return $this->hasMany(WebhookLog::class);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function supportsEvent($event)
    {
        return in_array($event, $this->events ?? []);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

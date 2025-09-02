<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'name',
        'type',
        'filters',
        'config',
        'file_path',
        'format',
        'status',
        'generated_at',
        'expires_at'
    ];

    protected $casts = [
        'filters' => 'array',
        'config' => 'array',
        'generated_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(ReportTemplate::class, 'type', 'type');
    }

    public function isReady()
    {
        return $this->status === 'completed' && $this->file_path;
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at < now();
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }
}

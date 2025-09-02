<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'name',
        'template_type',
        'frequency',
        'config',
        'filters',
        'format',
        'recipients',
        'is_active',
        'last_run',
        'next_run'
    ];

    protected $casts = [
        'config' => 'array',
        'filters' => 'array',
        'recipients' => 'array',
        'is_active' => 'boolean',
        'last_run' => 'datetime',
        'next_run' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(ReportTemplate::class, 'template_type', 'type');
    }

    public function isDue()
    {
        return $this->is_active && $this->next_run && $this->next_run <= now();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDue($query)
    {
        return $query->where('is_active', true)
                    ->where('next_run', '<=', now());
    }

    public function scopeByFrequency($query, $frequency)
    {
        return $query->where('frequency', $frequency);
    }
}

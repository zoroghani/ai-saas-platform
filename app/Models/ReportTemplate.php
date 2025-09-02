<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'config',
        'fields',
        'default_filters',
        'is_active'
    ];

    protected $casts = [
        'config' => 'array',
        'fields' => 'array',
        'default_filters' => 'array',
        'is_active' => 'boolean'
    ];

    public function reports()
    {
        return $this->hasMany(Report::class, 'type', 'type');
    }

    public function scheduledReports()
    {
        return $this->hasMany(ScheduledReport::class, 'template_type', 'type');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}

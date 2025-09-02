<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'filename',
        'path',
        'size',
        'mime_type',
        'folder',
        'tags',
        'description',
        'share_token',
        'share_expires_at',
        'share_password',
        'download_count',
        'share_count'
    ];

    protected $casts = [
        'tags' => 'array',
        'share_expires_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedSizeAttribute()
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = $this->size;
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getFileTypeAttribute()
    {
        return strtoupper(pathinfo($this->name, PATHINFO_EXTENSION));
    }

    public function getIsSharedAttribute()
    {
        return !is_null($this->share_token) && 
               (!$this->share_expires_at || $this->share_expires_at > now());
    }

    public function scopeShared($query)
    {
        return $query->whereNotNull('share_token')
                    ->where(function($q) {
                        $q->whereNull('share_expires_at')
                          ->orWhere('share_expires_at', '>', now());
                    });
    }
}

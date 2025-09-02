<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'user_id',
        'role',
        'status',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isAdmin()
    {
        return in_array($this->role, ['owner', 'admin']);
    }

    public function isManager()
    {
        return in_array($this->role, ['owner', 'admin', 'manager']);
    }

    public function canInvite()
    {
        return $this->isManager();
    }

    public function canManageMembers()
    {
        return $this->isAdmin();
    }
}

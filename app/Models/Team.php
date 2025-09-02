<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'settings',
        'plan',
        'status'
    ];

    protected $casts = [
        'settings' => 'array'
    ];

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function invitations()
    {
        return $this->hasMany(TeamInvitation::class);
    }

    public function owner()
    {
        return $this->hasOneThrough(
            User::class,
            TeamMember::class,
            'team_id',
            'id',
            'id',
            'user_id'
        )->where('team_members.role', 'owner');
    }

    public function admins()
    {
        return $this->hasMany(TeamMember::class)->where('role', 'admin');
    }

    public function getMemberCount()
    {
        return $this->members()->count();
    }
}

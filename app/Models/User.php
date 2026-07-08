<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nim', 'nidn', 'name', 'email', 'password',
        'role', 'is_dosen', 'is_active', 'fcm_token', 'photo',
        'phone', 'address', 'last_login_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_dosen' => 'boolean',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('status', 'role', 'joined_at', 'left_at')
            ->withTimestamps();
    }

    public function ownedGroups()
    {
        return $this->hasMany(Group::class, 'created_by');
    }

    public function supervisedGroups()
    {
        return $this->hasMany(Group::class, 'dosen_id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_dosen', 'dosen_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isDosen(): bool { return $this->role === 'dosen' || $this->is_dosen; }
    public function isKetua(): bool { return $this->role === 'ketua'; }

    public function getAvatarUrlAttribute(): string
    {
        return $this->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }
}
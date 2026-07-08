<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'sks', 'semester', 'description', 'is_active'
    ];

    protected $casts = [
        'sks' => 'integer',
        'semester' => 'integer',
        'is_active' => 'boolean',
    ];

    public function dosen()
    {
        return $this->belongsToMany(User::class, 'course_dosen', 'course_id', 'dosen_id')
            ->withPivot('is_main')
            ->withTimestamps();
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
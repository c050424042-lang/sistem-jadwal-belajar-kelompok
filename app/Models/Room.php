<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'name', 'capacity', 'location', 'status'];

    protected $casts = ['capacity' => 'integer'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
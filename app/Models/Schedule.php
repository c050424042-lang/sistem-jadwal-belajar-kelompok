<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'group_id', 'room_id', 'date', 'start_time', 'end_time',
        'topic', 'description', 'dosen_comment', 'dosen_comment_at',
        'created_by', 'status', 'is_online', 'meeting_link'
    ];

    protected $casts = [
        'date' => 'date',
        'dosen_comment_at' => 'datetime',
        'is_online' => 'boolean',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getFormattedDateAttribute(): string
    {
        return Carbon::parse($this->date)->format('d/m/Y');
    }

    public function getFormattedTimeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('H:i') . ' - ' .
               Carbon::parse($this->end_time)->format('H:i');
    }

    public function getIsPastAttribute(): bool
    {
        return Carbon::parse($this->date . ' ' . $this->end_time)->isPast();
    }
}
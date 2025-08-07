<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $primaryKey = 'room_id';

    protected $fillable = [
        'room_name',
        'capacity',
        'is_lab'
    ];

    protected $casts = [
        'is_lab' => 'boolean',
        'capacity' => 'integer'
    ];

    /**
     * Get the schedule entries for this room
     */
    public function scheduleEntries()
    {
        return $this->hasMany(ScheduleEntry::class, 'room_id', 'room_id');
    }
} 
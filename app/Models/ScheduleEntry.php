<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleEntry extends Model
{
    use HasFactory;

    protected $table = 'schedule_entries';
    protected $primaryKey = 'entry_id';

    protected $fillable = [
        'group_id',
        'room_id',
        'instructor',
        'subject_code',
        'subject_description',
        'unit',
        'day',
        'start_time',
        'end_time',
        'block',
        'year_level',
        'employment_type'
    ];

    protected $casts = [
        'unit' => 'integer',
        'start_time' => 'string',
        'end_time' => 'string',
        'room_id' => 'integer',
        'employment_type' => 'string'
    ];

    /**
     * Get the schedule group for this entry
     */
    public function scheduleGroup()
    {
        return $this->belongsTo(ScheduleGroup::class, 'group_id', 'group_id');
    }

    /**
     * Get the room for this schedule entry
     */
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id', 'room_id');
    }

    /**
     * Get the drafts for this schedule entry
     */
    public function drafts()
    {
        return $this->hasMany(Draft::class);
    }
} 
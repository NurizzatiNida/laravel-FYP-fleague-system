<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'training_id',
        'match_id',
        'player_name',
        'group_name',
        'training_name',
        'match_name',
        'attendance',
        'date',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function trainings()
    {
        return $this->belongsTo(ScheduleTraining::class, 'training_id');
    }

    public function matches()
    {
        return $this->belongsTo(ScheduleMatch::class, 'match_id');
    }



}

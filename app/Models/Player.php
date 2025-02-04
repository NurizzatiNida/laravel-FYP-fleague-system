<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gender',
        'address',
        'phoneno',
        'dob',
        'group_id',
        'qualification'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault(); // Provides a default value if null
    }
    
    public function player()
    {
        return $this->hasOne(Player::class, 'user_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id')->withDefault();
    }

    public function trainings()
    {
        return $this->hasMany(ScheduleTraining::class, 'group_id', 'player_schedule_training', 'player_id', 'training_id'); // Ensure column exists
    }
    
    public function matches()
    {
        return $this->hasMany(ScheduleMatch::class, 'group_id',  'player_schedule_match', 'player_id', 'match_id'); // Ensure column exists
    }
    

    public function schedules()
    {
        return $this->hasMany(ScheduleTraining::class, 'group_id', 'group_id');
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'player_id', 'id');
    }

}

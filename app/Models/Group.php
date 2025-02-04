<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $table = 'groups'; // Table name
    protected $fillable = ['name', 'coach_id', 'description']; // Fillable fields


    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function trainings()
    {
        return $this->hasMany(ScheduleTraining::class, 'group_id', 'id');
    }

    public function matches()
    {
        return $this->hasMany(ScheduleMatch::class, 'group_id', 'id');
    }

    public function scopeWithCoach($query, $coachId)
    {
        return $query->where('coach_id', $coachId);
    }

    public function players()
    {
        return $this->hasMany(Player::class, 'group_id');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'gender',
        'address',
        'phoneno',
        'dob'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function schedule()
    {
        return $this->hasMany(Time::class, 'coach_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id'); // Assuming group_id exists in users table
    }

    public function trainings()
    {
        return $this->hasMany(ScheduleTraining::class, 'coach_id');
    }
    

}

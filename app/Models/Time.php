<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    use HasFactory;

    protected $table = 'times'; // Specify the correct table
    protected $fillable = ['time', 'time_id']; // Specify the fillable fields 


    public function scheduleTrainings()
    {
        return $this->hasMany(ScheduleTraining::class);
    }

    public function scheduleMatches()
    {
        return $this->hasMany(ScheduleMatch::class);
    }

}

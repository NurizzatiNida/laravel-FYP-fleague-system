<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
 
class ScheduleTraining extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'trainings';

    protected $fillable = [
        'name',
        'date',
        'time_id', // Ensure the column exists in your database
        'group_id',
        'Remark',
        'status',
        'venue',
        'image',
        'deleted_at', // This is not typically included in fillable
    ];
    

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id'); // Replace 'player_id' with the correct foreign key column name
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    public function time()
    {
        return $this->belongsTo(Time::class, 'time_id');
    }
    
    public function players()
    {
        return $this->belongsToMany(Player::class, 'player_schedule_training', 'training_id', 'player_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'training_id');
    }

    
    

}

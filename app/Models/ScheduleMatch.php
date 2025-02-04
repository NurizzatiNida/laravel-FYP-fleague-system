<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduleMatch extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'matches';

    protected $fillable = [
        'name',
        'date',
        'time_id',
        'group_id',
        'description',
        'Remark',
        'status', // Default value is set in the migration or database
        'venue',
        'image',
        'result', // Add this
        'deleted_at', // This is not typically included in fillable, as it's handled by soft deletes
    ];

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id');
    }

    public function time()
    {
        return $this->belongsTo(Time::class, 'time_id');
    }

        public function coach()
    {
        return $this->belongsTo(Coach::class, 'coach_id');
    }

    public function players()
    {
        return $this->belongsToMany(Player::class, 'player_schedule_match', 'match_id', 'player_id');
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'match_id');
    }
    
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingGroup extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'duration_weeks',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'duration_weeks' => 'integer',
        ];
    }

    public function coaches()
    {
        return $this->hasMany(GroupCoach::class, 'group_id');
    }

    public function memberships()
    {
        return $this->hasMany(GroupMembership::class, 'group_id');
    }

    public function athletes()
    {
        return $this->belongsToMany(Athlete::class, 'group_memberships', 'group_id', 'athlete_id')
            ->withPivot(['valid_from', 'valid_to'])
            ->withTimestamps();
    }

    public function scheduleRules()
    {
        return $this->hasMany(ScheduleRule::class, 'group_id');
    }
}

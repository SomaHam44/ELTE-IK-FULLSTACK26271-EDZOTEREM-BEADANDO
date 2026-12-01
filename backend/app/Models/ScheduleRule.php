<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleRule extends Model
{
    protected $fillable = [
        'group_id',
        'weekday',
        'start_time',
        'duration_minutes',
        'valid_from',
        'valid_to',
    ];

    protected function casts(): array
    {
        return [
            'weekday' => 'integer',
            'duration_minutes' => 'integer',
            'valid_from' => 'date',
            'valid_to' => 'date',
        ];
    }

    public function group()
    {
        return $this->belongsTo(TrainingGroup::class, 'group_id');
    }

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class, 'schedule_rule_id');
    }
}

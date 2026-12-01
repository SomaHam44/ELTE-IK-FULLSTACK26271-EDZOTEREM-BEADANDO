<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $table = 'training_sessions';

    protected $fillable = [
        'schedule_rule_id',
        'created_by',
        'session_date',
        'starts_at',
        'ends_at',
        'status',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function scheduleRule()
    {
        return $this->belongsTo(ScheduleRule::class, 'schedule_rule_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function coaches()
    {
        return $this->hasMany(SessionCoach::class, 'session_id');
    }

    public function sessionExercises()
    {
        return $this->hasMany(SessionExercise::class, 'session_id')->orderBy('position');
    }

    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'session_exercises', 'session_id', 'exercise_id')
            ->withPivot(['id', 'position', 'sets', 'reps', 'duration_seconds', 'coach_note'])
            ->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }
}

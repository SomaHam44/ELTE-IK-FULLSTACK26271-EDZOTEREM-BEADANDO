<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function sessionExercises()
    {
        return $this->hasMany(SessionExercise::class);
    }

    public function sessions()
    {
        return $this->belongsToMany(TrainingSession::class, 'session_exercises', 'exercise_id', 'session_id')
            ->withPivot(['id', 'position', 'sets', 'reps', 'duration_seconds', 'coach_note'])
            ->withTimestamps();
    }
}

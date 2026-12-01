<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionExercise extends Model
{
    protected $fillable = [
        'session_id',
        'exercise_id',
        'position',
        'sets',
        'reps',
        'duration_seconds',
        'coach_note',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'sets' => 'integer',
            'reps' => 'integer',
            'duration_seconds' => 'integer',
        ];
    }

    public function session()
    {
        return $this->belongsTo(TrainingSession::class, 'session_id');
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}

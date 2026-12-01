<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionCoach extends Model
{
    protected $fillable = [
        'session_id',
        'coach_id',
        'role',
        'replaces_coach_id',
    ];

    public function session()
    {
        return $this->belongsTo(TrainingSession::class, 'session_id');
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function replacesCoach()
    {
        return $this->belongsTo(User::class, 'replaces_coach_id');
    }
}

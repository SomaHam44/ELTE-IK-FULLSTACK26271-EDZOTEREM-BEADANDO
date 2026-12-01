<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupMembership extends Model
{
    protected $fillable = [
        'group_id',
        'athlete_id',
        'valid_from',
        'valid_to',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_to' => 'date',
        ];
    }

    public function group()
    {
        return $this->belongsTo(TrainingGroup::class, 'group_id');
    }

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }
}

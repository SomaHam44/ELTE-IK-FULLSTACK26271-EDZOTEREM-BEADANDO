<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupCoach extends Model
{
    protected $fillable = [
        'group_id',
        'coach_id',
        'role',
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

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
}

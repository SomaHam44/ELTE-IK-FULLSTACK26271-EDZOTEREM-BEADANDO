<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['session_date','starts_at','ends_at','status','cancellation_reason'])]
class Training extends Model
{
    protected $fillable = [
        'session_date',
        'starts_at',
        'ends_at',
        'status',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => 'string',
            'cancellation_reason' => 'string',
        ];
    }
}

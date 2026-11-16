<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable([ 'birth_date','is_active'])]
class Athlete extends Model
{
    protected $fillable = [
        'birth_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }
}

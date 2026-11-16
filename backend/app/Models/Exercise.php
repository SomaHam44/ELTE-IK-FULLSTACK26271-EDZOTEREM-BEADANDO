<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable([ 'name','description','is_active'])]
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
            'name' => 'string',
            'description' => 'string',
            'is_active' => 'boolean',
        ];
    }
}

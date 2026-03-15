<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'player_name',
        'progression',
        'hidden_number',
        'hidden_position',
        'step',
        'player_answer',
        'is_correct',
    ];

    protected $casts = [
        'progression' => 'array',
        'is_correct'  => 'boolean',
    ];
}

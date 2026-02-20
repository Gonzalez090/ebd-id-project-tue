<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'jersey_number',
        'position',
        'nationality',
        'date_of_birth',
        'height_cm',
        'weight_kg',
        'team_name',
        'league',
        'goals',
        'assists',
        'yellow_cards',
        'red_cards',
    ];
}

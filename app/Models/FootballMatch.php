<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FootballMatch extends Model
{
    use HasFactory;

    // Facultatif si ta table s'appelle "football_matches"
    protected $table = 'football_matches';

    protected $fillable = [
        'team_a',
        'team_b',
        'match_date',
        'location',
    ];
}

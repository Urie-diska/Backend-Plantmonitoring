<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class generalTrack extends Model
{
    protected $fillable = [
        'temperature',
        'humidity',
        'water_level'   
    ];
}

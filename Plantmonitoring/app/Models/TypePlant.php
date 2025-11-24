<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypePlant extends Model
{
    protected $fillable = [
        'name',
        'water_intensity',
        'duration'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TypePlant;

class StatusPlant extends Model
{
    protected $fillable = [
        'soil_moisture',
        'light_intensity',
        'is_online',
        'last_update',
        'water_intensity',
        'pump_on', 
        'duration',
        'plant_type_id'
    ];

    public function typePlant()
    {
        return $this->belongsTo(TypePlant::class, 'plant_type_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TypePlant;

class ScheduleWatering extends Model
{
    protected $fillable = [
        'time',
        'days' => 'array',
        'is_everyday',
        'plant_type_id'
    ];

    public function typePlant()
    {
        return $this->belongsTo(TypePlant::class, 'plant_type_id');
    }
}

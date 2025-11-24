<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StatusPlant;

class StatusPlantController extends Controller
{
    public function byPlantType($id)
    {
    $plantStatuses = StatusPlant::with('typePlant')
        ->where('plant_type_id', $id)
        ->latest()
        ->get();

    if (!$plantStatuses) {
        return response()->json(['No statuses found for this plant type'], 404);
    }
    return response()->json($plantStatuses);
    }

    // Store new plant status
    public function store(Request $request)
    {
        $validated = $request->validate([
            'soil_moisture' => 'required|numeric',
            'light_intensity' => 'required|numeric',
            'is_online' => 'required|boolean',
            'last_update' => 'required|date',
            'water_intensity' => 'required|numeric',
            'pump_on' => 'required|boolean',
            'duration' => 'required|integer',
            'plant_type_id' => 'required|exists:type_plants,id',
        ]);

        StatusPlant::create($validated);

        return response()->json(['Stored successfully'], 201);
    }
}

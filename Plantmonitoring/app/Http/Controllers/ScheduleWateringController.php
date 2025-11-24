<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleWatering;

class ScheduleWateringController extends Controller
{
    public function byPlantType($id)
    {
        $plantStatuses = ScheduleWatering::with('typePlant')
            ->where('plant_type_id', $id)
            ->get();

        return response()->json($plantStatuses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'days' => 'required|array',
            'is_everyday' => 'required|boolean',
            'plant_type_id' => 'required|exists:type_plants,id'
        ]);

        $schedule = ScheduleWatering::create($validated);

        return response()->json(['Store Successfully'], 201);
    }

    public function destroy($id)
    {
        $schedule = ScheduleWatering::findOrFail($id);
        $schedule->delete();

        return response()->json(['Plant successfully deleted'], 204);
    }
    
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypePlant;

class TypePlantController extends Controller
{
    public function index()
    {
        return response()->json(TypePlant::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'water_intensity' => 'required|numeric',
            'duration' => 'required|integer',
        ]);

        $typePlant = TypePlant::create($validated);

        if (!$typePlant) {
            return response()->json(['Error storing plant type'], 500);
        }
        return response()->json(['Store Successfully'], 201);
    }

    public function destroy($id)
    {
        $typePlant = TypePlant::findOrFail($id);
        $typePlant->delete();

        return response()->json(['Plant successfully deleted'], 204);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\generalTrack;
use Illuminate\Http\Request;

class GeneralTrackController extends Controller
{
    public function index()
    {
        $latest = generalTrack::latest()->first();
        return response()->json($latest);
    }

    // Store new record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'water_level' => 'required|numeric',
        ]);

        $track = generalTrack::create($validated);

        return response()->json(['Data stored successfully'], 201);
    }
}

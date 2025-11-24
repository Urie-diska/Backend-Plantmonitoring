<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\GeneralTrackController;
use App\Http\Controllers\TypePlantController;
use App\Http\Controllers\ScheduleWateringController;
use App\Http\Controllers\StatusPlantController;


// TEST ROUTE
Route::get('/user', function () {
    return response()->json(['message' => 'API is working']);
}); 

Route::prefix('auth')->group(function () {
    Route::post('/login', [authcontroller::class, 'login']);
    Route::post('/register', [authcontroller::class, 'register']);
});


Route::post('/logout', [authcontroller::class, 'logout']);

Route::prefix('general-tracks')->group(function () {
    Route::get('/general', [GeneralTrackController::class, 'index']);
    Route::post('/general', [GeneralTrackController::class, 'store']);
});

Route::prefix('type-plants')->group(function () {
    Route::get('/plant', [TypePlantController::class, 'index']);
    Route::post('/plant', [TypePlantController::class, 'store']);
});

Route::prefix('schedules')->group(function () {
    Route::get('/schedule/{id}', [ScheduleWateringController::class, 'byPlantType']);
    Route::post('/schedule', [ScheduleWateringController::class, 'store']);
});

Route::prefix('status-plants')->group(function () {
    Route::get('/status-plant/{id}', [StatusPlantController::class, 'byPlantType']);
    Route::post('/status-plant', [StatusPlantController::class, 'store']);
});



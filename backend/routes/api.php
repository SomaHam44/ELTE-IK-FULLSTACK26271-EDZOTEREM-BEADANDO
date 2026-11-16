<?php

use App\Http\Controllers\TrainApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_active' => $user->is_active,
    ]);
});

Route::get('/sessions', [TrainApiController::class]);
Route::get('/exercises', [ExerciseApiController::class]);
Route::get('/athletes', [AthleteController::class]);
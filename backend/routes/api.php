<?php

use App\Http\Controllers\AthleteController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\TrainApiController;
use App\Http\Controllers\TrainingGroupController;
use App\Http\Controllers\TrainingSessionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();

    Route::get('/coaches', fn() => \App\Models\User::where('role', 'coach')->where('is_active', true)->select('id', 'name')->get());
    Route::post('/training-sessions/{trainingSession}/feedback', [EvaluationController::class, 'storeBySessionAndAthlete']);

    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_active' => $user->is_active,
    ]);
});
Route::get('/athletes', [AthleteController::class, 'index']);
Route::post('/athletes', [AthleteController::class, 'store']);
Route::get('/my-performance', [AthleteController::class, 'myPerformance']);

Route::get('/training-groups', [TrainingGroupController::class, 'index']);
Route::post('/training-groups', [TrainingGroupController::class, 'store']);
Route::get('/training-groups/{trainingGroup}', [TrainingGroupController::class, 'show']);
Route::post('/training-groups/{trainingGroup}/members', [TrainingGroupController::class, 'addMember']);
Route::delete('/training-groups/{trainingGroup}/members/{athleteId}', [TrainingGroupController::class, 'removeMember']);

Route::get('/exercises', [ExerciseController::class, 'index']);
Route::post('/exercises', [ExerciseController::class, 'store']);
Route::put('/exercises/{exercise}', [ExerciseController::class, 'update']);

Route::get('/training-sessions', [TrainingSessionController::class, 'index']);
Route::post('/training-sessions', [TrainingSessionController::class, 'store']);
Route::get('/training-sessions/{trainingSession}', [TrainingSessionController::class, 'show']);
Route::put('/training-sessions/{trainingSession}', [TrainingSessionController::class, 'update']);
Route::put('/training-sessions/{trainingSession}/participants', [TrainingSessionController::class, 'syncParticipants']);
Route::put('/training-sessions/{trainingSession}/exercises', [TrainingSessionController::class, 'syncExercises']);

Route::get('/training-sessions/{trainingSession}/attendance', [AttendanceController::class, 'index']);
Route::put('/training-sessions/{trainingSession}/attendance', [AttendanceController::class, 'bulkUpdate']);

Route::post('/attendances/{attendance}/evaluation', [EvaluationController::class, 'storeOrUpdate']);

<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function storeOrUpdate(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:10',
            'comment' => 'nullable|string',
        ]);

        $evaluation = Evaluation::updateOrCreate(
            ['attendance_id' => $attendance->id],
            [
                'coach_id' => $request->user()->id,
                'rating'   => $validated['rating'],
                'comment'  => $validated['comment'] ?? null,
            ]
        );

        return response()->json($evaluation->load(['attendance.athlete.user:id,name', 'coach:id,name']));
    }

    public function storeBySessionAndAthlete(Request $request, \App\Models\TrainingSession $trainingSession)
    {
        $validated = $request->validate([
            'athlete_id' => 'required|exists:athletes,id',
            'rating'     => 'nullable|integer|min:1|max:10',
            'comment'    => 'nullable|string',
        ]);

        $attendance = Attendance::firstOrCreate(
            [
                'session_id' => $trainingSession->id,
                'athlete_id' => $validated['athlete_id'],
            ],
            [
                'status'    => 'present',
                'marked_by' => $request->user()->id,
                'marked_at' => now(),
            ]
        );

        $evaluation = Evaluation::updateOrCreate(
            ['attendance_id' => $attendance->id],
            [
                'coach_id' => $request->user()->id,
                'rating'   => $validated['rating'] ?? 5,
                'comment'  => $validated['comment'] ?? null,
            ]
        );

        return response()->json($evaluation);
    }
}

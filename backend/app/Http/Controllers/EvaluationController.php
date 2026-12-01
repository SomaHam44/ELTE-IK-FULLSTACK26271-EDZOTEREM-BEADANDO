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
}

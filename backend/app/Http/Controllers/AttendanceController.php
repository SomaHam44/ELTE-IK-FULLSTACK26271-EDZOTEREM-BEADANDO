<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(TrainingSession $trainingSession)
    {
        return response()->json(
            $trainingSession->attendances()
                ->with(['athlete.user:id,name,email', 'evaluation'])
                ->get()
        );
    }

    public function bulkUpdate(Request $request, TrainingSession $trainingSession)
    {
        $validated = $request->validate([
            'attendances'              => 'required|array',
            'attendances.*.athlete_id' => 'required|exists:athletes,id',
            'attendances.*.status'     => 'required|in:registered,present,absent,excused',
        ]);

        $markerId = $request->user()?->id;

        DB::transaction(function () use ($trainingSession, $validated, $markerId) {
            foreach ($validated['attendances'] as $row) {
                Attendance::updateOrCreate(
                    [
                        'session_id' => $trainingSession->id,
                        'athlete_id' => $row['athlete_id'],
                    ],
                    [
                        'status'    => $row['status'],
                        'marked_by' => $markerId,
                        'marked_at' => now(),
                    ]
                );
            }
        });

        return response()->json(
            $trainingSession->attendances()->with(['athlete.user:id,name', 'evaluation'])->get()
        );
    }
}

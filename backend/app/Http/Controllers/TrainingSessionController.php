<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\GroupMembership;
use App\Models\ScheduleRule;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingSessionController extends Controller
{
    public function index()
    {
        return response()->json(
            TrainingSession::with([
                'scheduleRule.group:id,name',
                'coaches.coach:id,name',
                'sessionExercises.exercise',
                'attendances.athlete.user:id,name',
                'attendances.evaluation',
            ])->orderByDesc('session_date')->get()
        );
    }

    public function show(TrainingSession $trainingSession)
    {
        return response()->json(
            $trainingSession->load([
                'scheduleRule.group:id,name',
                'coaches.coach:id,name',
                'sessionExercises.exercise',
                'attendances.athlete.user:id,name,email',
                'attendances.evaluation.coach:id,name',
            ])
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id'         => 'nullable|exists:training_groups,id',
            'schedule_rule_id' => 'nullable|exists:schedule_rules,id',
            'session_date'     => 'required|date',
            'starts_at'        => 'required|date',
            'ends_at'          => 'required|date|after:starts_at',
            'status'           => 'nullable|string',
            'coach_id'         => 'nullable|exists:users,id',
            'athlete_ids'      => 'nullable|array',
            'athlete_ids.*'    => 'exists:athletes,id',
        ]);

        $session = DB::transaction(function () use ($validated, $request) {
            $scheduleRuleId = $validated['schedule_rule_id'] ?? null;

            if (!$scheduleRuleId && !empty($validated['group_id'])) {
                $rule = ScheduleRule::firstOrCreate(
                    [
                        'group_id'   => $validated['group_id'],
                        'weekday'    => date('N', strtotime($validated['session_date'])),
                        'start_time' => date('H:i:s', strtotime($validated['starts_at'])),
                    ],
                    [
                        'duration_minutes' => (int) round((strtotime($validated['ends_at']) - strtotime($validated['starts_at'])) / 60),
                        'valid_from'       => $validated['session_date'],
                    ]
                );
                $scheduleRuleId = $rule->id;
            }

            $session = TrainingSession::create([
                'schedule_rule_id' => $scheduleRuleId,
                'created_by'       => $request->user()?->id,
                'session_date'     => $validated['session_date'],
                'starts_at'        => $validated['starts_at'],
                'ends_at'          => $validated['ends_at'],
                'status'           => $validated['status'] ?? 'scheduled',
            ]);

            if (!empty($validated['coach_id'])) {
                $session->coaches()->create([
                    'coach_id' => $validated['coach_id'],
                    'role'     => 'head_coach',
                ]);
            }

            $athleteIds = $validated['athlete_ids'] ?? [];
            if (empty($athleteIds) && !empty($validated['group_id'])) {
                $athleteIds = GroupMembership::where('group_id', $validated['group_id'])
                    ->pluck('athlete_id')
                    ->toArray();
            }

            foreach ($athleteIds as $athleteId) {
                Attendance::create([
                    'session_id' => $session->id,
                    'athlete_id' => $athleteId,
                    'status'     => 'registered',
                ]);
            }

            return $session;
        });

        return response()->json(
            $session->load(['scheduleRule.group:id,name', 'coaches.coach:id,name', 'attendances.athlete.user:id,name']),
            201
        );
    }

    public function update(Request $request, TrainingSession $trainingSession)
    {
        $validated = $request->validate([
            'session_date'        => 'sometimes|date',
            'starts_at'           => 'sometimes|date',
            'ends_at'             => 'sometimes|date|after:starts_at',
            'status'              => 'sometimes|string',
            'cancellation_reason' => 'nullable|string',
        ]);

        $trainingSession->update($validated);

        return response()->json($trainingSession);
    }

    public function syncParticipants(Request $request, TrainingSession $trainingSession)
    {
        $validated = $request->validate([
            'athlete_ids'   => 'required|array',
            'athlete_ids.*' => 'exists:athletes,id',
        ]);

        DB::transaction(function () use ($trainingSession, $validated) {
            Attendance::where('session_id', $trainingSession->id)
                ->whereNotIn('athlete_id', $validated['athlete_ids'])
                ->delete();


            foreach ($validated['athlete_ids'] as $athleteId) {
                Attendance::firstOrCreate(
                    [
                        'session_id' => $trainingSession->id,
                        'athlete_id' => $athleteId,
                    ],
                    [
                        'status' => 'registered',
                    ]
                );
            }
        });

        return response()->json(
            $trainingSession->load('attendances.athlete.user:id,name,email')
        );
    }

    public function syncExercises(Request $request, TrainingSession $trainingSession)
    {
        $validated = $request->validate([
            'exercises'                    => 'required|array',
            'exercises.*.exercise_id'      => 'required|exists:exercises,id',
            'exercises.*.position'         => 'nullable|integer|min:1',
            'exercises.*.sets'             => 'nullable|integer|min:1',
            'exercises.*.reps'             => 'nullable|integer|min:1',
            'exercises.*.duration_seconds' => 'nullable|integer|min:1',
            'exercises.*.coach_note'       => 'nullable|string',
        ]);

        DB::transaction(function () use ($trainingSession, $validated) {
            $trainingSession->sessionExercises()->delete();

            foreach ($validated['exercises'] as $index => $item) {
                $trainingSession->sessionExercises()->create([
                    'exercise_id'      => $item['exercise_id'],
                    'position'         => $item['position'] ?? ($index + 1),
                    'sets'             => $item['sets'] ?? null,
                    'reps'             => $item['reps'] ?? null,
                    'duration_seconds' => $item['duration_seconds'] ?? null,
                    'coach_note'       => $item['coach_note'] ?? null,
                ]);
            }
        });

        return response()->json(
            $trainingSession->load('sessionExercises.exercise')
        );
    }
}

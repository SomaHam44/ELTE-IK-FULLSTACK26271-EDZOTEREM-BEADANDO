<?php

namespace App\Http\Controllers;

use App\Models\GroupMembership;
use App\Models\TrainingGroup;
use Illuminate\Http\Request;

class TrainingGroupController extends Controller
{
    public function index()
    {
        return response()->json(
            TrainingGroup::with([
                'coaches.coach:id,name,email',
                'athletes.user:id,name,email',
                'scheduleRules',
            ])->get()
        );
    }

    public function show(TrainingGroup $trainingGroup)
    {
        return response()->json(
            $trainingGroup->load([
                'coaches.coach:id,name,email',
                'athletes.user:id,name,email',
                'scheduleRules.sessions.attendances.athlete.user:id,name',
            ])
        );
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
        'name'                          => 'required|string|max:255',
        'start_date'                    => 'required|date',
        'duration_weeks'                => 'required|integer|min:1|max:52',
        'lead_coach_id'                 => 'nullable|exists:users,id',
        'coach_ids'                     => 'nullable|array',
        'coach_ids.*'                   => 'exists:users,id',
        'athlete_ids'                   => 'nullable|array',
        'athlete_ids.*'                 => 'exists:athletes,id',
        'weekly_schedule'               => 'nullable|array',
        'weekly_schedule.*.weekday'     => 'required|integer|min:1|max:7',
        'weekly_schedule.*.start_time'  => 'required|string',
        'weekly_schedule.*.duration_minutes' => 'required|integer|min:15',
    ]);

    $group = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $request) {
        $group = TrainingGroup::create([
            'name'           => $validated['name'],
            'start_date'     => $validated['start_date'],
            'duration_weeks' => $validated['duration_weeks'],
            'status'         => 'active',
        ]);

        $coachIds = collect($validated['coach_ids'] ?? [])
            ->when(!empty($validated['lead_coach_id']), fn ($c) => $c->prepend($validated['lead_coach_id']))
            ->unique();

        foreach ($coachIds as $coachId) {
            $group->coaches()->create([
                'coach_id'   => $coachId,
                'role'       => ($coachId == ($validated['lead_coach_id'] ?? null)) ? 'head_coach' : 'assistant_coach',
                'valid_from' => $validated['start_date'],
            ]);
        }

        $athleteIds = $validated['athlete_ids'] ?? [];
        foreach ($athleteIds as $athleteId) {
            GroupMembership::create([
                'group_id'   => $group->id,
                'athlete_id' => $athleteId,
                'valid_from' => $validated['start_date'],
            ]);
        }

        $startDate = \Carbon\Carbon::parse($validated['start_date']);
        $totalDays = $validated['duration_weeks'] * 7;

        foreach ($validated['weekly_schedule'] ?? [] as $ruleInput) {
            $rule = $group->scheduleRules()->create([
                'weekday'          => $ruleInput['weekday'],
                'start_time'       => $ruleInput['start_time'],
                'duration_minutes' => $ruleInput['duration_minutes'],
                'valid_from'       => $validated['start_date'],
            ]);

            for ($dayOffset = 0; $dayOffset < $totalDays; $dayOffset++) {
                $currentDate = $startDate->copy()->addDays($dayOffset);
                if ($currentDate->dayOfWeekIso === (int) $ruleInput['weekday']) {
                    $startsAt = \Carbon\Carbon::parse($currentDate->toDateString() . ' ' . $ruleInput['start_time'], 'Europe/Budapest');
                    $endsAt = $startsAt->copy()->addMinutes((int) $ruleInput['duration_minutes']);

                    $session = \App\Models\TrainingSession::create([
                        'schedule_rule_id' => $rule->id,
                        'created_by'       => $request->user()?->id,
                        'session_date'     => $currentDate->toDateString(),
                        'starts_at'        => $startsAt->utc(),
                        'ends_at'          => $endsAt->utc(),
                        'status'           => 'scheduled',
                    ]);

                    foreach ($coachIds as $coachId) {
                        $session->coaches()->create([
                            'coach_id' => $coachId,
                            'role'     => ($coachId == ($validated['lead_coach_id'] ?? null)) ? 'head_coach' : 'assistant_coach',
                        ]);
                    }

                    foreach ($athleteIds as $athleteId) {
                        \App\Models\Attendance::create([
                            'session_id' => $session->id,
                            'athlete_id' => $athleteId,
                            'status'     => 'registered',
                        ]);
                    }
                }
            }
        }

        return $group;
    });

    return response()->json($group->load(['coaches.coach:id,name', 'athletes.user:id,name', 'scheduleRules']), 201);
    }

    
    public function addMember(Request $request, TrainingGroup $trainingGroup)
    {
        $validated = $request->validate([
            'athlete_id' => 'required|exists:athletes,id',
            'valid_from' => 'nullable|date',
            'valid_to'   => 'nullable|date|after_or_equal:valid_from',
        ]);

        $membership = GroupMembership::updateOrCreate(
            [
                'group_id'   => $trainingGroup->id,
                'athlete_id' => $validated['athlete_id'],
            ],
            [
                'valid_from' => $validated['valid_from'] ?? now()->toDateString(),
                'valid_to'   => $validated['valid_to'] ?? null,
            ]
        );

        return response()->json($membership->load('athlete.user:id,name,email'), 201);
    }

    public function removeMember(TrainingGroup $trainingGroup, int $athleteId)
    {
        GroupMembership::where('group_id', $trainingGroup->id)
            ->where('athlete_id', $athleteId)
            ->delete();

        return response()->json(['message' => 'Sportoló eltávolítva a csoportból.']);
    }
}

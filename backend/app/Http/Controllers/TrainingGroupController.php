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
            'name'           => 'required|string|max:255',
            'start_date'     => 'nullable|date',
            'duration_weeks' => 'nullable|integer|min:1',
            'status'         => 'nullable|string',
            'coach_id'       => 'nullable|exists:users,id',
        ]);

        $group = TrainingGroup::create([
            'name'           => $validated['name'],
            'start_date'     => $validated['start_date'] ?? now()->toDateString(),
            'duration_weeks' => $validated['duration_weeks'] ?? null,
            'status'         => $validated['status'] ?? 'active',
        ]);

        if (!empty($validated['coach_id'])) {
            $group->coaches()->create([
                'coach_id'   => $validated['coach_id'],
                'role'       => 'head_coach',
                'valid_from' => $group->start_date,
            ]);
        }

        return response()->json($group->load(['coaches.coach:id,name', 'athletes.user:id,name']), 201);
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

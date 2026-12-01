<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AthleteController extends Controller
{
    public function index()
    {
        return response()->json(
            Athlete::with(['user:id,name,email,role,is_active', 'trainingGroups:id,name'])->get()
        );
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'birth_date' => 'nullable|date',
            'is_active'  => 'boolean',
        ]);

        $athlete = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'password'  => Hash::make($validated['password']),
                'role'      => 'athlete',
                'is_active' => $validated['is_active'] ?? true,
            ]);

            return Athlete::create([
                'user_id'    => $user->id,
                'birth_date' => $validated['birth_date'] ?? null,
                'is_active'  => $validated['is_active'] ?? true,
            ]);
        });

        return response()->json($athlete->load('user:id,name,email,role,is_active'), 201);
    }

    
    public function myPerformance(Request $request)
    {
        $athlete = $request->user()->athlete;

        if (!$athlete) {
            return response()->json(['message' => 'A felhasználóhoz nem tartozik sportolói profil.'], 404);
        }

        $athlete->load([
            'trainingGroups',
            'attendances' => function ($q) {
                $q->with([
                    'session.scheduleRule.group',
                    'session.sessionExercises.exercise',
                    'evaluation.coach:id,name',
                ])->orderByDesc('id');
            },
        ]);

        return response()->json($athlete);
    }
}

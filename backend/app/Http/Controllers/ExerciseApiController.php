<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExerciseApiController extends Controller
{
    public function index()
    {
        return Exercise::all();
    }

    public function show(string $training)
    {
        $training = ::findOrFail($training);
        return response()->json($training, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validated();

        $training = Exercise::create($validated);
        return new Exercise();
    }

     public function update(Request $request)
    {

    }

    public function destroy(string $id)
    {

    }
}

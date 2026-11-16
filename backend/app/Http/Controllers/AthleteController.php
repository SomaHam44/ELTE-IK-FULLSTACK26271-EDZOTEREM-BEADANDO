<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AthleteController extends Controller
{
    public function index()
    {
        return Athlete::all();
    }

    public function show(string $training)
    {
        $training = ::findOrFail($training);
        return response()->json($training, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validated();

        $training = Athlete::create($validated);
        return new Athlete();
    }

     public function update(Request $request)
    {

    }

    public function destroy(string $id)
    {

    }
}

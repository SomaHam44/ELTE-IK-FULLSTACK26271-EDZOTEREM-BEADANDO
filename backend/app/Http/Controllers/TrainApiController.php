<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;

class TrainApiController extends Controller
{
    //

    public function index()
    {
        return Training::all();
    }

    public function show(string $training)
    {
        $training = ::findOrFail($training);
        return response()->json($training, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validated();

        $training = Training::create($validated);
        return new Training();
    }

     public function update(Request $request)
    {

    }

    public function destroy(string $id)
    {

    }

    
}

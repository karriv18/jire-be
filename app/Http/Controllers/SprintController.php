<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    //
    public function index()
    {
        $sprints = Sprint::all();
        
        return response()->json($sprints, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'is_active' => 'boolean',
            'start_date' => 'required|date',
            'expiration_date' => 'required|date',
            'project_id' => 'required|int',
        ]);

        $sprint = Sprint::create($validated);
        return response()->json($sprint, 201);
    }
}

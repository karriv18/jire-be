<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    //
    public function index()
    {
        $sprints = Sprint::where('is_active', true)->get();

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

    public function getSprintById(Request $request, $id)
    {
        $sprint = Sprint::where('id', '=', $id)->get();

        return response()->json($sprint, 201);
    }

    public function statusChange(Request $request, $id)
    {
        $sprint = Sprint::find($id);

        $sprint->is_active = $request->is_active;

        $sprint->save();

        return response()->json(['sprint' => $sprint], 200);
    }

    public function updateSprint(Request $request, $id)
    {
        $sprint = Sprint::findOrFail($id);

        $validated = $request->validate([
            'name' => 'nullable', 
            'status' => 'nullable', 
            'title' => 'nullable', 
            'description' => 'nullable',
            'start_date' => 'required|date', 
            'expiration_date' => 'nullable'
        ]);

        $sprint->fill($validated);

        $sprint->save();

        return response()->json(['sprint' => $sprint], 200);
    }

    public function deactivateSprint(Request $request)
    {
        $sprint = Sprint::where('id', '=', $request->id)->first();

        $validated = $request->validate([
            'is_active' => 'boolean|required',
        ]);

        $sprint->is_active = $validated['is_active'];
        $sprint->save();

        return response()->json(['is_active' => $sprint], 200);
    }
}

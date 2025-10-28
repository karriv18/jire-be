<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function index()
    {
        $projects = Project::where('is_active', true)->get();

        return response()->json($projects, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'required|string',
            'status' => 'required|string|max:225',
            'title' => 'required|string|max:225',
            'is_active' => 'boolean',
            'start_date' => 'required|date',
            'expiration_date' => 'required|date'
        ]);

        $project = Project::create($validated);

        return response()->json($project, 201);
    }

    public function getProjectById(Request $request, $id)
    {
        $project = Project::where('id', '=', $id)->get();

        return response()->json($project, 201);
    }

    public function statusChange(Request $request, $id)
    {
        $project = Project::find($id);

        $project->is_active = $request->is_active;

        $project->save();

        return response()->json(['project' => $project], 200);
    }

    public function updateProject(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $project->fill($request->all());

        $project->save();

        return response()->json(['project' => $project], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\Project\ProjectService;
use Illuminate\Http\Request;
use App\Http\Requests\ProjectRequest;

class ProjectController extends Controller
{
    //
    public function __construct(
        private readonly ProjectService $project_service
    ) {
    }
    public function index()
    {
        $projects = $this->project_service->getAll(); //Project::where('is_active', true)->get();

        return response()->json($projects, 200);
    }

    public function store(ProjectRequest $request)
    {
        $validated = $request->validated();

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

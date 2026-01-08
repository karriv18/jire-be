<?php

namespace App\Http\Controllers;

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
        $projects = $this->project_service->getAll();

        return response()->json($projects, 200);
    }

    public function store(ProjectRequest $request)
    {
        $validated = $request->validated();

        $project = $this->project_service->create($validated);

        return response()->json(['project' => $project], 201);
    }

    public function getById(ProjectRequest $request, $id)
    {
        $project = $this->project_service->getById($id);

        return response()->json(['project' => $project], 201);
    }

    public function statusChange(ProjectRequest $request, $id)
    {
        $validated = $request->validated();

        $project = $this->project_service->getById($id);

        return response()->json(['project' => $project], 200);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validated();

        $project = $this->project_service->update($id, $validated);

        return response()->json(['project' => $project], 200);
    }
}

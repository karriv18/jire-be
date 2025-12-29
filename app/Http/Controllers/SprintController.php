<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use App\Services\Sprint\SprintService;
use Exception;
use Illuminate\Http\Request;
use App\Http\Requests\SprintRequest;
use App\Traits\HttpApiResponse;

class SprintController extends Controller
{
    //
    use HttpApiResponse;


    public function __construct(
        private readonly SprintService $sprint_service
    ) {
    }

    public function index()
    {
        try {
            $sprints = $this->sprint_service->getAll(); //Sprint::where('is_active', true)->get();

            return response()->json($sprints, 200);
        } catch (Exception $exception) {
            return $exception->getMessage();
        }

    }

    public function store(SprintRequest $request)
    {

        try {
            $sprint_data = $request->validated();

            $sprint = $this->sprint_service->create($sprint_data);

            return response()->json($sprint, 201);
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
    }

    public function getSprintById(SprintRequest $request, $id)
    {
        try {
            $sprint = $this->sprint_service->getById($id);

            return response()->json($sprint, 200);
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
    }

    public function updateSprint(SprintRequest $request, $id)
    {
        try {
            $validated = $request->validated();

            $sprint = $this->sprint_service->update($request, $id);

            $sprint->fill($validated);

            $sprint->save();

            return response()->json(['sprint' => $sprint], 201);
        } catch (Exception $exception) {
            return $exception->getMessage(); 
        }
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

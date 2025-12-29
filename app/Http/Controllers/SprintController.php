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
        $sprint_data = $request->validated();

        try {
            $sprint = $this->sprint_service->create($sprint_data);

            return response()->json($sprint, 201);
        } catch (Exception $exception) {
            return $exception->getMessage();
        }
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

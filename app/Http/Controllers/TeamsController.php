<?php

namespace App\Http\Controllers;

use App\Services\Team\TeamService;
use App\Models\Teams;
use App\Http\Requests\TeamRequest;
use Exception;

class TeamsController extends Controller
{
    //
    public function __construct(
        private readonly TeamService $team_service
    ) {
    }

    public function index()
    {
        try {
            $teams = $this->team_service->getAll();

            return response()->json($teams, 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);

        }
    }

    public function store(TeamRequest $request)
    {
        try {
            $team_data = $request->validated();

            $team = $this->team_service->create($team_data);

            return response()->json(['team', $team], 201);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }

    public function getById(TeamRequest $request, $id)
    {
        try {
            $team = $this->team_service->getById($id);

            return response()->json(['team', $team], 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }

    public function getUserByTeam(TeamRequest $request, $id)
    {
        try {
            // $users = 
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }

    public function update(TeamRequest $request, $id)
    {
        try {
            $team = $this->team_service->update($id, $request);

            return response()->json(['team', $team], 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }
}

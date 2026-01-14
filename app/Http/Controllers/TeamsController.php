<?php

namespace App\Http\Controllers;

use App\Services\Team\TeamService;
use App\Http\Requests\TeamRequest;
use App\Services\User\UserService;
use Illuminate\Http\Request;
use Exception;

class TeamsController extends Controller
{
    //
    public function __construct(
        private readonly TeamService $team_service, 
        private readonly UserService $user_service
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

    public function getUserByTeam(Request $request, $id)
    {
        try {
            $users = $this->user_service->getByTeamId($id);

            return response()->json($users, 200);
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

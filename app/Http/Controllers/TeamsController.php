<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teams;
use App\Http\Requests\TeamRequest;

class TeamsController extends Controller
{
    //
    public function __construct(
    )
    {}

    public function index()
    {
        $teams = Teams::all();

        return response()->json($teams, 200);
    }

    public function store(TeamRequest $request)
    {
        $team_data = $request->validated([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        $team = Teams::create($team_data);

        return response()->json(['team' => $team], 201);
    }
}

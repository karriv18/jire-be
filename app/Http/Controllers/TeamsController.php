<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teams;

class TeamsController extends Controller
{
    //
    public function index()
    {
        $teams = Teams::all();

        return response()->json($teams, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        $team = Teams::create($validated);

        return response()->json(['team' => $team], 201);
    }
}

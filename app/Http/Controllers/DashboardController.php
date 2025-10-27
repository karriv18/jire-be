<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $users = User::count();
        $projects = Project::count();
        $tasks = Task::count();
        $sprints = Sprint::count();

        return response()->json([
            'users' => $users,
            'projects' => $projects,
            'tasks' => $tasks,
            'sprints' => $sprints
        ], 200);
    }
}

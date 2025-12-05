<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\HttpApiResponse;
use App\Services\User\UserService;

class DashboardController extends Controller
{
    //
    use HttpApiResponse;


    public function __construct(
        private readonly UserService $userService
    )
    { 
    }

    public function index()
    {
        $users = User::count();
        $projects = Project::count();
        $tasks = Task::count();
        $sprints = Sprint::count();

        $todo = Project::where('status', '=', 'todo')->count();
        $in_progress = Project::where('status', '=', 'in_progress')->count();
        $done = Project::where('status', '=', 'done')->count();
        
        return response()->json([
            'users' => $users,
            'projects' => [
                'totalProjects' => $projects,
                'todo' => $todo,
                'in_progress' => $in_progress, 
                'done' => $done,
            ],
            'tasks' => $tasks,
            'sprints' => $sprints
        ], 200);
    }
}

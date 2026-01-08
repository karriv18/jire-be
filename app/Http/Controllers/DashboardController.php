<?php

namespace App\Http\Controllers;

use App\Services\Sprint\SprintService;
use App\Services\Task\TaskService;
use App\Services\Project\ProjectService;
use App\Services\User\UserService;
use App\Traits\HttpApiResponse;

class DashboardController extends Controller
{
    //
    use HttpApiResponse;

    public function __construct(
        private readonly UserService $user_service,
        private readonly ProjectService $project_service,
        private readonly TaskService $task_service,
        private readonly SprintService $sprint_service,
    ) {
    }

    public function index()
    {
        $users = $this->user_service->count();
        $projects = $this->project_service->count();
        $tasks = $this->task_service->count();
        $sprints = $this->sprint_service->count(); 

        $todo = $this->project_service->getByStatus('todo'); 
        $in_progress = $this->project_service->getByStatus('in_progress'); 
        $done = $this->project_service->getByStatus('done'); 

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

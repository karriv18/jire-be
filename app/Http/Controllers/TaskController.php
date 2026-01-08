<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use App\Services\Task\TaskService;

class TaskController extends Controller
{
    //
    public function __construct(
        private readonly TaskService $task_service
    ){
    }

    public function index()
    {
        $tasks = $this->task_service->getAll();
        
        return response()->json($tasks, 200);
    }

    public function store(TaskRequest $request)
    {
        $validated = $request->validated();

        $task = $this->task_service->create($validated); 

        return response()->json($task, 201);
    }

    public function statusChange(Request $request)
    {
        $task = Task::find($request->id);

        $task->status = $request->status;

        $task->save();

        return response()->json(['task' => $task], 200);
    }

    public function getTaskAllByEmployeeId(Request $request, $id)
    {
        $tasks = $this->task_service->getByEmployeeId($id);

        return response()->json(['tasks' => $tasks], 200);
    }

    public function update(TaskRequest $request, $id)
    {
        $validated = $request->validated();

        $task = $this->task_service->update($id, $validated);

        /* $validated = $request->validate([
            'description' => 'string',
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'story_points' => 'required|integer',
            'employee_id' => 'required|integer',
            'user_type' => 'required|string',
            'title' => 'required|string|max:255',
            'comments' => 'nullable|string'
        ]); */

        return response()->json(['task' => $task], 200);
    }

    public function getById(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        return response()->json(['task' => $task], 200);
    }

    public function getTaskBySprintId(Request $request, $id)
    {
        $task = Task::where('sprint_id', '=', $id)
            ->where('employee_id', '=', $request->employee_id)
            ->get();

        return response()->json(['task' => $task], 200);
    }

    public function getTasksBySprintIdListing(Request $request, $id)
    {
        $tasks = Task::where('sprint_id', '=', $id)
            ->get();

        return response()->json( $tasks, 200);
    }
}

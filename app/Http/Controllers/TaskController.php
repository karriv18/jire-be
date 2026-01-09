<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use App\Services\Task\TaskService;
use Exception;

class TaskController extends Controller
{
    //
    public function __construct(
        private readonly TaskService $task_service
    ) {
    }

    public function index()
    {
        try {
            $tasks = $this->task_service->getAll();

            return response()->json($tasks, 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }

    }

    public function store(TaskRequest $request)
    {
        try {
            $validated = $request->validated();

            $task = $this->task_service->create($validated);

            return response()->json($task, 201);
        } catch (Exception $exception) {
            return response()->json(400);
        }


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
        try {
            $tasks = $this->task_service->getByEmployeeId($id);

            return response()->json(['tasks' => $tasks], 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }

    }

    public function update(TaskRequest $request, $id)
    {
        try {
            $validated = $request->validated();

            $task = $this->task_service->update($id, $validated);
            return response()->json(['task' => $task], 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 400);
        }
    }

    public function getById(Request $request, $id)
    {
        try {
            $task = $this->task_service->getById($id);
            
            return response()->json(['task' => $task], 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }

    public function getTaskBySprintId(Request $request, $id)
    {
        $task = Task::where('sprint_id', '=', $id)
            ->where('employee_id', '=', $request->employee_id)
            ->get();

        return response()->json(['task' => $task], 200);
    }

    public function getTasksBySprintIdListing(TaskRequest $request, $id)
    {
        try {
            $tasks = $this->task_service->getTasksBySprintIdListing($id);

            return response()->json($tasks, 200);
        } catch (Exception $exception) {
            return response()->json($exception->getMessage(), 404);
        }
    }
}

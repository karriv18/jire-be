<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
class TaskController extends Controller
{
    //
    public function index()
    {
        $tasks = Task::all();

        return response()->json($tasks, 200);
    }

    public function store(Request $request)
    {
        $task = Task::create($request->all());

        return response()->json($task, 201);
    }

    public function statusChange(Request $request, $id)
    {
        $task = Task::find($id);
        
        $task->status = $request->status;

        $task->save();
    }

    public function getTaskById(Request $request, $id)
    {

    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employee = Employee::all();

        return response()->json($employee, 201);
    }

    public function store(Request $request)
    {
        $employee = Employee::create($request->all());

        return response()->json($employee, 201);
    }

    public function login(Request $request)
    {
        $results = Employee::where('email', '=', $request['email'])
            ->where('password', '=', $request['password'])
            ->get();

        return response()->json($results, 200);
    }
}

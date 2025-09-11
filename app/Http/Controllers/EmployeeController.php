<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Exception;
use Illuminate\Http\Request;
use App\Models\User;
class EmployeeController extends Controller
{
    public function index()
    {
        $employee = Employee::all();
        return response()->json($employee, 201);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string',
                'position' => 'required|string',
                'password' => 'required'
            ],
        );

        $employee = Employee::create($validated);

        return response()->json($employee, 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email is required',
                'password.required' => 'Passowrd is required'
            ]
        );

        $results = Employee::where('email', '=', $request['email'])
            ->where('password', '=', $request['password'])
            ->get()->first();

        $token = $results->createToken('token')->plainTextToken;

        return response()->json([$results, 'token' => $token], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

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

        $validated['password'] = bcrypt($validated['password']);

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
                'password.required' => 'Password is required'
            ]
        );

        if (!$token = Auth::guard('api')->attempt($data)) {
            return response()->json(['error' => 'Invalid Credentials'], 401);
        }

        return $this->responseWithToken($token);
    }

    public function getUserById(Request $request, $id)
    {
        $employee = Employee::where('id', $id);

        return $employee;
    }

    protected function responseWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ]);
    }

    public function refresh()
    {
        $newToken = null;
        try {
            $newToken = auth()->refresh();
        } catch (JWTException $e) {
            return response()->json(['error' => 'Refresh token expired'], 401);
        }

        return $this->responseWithToken($newToken);
    }
}

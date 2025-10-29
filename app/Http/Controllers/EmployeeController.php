<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
    {
        // $employee = User::all();
        $employee = DB::table('users')
            ->leftJoin('positions', 'users.position_id', '=', 'positions.id')
            ->leftJoin('teams', 'users.team_id', '=', 'teams.id')
            ->select('users.*', 'teams.name as team_name', 'teams.id as team_id', 'positions.name as position_name', 'positions.id as position_id')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'position' => [
                        'id' => $user->position_id,
                        'name' => $user->position_name
                    ],
                    'team' => [
                        'id' => $user->team_id,
                        'name' => $user->team_name
                    ],
                ];
            });

        return response()->json(['employee' => $employee], 201);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string',
                'password' => 'required'
            ],
        );

        $validated['password'] = bcrypt($validated['password']);

        $employee = User::create($validated);

        return response()->json($employee, 201);
    }

    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response([
                'message' => 'Invalid Credentials',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $user = Auth::user();

        $token = $user->createToken('token')->plainTextToken;

        $cookie = cookie('jwt', $token, 60 * 24);

        return response([
            'token' => $token,
            'employee_id' => $user->id,
        ])->withCookie($cookie);

        // $data = $request->validate(
        //     [
        //         'email' => 'required',
        //         'password' => 'required'
        //     ],
        //     [
        //         'email.required' => 'Email is required',
        //         'password.required' => 'Password is required'
        //     ]
        // );

        // if (!$token = Auth::guard('api')->attempt($data)) {
        //     return response()->json(['error' => 'Invalid Credentials'], 401);
        // }

        // return $this->responseWithToken($token);
    }

    public function getUserById(Request $request, $id)
    {
        $employee = Employee::where('id', '=', $id)->get();
        return $employee;
    }

    protected function responseWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 6000,
        ]);
    }

    public function refresh()
    {
        $newToken = null;
        try {
            $newToken = JWTAuth::parseToken()->refresh();
        } catch (JWTException $e) {
            return response()->json(['error' => 'Refresh token expired'], 401);
        }

        return $this->responseWithToken($newToken);
    }

    public function user()
    {
        return Auth::user();
    }

    public function fetchUsersByTeamId(Request $request, $id)
    {
        $users = User::where('team_id', '=', $id)->get();

        return response()->json(['users' => $users], 200);
    }
}

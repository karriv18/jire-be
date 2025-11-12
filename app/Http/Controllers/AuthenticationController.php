<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\AuthService;
use App\Services\UserService;
class AuthenticationController extends Controller
{
    //
    protected $authService, $userService;

    public function __construct(AuthService $authService, UserService $userService)
    {
        $this->authService = $authService;
        $this->userService = $userService;
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return 'Wrong credentials';
        }

        $user = Auth::user();
        $token = $this->authService->generateToken($user);

        return $this->sendResponseTokens($token, [
            'user' => UserResource::make($user),
        ]);
    }

    public function register(RegisterRequest $request)
    { 
        $user_data = $request->validated(); 
        
        try { 
            $user = $this->userService->doRegister($user_data);
        }
        catch(\Exception $exception) {
            return $exception->getMessage();
        }

        $tokens = $this->authService->generateToken($user);

        return $this->sendResponseTokens($tokens, [
            'user' =>  UserResource::make($user),
        ]);
    }

    private function sendResponseTokens(array $tokens, $body = [])
    {
        $rtExpireTime = config('sanctum.rt_expiration');

        $cookie = cookie('refresh_token', $tokens['refresh_token'], $rtExpireTime, secure: true);

        return response()->json([ 
            'status' => 200, 
            'data' => array_merge($body, [
                'acccess_token' => $tokens['access_token']
            ]), 
            'message' => 'Success',
        ])->withCookie($cookie);
    }

    public function refresh(Request $request)
    { 
        $user = Auth::user(); 
        $request->user()->tokens()->delete(); 
        $tokens = $this->authService->generateToken($user); 

        return $this->sendResponseTokens($tokens);
    }
}

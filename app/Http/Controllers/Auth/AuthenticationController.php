<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HttpApiResponse;
use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use App\Services\User\UserService;

class AuthenticationController extends Controller
{
    //
    use HttpApiResponse;

    public function __construct(
        private readonly AuthService $authService,
        private readonly UserService $userService
    ) {
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (!Auth::attempt($credentials)) {
            return $this->errorResponse('Wrong credentials');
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
        } catch (\Exception $exception) {
            return $exception->getMessage();
        }

        $tokens = $this->authService->generateToken($user);

        return $this->sendResponseTokens($tokens, [
            'user' => UserResource::make($user),
        ]);
    }

    private function sendResponseTokens(array $tokens, $body = [])
    {
        $rtExpireTime = config('sanctum.rt_expiration');

        $cookie = cookie('refresh_token', $tokens['refresh_token'], $rtExpireTime, secure: true);

        return $this->successResponse(array_merge($body, [
            'accessToken' => $tokens['access_token'],
        ]))->withCookie($cookie);
    }

    public function refresh(Request $request)
    {
        $user = $request->user();
        $currentToken = $user->currentAccessToken();

        try {
            $tokens = $this->authService->refreshToken(
                $user,
                $currentToken
            );

            return $this->sendResponseTokens($tokens);

        } catch (\Exception $exception) {
            return $this->errorResponse($exception->getMessage());
        }
    }
}

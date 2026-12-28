<?php

namespace App\Http\Controllers\Auth;

use App\Enums\TokenAbility;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\ExpiringAccessToken;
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
        $rtExpireTime = (int) config('sanctum.rt_expiration');

        $cookie = cookie(
            'refresh_token',
            $tokens['refresh_token'],
            $rtExpireTime,
            '/',
            null,
            app()->environment('production'),
            true,
            false,
            'lax'
        );

        return $this->successResponse(array_merge($body, [
            'accessToken' => $tokens['access_token'],
        ]))->withCookie($cookie);
    }

    public function refresh(Request $request)
    {
        $refreshToken = $request->cookie('refresh_token');

        if (!$refreshToken) {
            return $this->errorResponse("Refresh token not found.");
        }

        $currentToken = ExpiringAccessToken::findToken($refreshToken);

        if (!$currentToken) {
            return $this->errorResponse("Invalid or expired refresh token.");
        }

        if (!$currentToken->can(TokenAbility::ISSUE_ACCESS_TOKEN->value)) {
            return $this->errorResponse("Invalid refresh token.");
        }

        $user = $currentToken->tokenable;

        $tokens = $this->authService->refreshToken(
            $user,
            $currentToken
        );

        return $this->sendResponseTokens($tokens, [
            'user' => UserResource::make($user)
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        $user->currentAccessToken()?->delete();

        $refreshToken = $request->cookie('refresh_token');

        if ($refreshToken) {
            $currentRefreshToken = ExpiringAccessToken::findToken($refreshToken);

            if (
                $currentRefreshToken &&
                $currentRefreshToken->tokenable_id === $user->getKey() &&
                $currentRefreshToken->tokenable_type === $user->getMorphClass() &&
                $currentRefreshToken->can(TokenAbility::ISSUE_ACCESS_TOKEN->value)
            ) {
                $currentRefreshToken->delete();
            }
        }

        // Clear refresh token cookies

        $cookie = cookie()->forget(
            'refresh_token',
            '/',
            null,
        );

        return $this->successResponse(
            [],
            'Successfully logged out.',
        )->withCookie($cookie);
    }
}

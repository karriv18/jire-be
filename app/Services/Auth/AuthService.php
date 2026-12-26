<?php

namespace App\Services\Auth;
use App\Enums\TokenAbility;
use App\Models\User;
use App\Repositories\User\UserRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class AuthService
{

    public function __construct(
        private readonly UserRepository $userRepository
    ) {
    }

    public function doRegistration($userData): User
    {
        if ($this->userRepository->checkEmailExists($userData['email'])) {
            throw new Exception('The email is already taken.');
        }

        return $this->userRepository->create($userData);
    }

    public function generateToken(User $user): array
    {
        $accessExpiration = (int) config('auth_tokens.access_expiration', 15);
        $refreshExpiration = (int) config('auth_tokens.refresh_expiration', 1440);

        $accessToken = $user->createToken(
            'access_token',
            [TokenAbility::ACCESS_API->value],
            now()->addMinutes($accessExpiration)
        );

        $refreshToken = $user->createToken(
            'refresh_token',
            [TokenAbility::ISSUE_ACCESS_TOKEN->value],
            now()->addMinutes($refreshExpiration)
        );

        return [
            'access_token' => $accessToken->plainTextToken,
            'refresh_token' => $refreshToken->plainTextToken,
        ];
    }

    public function refreshToken(User $user, $currentToken): array
    {
        if (
            !$currentToken ||
            !$currentToken->can(TokenAbility::ISSUE_ACCESS_TOKEN->value)
        ) {
            throw new \Exception('Invalid refresh token.');
        }

        return DB::transaction(function () use ($user, $currentToken) {
            $tokens = $this->generateToken($user);

            $currentToken->delete();

            return $tokens;
        });
    }
}
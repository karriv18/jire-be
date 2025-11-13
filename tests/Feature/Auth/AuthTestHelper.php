<?php

namespace Tests\Feature\Auth;
use App\Enums\TokenAbility;
use App\Models\User;
use Faker\Provider\ar_EG\Person;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTestHelper
{
    static array $loginSuccessBody = [
        'access_token',
        'user' => [
            'id',
            'email',
        ]
    ];

    static function mockUser()
    {
        return User::factory()->create();
    }

    static function clearUser(User $userModel)
    {
        $userModel->tokens()->delete();
        $userModel->delete();
    }

    static function generateTokens(User $user)
    {
        $atExpireTime = now()->addMinutes(config('sanctum.expiration'));
        $rtExpireTime = now()->addMinutes(config('sanctum.rt_expiration'));

        $access_token = $user->createToken('access_token', [TokenAbility::ACCESS_API], $atExpireTime);
        $refresh_token = $user->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN], $rtExpireTime);

        return [
            'access_token' => $access_token->plainTextToken,
            'refresh_token' => $refresh_token->plainTextToken,
        ];
    }

    static function verifyAccessToken(string $access_token)
    {
        $tokenInDb = PersonalAccessToken::findToken($access_token); 

        return $tokenInDb 
            && $tokenInDb->expires_at->isFuture() 
            && $tokenInDb->can(TokenAbility::ACCESS_API->value);
    }
}

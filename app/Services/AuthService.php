<?php 

namespace App\Services;
use App\Enums\TokenAbility;

class AuthService { 

    public function generateToken($user)
    { 
        $atExpireTime = now()->addMinutes(config('sanctum.expiration')); 
        $rtExpireTime = now()->addMinutes(config('sanctum.rt_expiration'));

        $accessToken = $user->createToken('access_token', [TokenAbility::ACCESS_API], $atExpireTime);
        $refreshToken = $user->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN], $rtExpireTime);

        return [
            'access_token' => $accessToken->plainTextToken, 
            'refresh_token' => $refreshToken->plainTextToken,
        ];
    }
}
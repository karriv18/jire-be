<?php 

namespace App\Services\Auth;
use App\Enums\TokenAbility;
use App\Models\User;
use App\Repositories\User\UserRepository;
use Exception;

class AuthService { 

    public function __construct(
        private readonly UserRepository $userRepository
    )
    { 
    }

    public function doRegistration($userData): User 
    { 
        if ($this->userRepository->checkEmailExists($userData['email'])) { 
            throw new Exception('The email is already taken.');
        }

        return $this->userRepository->create($userData);
    }

    public function generateToken($user)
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
}
<?php 

namespace App\Services\User;
use App\Models\User;
use App\Repositories\User\UserRepository;
use Exception;

class UserService { 

    private readonly UserRepository $userRepository;

    public function __construct(UserRepository $userRepository){ 
        $this->userRepository = $userRepository;
    }

    public function doRegister(array $user_data)
    { 
        if ($this->userRepository->checkEmailExists($user_data['email'])){ 
            throw new Exception('The email is already taken'.);
        }

        return $this->userRepository->create($user_data);
    }

    
}
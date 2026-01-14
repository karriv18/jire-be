<?php 

namespace App\Services\User;
use App\Repositories\User\UserRepository;
use Exception;

class UserService { 

    public function __construct(
        private readonly UserRepository $user_repository)
    { 
    }

    public function doRegister(array $user_data)
    { 
        if ($this->user_repository->checkEmailExists($user_data['email'])){ 
            throw new Exception('The email is already taken.');
        }

        return $this->user_repository->create($user_data);
    }

    public function getByTeamId($id) 
    {
        return $this->user_repository->getByTeamId($id);
    }

    public function count()
    {
        return $this->user_repository->count();
    }
}
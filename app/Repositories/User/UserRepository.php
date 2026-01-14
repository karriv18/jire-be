<?php

namespace App\Repositories\User;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Repositories\BaseRepository;

class UserRepository extends BaseRepository
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function create($userData)
    {
        $userData['password'] = Hash::make($userData['password']); 
        return $this->model->create($userData);
    }
    
    public function update($id, array $userData)
    {
        if (isset($userData['password'])) {
            $userData['password'] = Hash::make($userData['password']);
            unset($userData['password_confirmation']);
        }

        $user = $this->model->find($id); 
        $user->update($userData);

        return $user->fresh();
    }

    public function checkEmailExists($email)
    { 
        return $this->model->whereEmail($email)->count() > 0;
    }

    public function getByTeamId($id)
    {
        return $this->model->where('team_id', $id)->get();
    }

    public function paginate(int $perPage)
    { 
        return $this->model->paginate($perPage);
    }

    public function count()
    {
        return $this->model::count();
    }
}
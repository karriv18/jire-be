<?php 

namespace App\Services;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
class UserService { 


    public function doRegister(array $data)
    { 
        $user_data = User::create($data);

        return $user_data;
    }

    
}
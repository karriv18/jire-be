<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Employee extends Authenticable implements JWTSubject
{
    //
    use HasApiTokens, HasFactory;

    protected $table = 'employee';

    protected $fillable = ['name', 'email', 'password', 'position'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    { 
        return[];
    }
}

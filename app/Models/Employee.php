<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticable;

class Employee extends Authenticable
{
    //
    use HasApiTokens, HasFactory;

    protected $table = 'employee';
    
    protected $fillable = ['name', 'email', 'password', 'position'];

}

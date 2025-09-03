<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Task extends Model
{
    //
    protected $table = 'tasks'; 

    protected $fillable = ['name','description','status', 'user_type','employee_id'];

    // public function user(){ 
    //     return $this->belongsTo(Employee::class);
    // }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Task extends Model
{
    //
    protected $table = 'tasks'; 

    protected $fillable = [
        'description',
        'name',
        'status', 
        'user_type',
        'user_id'
    ];

    public function user(){ 
        return $this->belongsTo(Employee::class);
    }
}

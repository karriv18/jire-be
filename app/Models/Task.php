<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    protected $table = 'tasks'; 

    protected $fillable = ['name','description','status', 'user_type','employee_id','title', 'story_points', 'comments', 'sprint_id', 'project_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

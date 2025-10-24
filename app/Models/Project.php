<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $table = 'project';

    protected $fillable = ['name', 'status', 'description', 'title', 'is_active', 'start_date', 'expiration_date'];

}

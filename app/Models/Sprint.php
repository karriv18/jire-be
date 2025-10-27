<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    //
    protected $table = 'sprint';

    protected $fillable = [
        'name',
        'status',
        'description',
        'title',
        'is_active',
        'start_date',
        'expiration_date',
        'project_id'
    ];
}

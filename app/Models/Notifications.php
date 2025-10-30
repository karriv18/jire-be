<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    //

    protected $table = 'notifications';

    protected $fillable = [
        'type',
        'project_id',
        'team_id',
        'sprint_id',
        'date',
    ];
    protected $casts = [
        'id' => 'string',
    ];
}

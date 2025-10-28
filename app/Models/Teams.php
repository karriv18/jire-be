<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teams extends Model
{
    //
    protected $table = 'teams';

    protected $fillable = ['name', 'description'];
    
    public function users()
    {
        return $this->hasMany(User::class);
    }
}

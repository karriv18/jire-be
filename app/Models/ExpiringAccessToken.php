<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumToken;
use Illuminate\Support\Carbon;

class ExpiringAccessToken extends SanctumToken
{
    //
    protected static function booted(){ 
        static::creating(function ($token) { 
            $token->expires_at = Carbon::now()->addMinutes(
                config('sanctum.expiration', 60)
            );
        });
    }

    public function isExpired() { 
        return $this->expires_at && $this->expires_at->isPast();
    }

    public static function findToken($token){ 
        $instance = parent::findToken($token); 

        if ($instance && $instance->isExpired()){ 
            return null;
        }

        return $instance;
    }
}

<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumToken;
use Illuminate\Support\Carbon;

class ExpiringAccessToken extends SanctumToken
{
    protected $table = 'personal_access_tokens';

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public static function findToken($token)
    {
        $instance = parent::findToken($token);

        if ($instance && $instance->isExpired()) {
            return null;
        }

        return $instance;
    }
}

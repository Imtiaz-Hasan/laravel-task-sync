<?php

namespace Tasklink\Models;

use Illuminate\Database\Eloquent\Model;

/** Stored OAuth token for a provider + owner. Token values are encrypted at rest. */
class OAuthToken extends Model
{
    protected $table = 'tasklink_oauth_tokens';

    protected $fillable = ['provider', 'owner', 'access_token', 'refresh_token', 'expires_at'];

    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'expires_at' => 'datetime',
    ];
}

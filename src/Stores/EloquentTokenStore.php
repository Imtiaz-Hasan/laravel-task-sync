<?php

namespace Tasklink\Stores;

use Tasklink\Contracts\TokenStore;
use Tasklink\Models\OAuthToken;

/** Default token store: persists tokens in the app database, encrypted at rest. */
class EloquentTokenStore implements TokenStore
{
    public function put(string $provider, string $owner, array $token): void
    {
        $expiresAt = isset($token['expires_in']) && $token['expires_in']
            ? now()->addSeconds((int) $token['expires_in'])
            : ($token['expires_at'] ?? null);

        OAuthToken::updateOrCreate(
            ['provider' => $provider, 'owner' => $owner],
            [
                'access_token' => $token['access_token'] ?? '',
                'refresh_token' => $token['refresh_token'] ?? null,
                'expires_at' => $expiresAt,
            ],
        );
    }

    public function get(string $provider, string $owner): ?array
    {
        $token = OAuthToken::where('provider', $provider)->where('owner', $owner)->first();

        if ($token === null) {
            return null;
        }

        return [
            'access_token' => $token->access_token,
            'refresh_token' => $token->refresh_token,
            'expires_at' => $token->expires_at,
        ];
    }

    public function forget(string $provider, string $owner): void
    {
        OAuthToken::where('provider', $provider)->where('owner', $owner)->delete();
    }
}

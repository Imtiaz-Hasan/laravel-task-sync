<?php

namespace Tasklink\Contracts;

/**
 * Stores OAuth tokens per provider and owner (a user id, team key, or whatever you
 * scope connections by). The default store uses the app database and encrypts the
 * tokens at rest.
 */
interface TokenStore
{
    /** @param  array<string, mixed>  $token */
    public function put(string $provider, string $owner, array $token): void;

    /** @return array<string, mixed>|null the stored token, or null if none */
    public function get(string $provider, string $owner): ?array;

    public function forget(string $provider, string $owner): void;
}

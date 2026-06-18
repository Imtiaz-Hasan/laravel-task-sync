<?php

namespace Tasklink;

use RuntimeException;
use Tasklink\Contracts\TaskProvider;
use Tasklink\Contracts\TokenStore;

/**
 * The entry point: run the OAuth handshake, store the token per owner, and push
 * tasks and comments to the connected tool. The provider and the token store are
 * both swappable.
 */
class Tasklink
{
    public function __construct(
        protected TaskProvider $provider,
        protected TokenStore $tokens,
    ) {}

    /** URL to send a user to so they can authorize the connection. */
    public function authorizeUrl(string $state = ''): string
    {
        return $this->provider->authorizeUrl($state);
    }

    /**
     * Finish the handshake: exchange the code for a token and store it for $owner.
     *
     * @return array<string, mixed> the stored token
     */
    public function handleCallback(string $code, string $owner): array
    {
        $token = $this->provider->exchangeCode($code);
        $this->tokens->put($this->provider->name(), $owner, $token);

        return $token;
    }

    public function isConnected(string $owner): bool
    {
        return $this->tokens->get($this->provider->name(), $owner) !== null;
    }

    public function disconnect(string $owner): void
    {
        $this->tokens->forget($this->provider->name(), $owner);
    }

    /** @return array<string, mixed> */
    public function createTask(string $owner, string $list, array $data): array
    {
        return $this->provider->createTask($this->accessToken($owner), $list, $data);
    }

    /** @return array<string, mixed> */
    public function updateTaskStatus(string $owner, string $taskId, string $status): array
    {
        return $this->provider->updateTaskStatus($this->accessToken($owner), $taskId, $status);
    }

    /** @return array<string, mixed> */
    public function addComment(string $owner, string $taskId, string $comment): array
    {
        return $this->provider->addComment($this->accessToken($owner), $taskId, $comment);
    }

    /** Load the access token for an owner, refreshing it first when it has expired. */
    protected function accessToken(string $owner): string
    {
        $provider = $this->provider->name();
        $token = $this->tokens->get($provider, $owner);

        if ($token === null) {
            throw new RuntimeException("Tasklink: no [{$provider}] connection for owner [{$owner}].");
        }

        $expired = ! empty($token['expires_at']) && now()->greaterThanOrEqualTo($token['expires_at']);

        if ($expired && ! empty($token['refresh_token'])) {
            $token = $this->provider->refresh($token['refresh_token']);
            $this->tokens->put($provider, $owner, $token);
        }

        return (string) $token['access_token'];
    }
}

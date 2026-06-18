<?php

namespace Tasklink\Contracts;

/**
 * A task provider knows how to run the OAuth handshake for a project tool and how
 * to create and update work in it. Implement this to support a tool other than the
 * bundled ClickUp driver.
 */
interface TaskProvider
{
    /** The provider name, e.g. "clickup". */
    public function name(): string;

    /** The URL to send a user to in order to authorize the connection. */
    public function authorizeUrl(string $state = ''): string;

    /**
     * Exchange an authorization code for tokens.
     *
     * @return array{access_token: string, refresh_token?: ?string, expires_in?: ?int}
     */
    public function exchangeCode(string $code): array;

    /**
     * Refresh an access token. Throw if the provider does not support refresh.
     *
     * @return array{access_token: string, refresh_token?: ?string, expires_in?: ?int}
     */
    public function refresh(string $refreshToken): array;

    /** @return array<string, mixed> the created task */
    public function createTask(string $accessToken, string $list, array $data): array;

    /** @return array<string, mixed> the updated task */
    public function updateTaskStatus(string $accessToken, string $taskId, string $status): array;

    /** @return array<string, mixed> the created comment */
    public function addComment(string $accessToken, string $taskId, string $comment): array;
}

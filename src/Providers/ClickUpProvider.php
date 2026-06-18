<?php

namespace Tasklink\Providers;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tasklink\Contracts\TaskProvider;

/**
 * Reference provider for ClickUp. Config comes from
 * config('tasklink.drivers.clickup'). ClickUp's OAuth tokens are long-lived and
 * have no refresh token, so refresh() is not supported.
 */
class ClickUpProvider implements TaskProvider
{
    public function name(): string
    {
        return 'clickup';
    }

    public function authorizeUrl(string $state = ''): string
    {
        $config = $this->config();

        return $config['authorize_base'].'?'.http_build_query(array_filter([
            'client_id' => $config['client_id'] ?? null,
            'redirect_uri' => $config['redirect'] ?? null,
            'state' => $state ?: null,
        ]));
    }

    public function exchangeCode(string $code): array
    {
        $config = $this->config();

        $response = Http::asForm()->post($config['api_base'].'/oauth/token', [
            'client_id' => $config['client_id'] ?? '',
            'client_secret' => $config['client_secret'] ?? '',
            'code' => $code,
        ]);

        if (! $response->successful() || ! $response->json('access_token')) {
            throw new RuntimeException('Tasklink: ClickUp code exchange failed.');
        }

        return ['access_token' => (string) $response->json('access_token')];
    }

    public function refresh(string $refreshToken): array
    {
        throw new RuntimeException('Tasklink: ClickUp tokens do not support refresh.');
    }

    public function createTask(string $accessToken, string $list, array $data): array
    {
        return $this->request($accessToken, 'post', "/list/{$list}/task", $data);
    }

    public function updateTaskStatus(string $accessToken, string $taskId, string $status): array
    {
        return $this->request($accessToken, 'put', "/task/{$taskId}", ['status' => $status]);
    }

    public function addComment(string $accessToken, string $taskId, string $comment): array
    {
        return $this->request($accessToken, 'post', "/task/{$taskId}/comment", ['comment_text' => $comment]);
    }

    protected function request(string $accessToken, string $method, string $path, array $body): array
    {
        $response = Http::withHeaders(['Authorization' => $accessToken])
            ->{$method}($this->config()['api_base'].$path, $body);

        if (! $response->successful()) {
            throw new RuntimeException("Tasklink: ClickUp request to [{$path}] failed with status ".$response->status().'.');
        }

        return (array) $response->json();
    }

    /** @return array<string, mixed> */
    protected function config(): array
    {
        return (array) config('tasklink.drivers.clickup', []);
    }
}

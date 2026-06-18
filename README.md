# Laravel Task Sync (Tasklink)

OAuth and API client for syncing work into external project tools, with a pluggable provider.

Tasklink handles the OAuth handshake with a project tool, stores the token per owner (a user, a team, however
you scope connections), and pushes tasks, status changes, and comments to it. ClickUp is the bundled
reference provider; swap in your own to support another tool.

## Requirements

- PHP 8.2 or 8.3
- Laravel 11 or 12

## Install

```bash
composer require yourvendor/laravel-task-sync
php artisan vendor:publish --tag=tasklink-migrations
php artisan migrate
```

Set your provider credentials (see `.env.example`):

```
TASKLINK_CLICKUP_CLIENT_ID=...
TASKLINK_CLICKUP_CLIENT_SECRET=...
TASKLINK_CLICKUP_REDIRECT=https://your-app.test/tasklink/callback
```

## Connecting

Send the user to the authorize URL, then complete the handshake on the redirect:

```php
use Tasklink\Facades\Tasklink;

return redirect(Tasklink::authorizeUrl(state: csrf_token()));

// On the redirect back:
Tasklink::handleCallback($request->query('code'), owner: 'team:'.$team->id);
```

Or enable the built-in callback route with `TASKLINK_CALLBACK_ENABLED=true` and point your provider redirect
at `/{prefix}/callback`. It stores the token for the authenticated user (or `?owner=`).

## Pushing work

```php
$task = Tasklink::createTask('team:42', $listId, ['name' => 'Write the launch post']);
Tasklink::updateTaskStatus('team:42', $task['id'], 'in progress');
Tasklink::addComment('team:42', $task['id'], 'Draft is ready for review.');
```

On the queue:

```php
use Tasklink\Jobs\SyncTaskJob;

SyncTaskJob::dispatch('team:42', $listId, ['name' => 'Write the launch post']);
```

Tokens are loaded per owner and refreshed automatically when they expire and a refresh token is available.

## Swappable provider

Implement the contract to support another tool:

```php
use Tasklink\Contracts\TaskProvider;

class AsanaProvider implements TaskProvider
{
    public function name(): string { return 'asana'; }
    public function authorizeUrl(string $state = ''): string { /* ... */ }
    public function exchangeCode(string $code): array { /* ... */ }
    public function refresh(string $refreshToken): array { /* ... */ }
    public function createTask(string $accessToken, string $list, array $data): array { /* ... */ }
    public function updateTaskStatus(string $accessToken, string $taskId, string $status): array { /* ... */ }
    public function addComment(string $accessToken, string $taskId, string $comment): array { /* ... */ }
}
```

Bind it: `$this->app->singleton(\Tasklink\Contracts\TaskProvider::class, AsanaProvider::class);`

## Token storage

Tokens are stored in the app database and encrypted at rest by the default `EloquentTokenStore`. To store them
elsewhere, implement `Tasklink\Contracts\TokenStore` and bind it.

## Configuration

`config/tasklink.php` covers the active provider and its OAuth credentials, the callback route, and the queue.
Every secret reads from the environment.

## Testing

```bash
composer install
vendor/bin/phpunit
```

## License

MIT. See [LICENSE](LICENSE).

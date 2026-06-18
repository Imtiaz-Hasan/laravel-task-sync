<?php

namespace Tasklink\Tests;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tasklink\Providers\ClickUpProvider;

class ClickUpProviderTest extends TestCase
{
    public function test_authorize_url_includes_client_and_redirect(): void
    {
        $url = (new ClickUpProvider)->authorizeUrl('state123');

        $this->assertStringContainsString('client_id=cid', $url);
        $this->assertStringContainsString('state=state123', $url);
        $this->assertStringContainsString('app.clickup.com', $url);
    }

    public function test_exchange_code_returns_access_token(): void
    {
        Http::fake(['*/oauth/token' => Http::response(['access_token' => 'tok_abc'])]);

        $token = (new ClickUpProvider)->exchangeCode('the-code');

        $this->assertSame('tok_abc', $token['access_token']);
    }

    public function test_exchange_code_throws_on_failure(): void
    {
        Http::fake(['*/oauth/token' => Http::response([], 400)]);

        $this->expectException(RuntimeException::class);

        (new ClickUpProvider)->exchangeCode('bad');
    }

    public function test_create_task_posts_to_the_list_endpoint(): void
    {
        Http::fake(['*/list/L1/task' => Http::response(['id' => 'task_1', 'name' => 'Do it'])]);

        $task = (new ClickUpProvider)->createTask('tok', 'L1', ['name' => 'Do it']);

        $this->assertSame('task_1', $task['id']);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'tok')
            && $request['name'] === 'Do it');
    }

    public function test_refresh_is_not_supported(): void
    {
        $this->expectException(RuntimeException::class);

        (new ClickUpProvider)->refresh('whatever');
    }
}

<?php

namespace Tasklink\Tests;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tasklink\Facades\Tasklink;
use Tasklink\Models\OAuthToken;

class TasklinkTest extends TestCase
{
    public function test_handle_callback_exchanges_and_stores_an_encrypted_token(): void
    {
        Http::fake(['*/oauth/token' => Http::response(['access_token' => 'tok_xyz'])]);

        Tasklink::handleCallback('code-1', 'user:7');

        $this->assertTrue(Tasklink::isConnected('user:7'));

        $row = OAuthToken::where('owner', 'user:7')->first();
        $this->assertSame('tok_xyz', $row->access_token);              // decrypted accessor
        $this->assertNotSame('tok_xyz', $row->getRawOriginal('access_token')); // stored encrypted
    }

    public function test_create_task_uses_the_stored_token(): void
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'tok_xyz']),
            '*/list/L9/task' => Http::response(['id' => 't1']),
        ]);

        Tasklink::handleCallback('code', 'team:3');
        $task = Tasklink::createTask('team:3', 'L9', ['name' => 'Write post']);

        $this->assertSame('t1', $task['id']);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/list/L9/task')
            && $request->hasHeader('Authorization', 'tok_xyz'));
    }

    public function test_creating_a_task_without_a_connection_throws(): void
    {
        $this->expectException(RuntimeException::class);

        Tasklink::createTask('nobody', 'L1', ['name' => 'x']);
    }

    public function test_disconnect_removes_the_token(): void
    {
        Http::fake(['*/oauth/token' => Http::response(['access_token' => 'tok'])]);

        Tasklink::handleCallback('code', 'user:1');
        Tasklink::disconnect('user:1');

        $this->assertFalse(Tasklink::isConnected('user:1'));
    }

    public function test_the_oauth_callback_route_stores_a_token(): void
    {
        Http::fake(['*/oauth/token' => Http::response(['access_token' => 'tok_route'])]);

        $this->getJson('tasklink/callback?code=abc&owner=team:42')
            ->assertOk()
            ->assertJsonPath('connected', true);

        $this->assertSame(1, OAuthToken::where('owner', 'team:42')->count());
    }
}

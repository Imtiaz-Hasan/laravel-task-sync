<?php

namespace Tasklink\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Tasklink\TasklinkServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function getPackageProviders($app): array
    {
        return [TasklinkServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $config = $app['config'];
        $config->set('database.default', 'testing');
        $config->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $config->set('tasklink.drivers.clickup', [
            'client_id' => 'cid',
            'client_secret' => 'secret',
            'redirect' => 'https://app.test/tasklink/callback',
            'api_base' => 'https://api.clickup.com/api/v2',
            'authorize_base' => 'https://app.clickup.com/api',
        ]);
        $config->set('tasklink.callback.enabled', true);
    }
}

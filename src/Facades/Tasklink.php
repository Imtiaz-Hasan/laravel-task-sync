<?php

namespace Tasklink\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string authorizeUrl(string $state = '')
 * @method static array handleCallback(string $code, string $owner)
 * @method static bool isConnected(string $owner)
 * @method static void disconnect(string $owner)
 * @method static array createTask(string $owner, string $list, array $data)
 * @method static array updateTaskStatus(string $owner, string $taskId, string $status)
 * @method static array addComment(string $owner, string $taskId, string $comment)
 *
 * @see \Tasklink\Tasklink
 */
class Tasklink extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Tasklink\Tasklink::class;
    }
}

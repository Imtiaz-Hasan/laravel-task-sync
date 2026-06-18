<?php

namespace Tasklink\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Tasklink\Tasklink;

/** Creates a task on the queue, retrying with backoff. */
class SyncTaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    /** @param  array<string, mixed>  $data */
    public function __construct(public string $owner, public string $list, public array $data)
    {
        $this->onConnection(config('tasklink.queue.connection'));
        $this->onQueue(config('tasklink.queue.queue', 'default'));
    }

    public function handle(Tasklink $tasklink): void
    {
        $tasklink->createTask($this->owner, $this->list, $this->data);
    }
}

<?php

declare(strict_types=1);

namespace Alphavel\Queue\Facades;

use Alphavel\Framework\Facade;

/**
 * Queue Facade
 * 
 * Performance: O(1) - static call to singleton
 * 
 * @method static bool push(\Alphavel\Queue\Job|string $job, array $data = [], ?string $queue = null)
 * @method static bool dispatch(\Alphavel\Queue\Job $job)
 * @method static bool dispatchNow(\Alphavel\Queue\Job $job)
 * @method static bool later(\Alphavel\Queue\Job $job, int $delay)
 * @method static array|null pop(?string $queue = null, int $timeout = 0)
 * @method static void work(?string $queue = null, int $maxJobs = 0)
 * @method static array stats()
 * @method static int size(?string $queue = null)
 * @method static bool clear(?string $queue = null)
 * @method static \Alphavel\Queue\QueueManager setDefaultQueue(string $queue)
 * 
 * @see \Alphavel\Queue\QueueManager
 */
class Queue extends Facade
{
    /**
     * Get facade accessor
     */
    protected static function getFacadeAccessor(): string
    {
        return 'queue';
    }
}

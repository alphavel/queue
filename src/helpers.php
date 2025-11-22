<?php

declare(strict_types=1);

/**
 * Queue Helper Functions
 * 
 * Performance: O(1) - direct facade call
 */

if (!function_exists('dispatch')) {
    /**
     * Dispatch job to queue
     * 
     * Performance: < 0.5ms
     * 
     * @param \Alphavel\Queue\Job $job Job instance
     * @return bool Success
     */
    function dispatch(\Alphavel\Queue\Job $job): bool
    {
        return app('queue')->dispatch($job);
    }
}

if (!function_exists('dispatch_now')) {
    /**
     * Dispatch job immediately (sync)
     * 
     * Performance: < 0.05ms framework overhead
     */
    function dispatch_now(\Alphavel\Queue\Job $job): bool
    {
        return app('queue')->dispatchNow($job);
    }
}

if (!function_exists('queue')) {
    /**
     * Get queue manager instance
     * 
     * @return \Alphavel\Queue\QueueManager
     */
    function queue(): \Alphavel\Queue\QueueManager
    {
        return app('queue');
    }
}

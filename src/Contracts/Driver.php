<?php

declare(strict_types=1);

namespace Alphavel\Queue\Contracts;

/**
 * Queue Driver Interface
 * 
 * Performance: Interface for different queue backends
 */
interface Driver
{
    /**
     * Push job to queue
     * 
     * @param string $queue Queue name
     * @param array $payload Job payload
     * @return bool Success
     */
    public function push(string $queue, array $payload): bool;
    
    /**
     * Pop job from queue
     * 
     * @param string $queue Queue name
     * @param int $timeout Timeout in seconds (0 = non-blocking)
     * @return array|null Job payload or null
     */
    public function pop(string $queue, int $timeout = 0): ?array;
    
    /**
     * Get queue size
     * 
     * @param string $queue Queue name
     * @return int Number of jobs
     */
    public function size(string $queue): int;
    
    /**
     * Clear queue
     * 
     * @param string $queue Queue name
     * @return bool Success
     */
    public function clear(string $queue): bool;
}

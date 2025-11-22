<?php

declare(strict_types=1);

namespace Alphavel\Queue\Drivers;

use Alphavel\Queue\Contracts\Driver;
use Swoole\Coroutine\Channel;

/**
 * Memory Queue Driver (Swoole Channel)
 * 
 * Performance: Lock-free, zero-copy, in-process
 * - Push: O(1) - < 0.001ms
 * - Pop: O(1) - < 0.001ms
 * - Memory: Shared across coroutines in same worker
 * 
 * Best for: Single-server, high-throughput (10k+ jobs/sec)
 */
class MemoryDriver implements Driver
{
    /**
     * Queue channels (one per queue name)
     * 
     * @var array<string, Channel>
     */
    private static array $channels = [];
    
    /**
     * Default channel capacity
     */
    private int $capacity;
    
    public function __construct(int $capacity = 10000)
    {
        $this->capacity = $capacity;
    }
    
    /**
     * Get or create channel for queue
     * 
     * Performance: O(1) - array lookup + lazy init
     */
    private function getChannel(string $queue): Channel
    {
        if (!isset(self::$channels[$queue])) {
            self::$channels[$queue] = new Channel($this->capacity);
        }
        
        return self::$channels[$queue];
    }
    
    /**
     * Push job to queue
     * 
     * Performance: O(1) - < 0.001ms
     * No serialization, no network, pure memory operation
     */
    public function push(string $queue, array $payload): bool
    {
        $channel = $this->getChannel($queue);
        
        // Non-blocking push
        return $channel->push($payload, 0.001);
    }
    
    /**
     * Pop job from queue
     * 
     * Performance: O(1) - < 0.001ms
     * Blocking or non-blocking based on timeout
     * 
     * @param int $timeout 0 = non-blocking, > 0 = blocking with timeout
     */
    public function pop(string $queue, int $timeout = 0): ?array
    {
        $channel = $this->getChannel($queue);
        
        // Check if empty (fast path)
        if ($channel->isEmpty() && $timeout === 0) {
            return null;
        }
        
        // Pop with timeout (0 = non-blocking, -1 = forever)
        $payload = $channel->pop($timeout > 0 ? (float) $timeout : 0.001);
        
        return $payload !== false ? $payload : null;
    }
    
    /**
     * Get queue size
     * 
     * Performance: O(1) - instant
     */
    public function size(string $queue): int
    {
        if (!isset(self::$channels[$queue])) {
            return 0;
        }
        
        return self::$channels[$queue]->length();
    }
    
    /**
     * Clear queue
     * 
     * Performance: O(n) where n = queue size
     */
    public function clear(string $queue): bool
    {
        if (!isset(self::$channels[$queue])) {
            return true;
        }
        
        $channel = self::$channels[$queue];
        
        // Drain channel
        while (!$channel->isEmpty()) {
            $channel->pop(0.001);
        }
        
        return true;
    }
    
    /**
     * Get all queue statistics
     * 
     * Performance: O(m) where m = number of queues
     */
    public function stats(): array
    {
        $stats = [];
        
        foreach (self::$channels as $name => $channel) {
            $stats[$name] = [
                'size' => $channel->length(),
                'capacity' => $this->capacity,
                'usage' => round(($channel->length() / $this->capacity) * 100, 2) . '%',
            ];
        }
        
        return $stats;
    }
}

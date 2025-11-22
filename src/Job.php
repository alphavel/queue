<?php

declare(strict_types=1);

namespace Alphavel\Queue;

/**
 * Base Job Class
 * 
 * Performance: Pure PHP object, no overhead
 */
abstract class Job
{
    /**
     * Maximum retry attempts
     */
    public int $tries = 3;
    
    /**
     * Timeout in seconds
     */
    public int $timeout = 60;
    
    /**
     * Delay before retry (seconds)
     */
    public int $retryAfter = 0;
    
    /**
     * Execute the job
     */
    abstract public function handle(): void;
    
    /**
     * Job failed - override for custom handling
     */
    public function failed(\Throwable $exception): void
    {
        // Default: log error
        if (function_exists('logger')) {
            logger()->error('Job failed', [
                'job' => static::class,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}

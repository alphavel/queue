<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection
    |--------------------------------------------------------------------------
    |
    | Performance: Memory driver is fastest for single-server setups
    |
    */
    
    'default' => env('QUEUE_CONNECTION', 'memory'),
    
    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Available drivers: memory, redis, database
    |
    */
    
    'connections' => [
        'memory' => [
            'driver' => 'memory',
            'capacity' => 10000, // Max jobs in queue
        ],
        
        'redis' => [
            'driver' => 'redis',
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_QUEUE_DB', 0),
            'timeout' => 5.0,
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Job Settings
    |--------------------------------------------------------------------------
    */
    
    'job' => [
        'max_tries' => 3,
        'retry_after' => 60, // seconds
        'timeout' => 60, // seconds
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Worker Settings
    |--------------------------------------------------------------------------
    */
    
    'worker' => [
        'pool_size' => 4, // Number of worker coroutines
        'sleep' => 1, // Seconds to sleep when queue is empty
        'max_jobs' => 0, // 0 = unlimited
    ],
];

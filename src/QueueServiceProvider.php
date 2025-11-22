<?php

declare(strict_types=1);

namespace Alphavel\Queue;

use Alphavel\Framework\ServiceProvider;
use Alphavel\Queue\Drivers\MemoryDriver;

/**
 * Queue Service Provider
 * 
 * Performance: O(1) - singleton registration, lazy initialization
 */
class QueueServiceProvider extends ServiceProvider
{
    /**
     * Register services
     * 
     * Performance: O(1) - only registers singletons
     */
    public function register(): void
    {
        // Merge config (não sobrescreve user config)
        $this->mergeConfigFrom(
            __DIR__ . '/../config/queue.php',
            'queue'
        );
        
        // Register driver como singleton
        $this->app->singleton(MemoryDriver::class, function ($app) {
            $config = $app->make('config')->get('queue.drivers.memory', []);
            return new MemoryDriver($config['capacity'] ?? 10000);
        });
        
        // Register QueueManager como singleton
        $this->app->singleton(QueueManager::class, function ($app) {
            $driver = $app->make(MemoryDriver::class);
            $manager = new QueueManager($driver);
            
            // Set default queue from config
            $defaultQueue = $app->make('config')->get('queue.default', 'default');
            $manager->setDefaultQueue($defaultQueue);
            
            return $manager;
        });
        
        // Alias for easier access
        $this->app->alias(QueueManager::class, 'queue');
    }
    
    /**
     * Bootstrap services
     * 
     * Performance: O(1) - apenas registra comandos em CLI
     */
    public function boot(): void
    {
        // Publish config (apenas em CLI)
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/queue.php' => $this->app->configPath('queue.php'),
            ], 'queue-config');
        }
    }
}

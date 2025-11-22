# Alphavel Queue Package

High-performance async job queue with Swoole coroutines.

## Installation

```bash
composer require alphavel/queue
```

## Usage

```php
// Dispatch job
Queue::push(SendEmailJob::class, ['to' => 'user@example.com']);

// Job class
class SendEmailJob
{
    public function handle($data)
    {
        Mail::send('emails.welcome', $data);
    }
}

// Laravel-like
dispatch(new SendEmailJob($data));
```

## Drivers
- Memory (default, Swoole-optimized)
- Redis
- Database

## Performance
- **Swoole coroutines** for parallel execution
- **Zero overhead** when queue is empty
- **1000+ jobs/sec** processing

## License
MIT
